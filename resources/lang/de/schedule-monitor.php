<?php

return [
    'nav_label' => 'Scheduled Tasks',
    'model_label' => 'Scheduled Task',
    'plural_model_label' => 'Scheduled Tasks',

    'section' => [
        'task' => 'Aufgabe',
    ],

    'columns' => [
        'name' => 'Aufgabe',
        'description' => 'Beschreibung',
        'cron' => 'Zeitplan',
        'cron_full' => 'Zeitplan (Cron)',
        'status' => 'Status',
        'last_started' => 'Zuletzt gestartet',
        'last_finished' => 'Zuletzt beendet',
        'last_failed' => 'Zuletzt fehlgeschlagen',
        'grace' => 'Toleranz (Min.)',
    ],

    'status' => [
        'ok' => 'OK',
        'failed' => 'Fehlgeschlagen',
        'never' => 'Noch nie gelaufen',
    ],

    'empty' => [
        'list_heading' => 'Keine Scheduled Tasks überwacht',
        'list_description' => 'Noch keine Tasks registriert — „php artisan schedule-monitor:sync" ausführen (läuft beim Deploy automatisch).',
        'log_heading' => 'Noch keine Läufe protokolliert',
        'log_description' => 'Sobald diese Aufgabe über den Scheduler läuft, erscheinen hier die Einträge.',
    ],

    'log' => [
        'title' => 'Lauf-Historie',
        'time' => 'Zeitpunkt',
        'event' => 'Ereignis',
        'duration' => 'Dauer',
        'error' => 'Fehler',
        'types' => [
            'starting' => 'Gestartet',
            'finished' => 'Beendet',
            'failed' => 'Fehlgeschlagen',
            'skipped' => 'Übersprungen',
        ],
    ],
];
