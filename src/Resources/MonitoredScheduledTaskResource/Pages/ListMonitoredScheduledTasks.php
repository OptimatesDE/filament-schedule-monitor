<?php

namespace OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource\Pages;

use Filament\Resources\Pages\ListRecords;
use OptimatesDE\FilamentScheduleMonitor\Resources\MonitoredScheduledTaskResource;

class ListMonitoredScheduledTasks extends ListRecords
{
    protected static string $resource = MonitoredScheduledTaskResource::class;
}
