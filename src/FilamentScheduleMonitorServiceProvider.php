<?php

namespace OptimatesDE\FilamentScheduleMonitor;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentScheduleMonitorServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-schedule-monitor';

    public function configurePackage(Package $package): void
    {
        // Migrations and config ship with spatie/laravel-schedule-monitor itself;
        // this package only adds the Filament UI (and its DE/EN translations).
        $package
            ->name(static::$name)
            ->hasTranslations();
    }
}
