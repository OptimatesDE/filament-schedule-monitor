<?php

namespace OptimatesDE\FilamentScheduleMonitor\Resources;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use OptimatesDE\FilamentScheduleMonitor\FilamentScheduleMonitorPlugin;
use OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource\Pages\ListMonitoredScheduledTasks;
use OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource\Pages\ViewMonitoredScheduledTask;
use OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource\RelationManagers\LogItemsRelationManager;
use Spatie\ScheduleMonitor\Models\MonitoredScheduledTask;
use Throwable;
use UnitEnum;

/**
 * Read-only overview of the monitored scheduled tasks recorded by
 * spatie/laravel-schedule-monitor: status, last run and run history.
 */
class MonitoredScheduledTaskResource extends Resource
{
    protected static ?string $model = MonitoredScheduledTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return __('filament-schedule-monitor::schedule-monitor.nav_label');
    }

    public static function getModelLabel(): string
    {
        return __('filament-schedule-monitor::schedule-monitor.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-schedule-monitor::schedule-monitor.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return static::plugin()?->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return static::plugin()?->getNavigationSort();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::plugin()?->shouldRegisterNavigation() ?? true;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(static::trans('section.task'))->schema([
                Grid::make(2)->schema([
                    TextEntry::make('name')->label(static::trans('columns.name')),
                    TextEntry::make('description')
                        ->label(static::trans('columns.description'))
                        ->state(fn (MonitoredScheduledTask $record): ?string => static::descriptionFor($record->name))
                        ->placeholder('—'),
                    TextEntry::make('cron_expression')->label(static::trans('columns.cron_full'))->fontFamily(FontFamily::Mono),
                    TextEntry::make('grace_time_in_minutes')->label(static::trans('columns.grace')),
                    TextEntry::make('last_started_at')->label(static::trans('columns.last_started'))->dateTime('d.m.Y H:i:s')->placeholder('—'),
                    TextEntry::make('last_finished_at')->label(static::trans('columns.last_finished'))->dateTime('d.m.Y H:i:s')->placeholder('—'),
                    TextEntry::make('last_failed_at')->label(static::trans('columns.last_failed'))->dateTime('d.m.Y H:i:s')->placeholder('—'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label(static::trans('columns.name'))
                    ->description(fn (MonitoredScheduledTask $record): ?string => static::descriptionFor($record->name))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('cron_expression')
                    ->label(static::trans('columns.cron'))
                    ->fontFamily(FontFamily::Mono)
                    ->badge()
                    ->color('gray'),
                TextColumn::make('status')
                    ->label(static::trans('columns.status'))
                    ->badge()
                    ->state(fn (MonitoredScheduledTask $record): string => static::statusKey($record))
                    ->formatStateUsing(fn (string $state): string => static::trans("status.{$state}"))
                    ->color(fn (string $state): string => match ($state) {
                        'failed' => 'danger',
                        'ok' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('last_finished_at')
                    ->label(static::trans('columns.last_finished'))
                    ->dateTime('d.m.Y H:i')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('last_failed_at')
                    ->label(static::trans('columns.last_failed'))
                    ->dateTime('d.m.Y H:i')
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->recordUrl(fn (MonitoredScheduledTask $record): string => static::getUrl('view', ['record' => $record]))
            ->emptyStateHeading(static::trans('empty.list_heading'))
            ->emptyStateDescription(static::trans('empty.list_description'))
            ->emptyStateIcon('heroicon-o-clock');
    }

    public static function getRelations(): array
    {
        return [
            LogItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonitoredScheduledTasks::route('/'),
            'view' => ViewMonitoredScheduledTask::route('/{record}'),
        ];
    }

    /** Stable status key derived from the latest run timestamps. */
    protected static function statusKey(MonitoredScheduledTask $task): string
    {
        if ($task->last_failed_at !== null
            && ($task->last_finished_at === null || $task->last_failed_at->greaterThan($task->last_finished_at))) {
            return 'failed';
        }

        return $task->last_finished_at !== null ? 'ok' : 'never';
    }

    /** Human description of a task, read live from the registered schedule (->description()). */
    protected static function descriptionFor(string $name): ?string
    {
        return static::scheduleDescriptions()[$name] ?? null;
    }

    /**
     * Map of monitor task name => schedule description, built from the live
     * schedule. Keyed like spatie names the tasks (command after the artisan
     * binary), so it matches the persisted task names.
     *
     * @return array<string, string>
     */
    protected static function scheduleDescriptions(): array
    {
        static $map = null;

        if ($map !== null) {
            return $map;
        }

        $map = [];

        // In an HTTP request the console schedule (routes/console.php) is usually
        // not loaded yet; bootstrap the console kernel so the events are defined.
        $events = app(Schedule::class)->events();

        if ($events === []) {
            try {
                app(ConsoleKernel::class)->bootstrap();
                $events = app(Schedule::class)->events();
            } catch (Throwable) {
                $events = [];
            }
        }

        foreach ($events as $event) {
            $description = $event->description;

            if (blank($description)) {
                continue;
            }

            // Task name as spatie stores it = the command part after the artisan
            // binary. Quote-/OS-independent: take everything after "artisan" and
            // strip the leading quote + space.
            $command = (string) $event->command;
            $name = str_contains($command, 'artisan')
                ? ltrim(Str::after($command, 'artisan'), " '\"")
                : ($event->getSummaryForDisplay() ?: null);

            if (filled($name)) {
                $map[$name] = $description;
            }
        }

        return $map;
    }

    protected static function trans(string $key): string
    {
        return __("filament-schedule-monitor::schedule-monitor.{$key}");
    }

    protected static function plugin(): ?FilamentScheduleMonitorPlugin
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('filament-schedule-monitor');

        return $plugin instanceof FilamentScheduleMonitorPlugin ? $plugin : null;
    }
}
