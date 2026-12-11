<?php

declare(strict_types=1);

return [

    'search' => ['placeholder' => 'Search by name or email...'],

    'table' => [
        'title' => 'Students',
        'columns' => [
            'student' => 'Student',
            'next_lesson' => 'Next lesson',
            'lessons' => 'Lessons',
        ],
    ],

    'card' => [
        'email' => 'Email',
        'no_email' => 'No email',
        'phone' => 'Phone',
        'timezone' => 'Timezone',
        'next_lesson' => 'Next lesson',
        'view_calendar' => 'View in calendar',
        'no_next_lesson' => 'No upcoming lesson',
        'edit' => 'Edit',
    ],

    'form' => [
        'fields' => [
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'email' => 'Email',
            'phone' => 'Phone',
            'timezone' => 'Timezone',
        ],
        'placeholders' => [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+33 6 12 34 56 78',
        ],
        'timezone' => [
            'search' => 'Search timezone…',
            'empty' => 'No timezone found',
        ],
        'optional' => '(optional)',
        'cancel' => 'Cancel',
        'save' => 'Save',
    ],

    'create' => [
        'trigger' => 'Add',
        'title' => 'New student',
        'toast' => ['created' => 'Student created'],
    ],

    'edit' => [
        'toast' => ['updated' => 'Student updated'],
    ],

];
