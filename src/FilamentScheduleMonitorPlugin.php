<?php

namespace OptimatesDE\FilamentScheduleMonitor;

use Filament\Contracts\Plugin;
use Filament\Panel;
use OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource;
use UnitEnum;

/**
 * Registers the read-only overview of monitored scheduled tasks
 * (spatie/laravel-schedule-monitor) as a Filament resource.
 *
 * Host requirements: publish + run the spatie migration, and run
 * `schedule-monitor:sync` on deploy to keep the task list in sync.
 */
class FilamentScheduleMonitorPlugin implements Plugin
{
    protected string|UnitEnum|null $navigationGroup = null;

    protected ?int $navigationSort = null;

    protected bool $registerNavigation = true;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-schedule-monitor';
    }

    /** Navigation group for the "Scheduled Tasks" entry. null = top level. */
    public function navigationGroup(string|UnitEnum|null $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): string|UnitEnum|null
    {
        return $this->navigationGroup;
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    /**
     * Whether the resource appears in the panel navigation. Set to false to keep
     * it out of the main menu (e.g. when linking it from a custom settings hub).
     */
    public function registerNavigation(bool $condition = true): static
    {
        $this->registerNavigation = $condition;

        return $this;
    }

    public function shouldRegisterNavigation(): bool
    {
        return $this->registerNavigation;
    }

    public function register(Panel $panel): void
    {
        $panel->resources([MonitoredScheduledTaskResource::class]);
    }

    public function boot(Panel $panel): void {}
}
