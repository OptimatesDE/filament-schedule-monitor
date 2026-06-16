<?php

namespace OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Spatie\ScheduleMonitor\Models\MonitoredScheduledTaskLogItem;

class LogItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'logItems';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('filament-schedule-monitor::schedule-monitor.log.title');
    }

    public function isReadOnly(): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label(self::trans('log.time'))
                    ->dateTime('d.m.Y H:i:s'),
                TextColumn::make('type')
                    ->label(self::trans('log.event'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::trans("log.types.{$state}"))
                    ->color(fn (string $state): string => match ($state) {
                        MonitoredScheduledTaskLogItem::TYPE_FINISHED => 'success',
                        MonitoredScheduledTaskLogItem::TYPE_FAILED => 'danger',
                        MonitoredScheduledTaskLogItem::TYPE_SKIPPED => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('runtime')
                    ->label(self::trans('log.duration'))
                    ->state(fn (MonitoredScheduledTaskLogItem $record): ?string => isset($record->meta['runtime'])
                        ? number_format((float) $record->meta['runtime'], 2).' s'
                        : null)
                    ->placeholder('—'),
                TextColumn::make('failure_message')
                    ->label(self::trans('log.error'))
                    ->state(fn (MonitoredScheduledTaskLogItem $record): ?string => $record->meta['failure_message'] ?? null)
                    ->placeholder('—')
                    ->color('danger')
                    ->wrap(),
            ])
            ->paginated([25, 50, 100])
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([])
            ->emptyStateHeading(self::trans('empty.log_heading'))
            ->emptyStateDescription(self::trans('empty.log_description'))
            ->emptyStateIcon('heroicon-o-clock');
    }

    private static function trans(string $key): string
    {
        return __("filament-schedule-monitor::schedule-monitor.{$key}");
    }
}
