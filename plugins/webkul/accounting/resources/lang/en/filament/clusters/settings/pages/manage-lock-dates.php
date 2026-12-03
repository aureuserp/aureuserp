<?php

return [
    'title' => 'Manage Lock Dates',

    'form' => [
        'period-lock-date' => [
            'label'       => 'Journal Entries Lock Date',
            'helper-text' => 'Only users allowed to manage lock dates can post, reset to draft, cancel or reverse entries dated on or before this date.',
        ],

        'fiscalyear-lock-date' => [
            'label'       => 'All Users Lock Date',
            'helper-text' => 'No user, including those allowed to manage lock dates, can post, reset to draft, cancel or reverse entries dated on or before this date.',
        ],

        'actions' => [
            'save' => 'Save',
        ],
    ],

    'notification' => [
        'title' => 'Lock dates saved',
    ],
];
