<?php

return [
    'nav_label' => 'Scheduled Tasks',
    'model_label' => 'Scheduled Task',
    'plural_model_label' => 'Scheduled Tasks',

    'section' => [
        'task' => 'Task',
    ],

    'columns' => [
        'name' => 'Task',
        'description' => 'Description',
        'cron' => 'Schedule',
        'cron_full' => 'Schedule (cron)',
        'status' => 'Status',
        'last_started' => 'Last started',
        'last_finished' => 'Last finished',
        'last_failed' => 'Last failed',
        'grace' => 'Grace time (min.)',
    ],

    'status' => [
        'ok' => 'OK',
        'failed' => 'Failed',
        'never' => 'Never run',
    ],

    'empty' => [
        'list_heading' => 'No scheduled tasks monitored',
        'list_description' => 'No tasks registered yet — run "php artisan schedule-monitor:sync" (runs automatically on deploy).',
        'log_heading' => 'No runs logged yet',
        'log_description' => 'Entries appear here once this task runs through the scheduler.',
    ],

    'log' => [
        'title' => 'Run history',
        'time' => 'Time',
        'event' => 'Event',
        'duration' => 'Duration',
        'error' => 'Error',
        'types' => [
            'starting' => 'Started',
            'finished' => 'Finished',
            'failed' => 'Failed',
            'skipped' => 'Skipped',
        ],
    ],
];
