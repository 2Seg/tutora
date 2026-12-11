<?php

declare(strict_types=1);

return [
    'title' => 'Privacy policy',
    'last_updated' => 'Last updated: :date',
    'footer_link' => 'Privacy policy',

    'controller' => [
        'title' => 'Who we are',
        'body' => 'Tutora is the booking tool of a French teaching business. The data controller is :name.',
        'name' => '[Teacher name] (auto-entrepreneur)',
        'contact' => 'For any question about your data, write to:',
        'email' => 'privacy@tutora-learning.fr',
    ],

    'data' => [
        'title' => 'Data we store',
        'intro' => 'We only store what is needed to organise lessons:',
        'items' => [
            'teacher_account' => 'the teacher account: name, email address and password (hashed);',
            'students' => 'students\' names and email addresses;',
            'lessons' => 'lessons: date, time, duration and status;',
            'availabilities' => 'the teacher\'s availabilities;',
            'google_email' => 'the email address of the connected Google account;',
            'calendar_id' => 'the identifier of the Google calendar chosen for lessons;',
            'google_token' => 'the Google OAuth token, stored encrypted.',
        ],
    ],

    'google' => [
        'title' => 'Google user data',
        'intro' => 'When the teacher connects a Google account, Tutora uses Google Calendar only to:',
        'items' => [
            'read_calendar_list' => 'read the list of calendars, so the teacher can choose the calendar for lessons;',
            'manage_lesson_events' => 'create, update and delete lesson events on that chosen calendar.',
        ],
        'nothing_else' => 'Tutora does not read, change or delete any other event or calendar, and does nothing else with Google user data.',
        'no_sharing' => 'Google user data is never sold, never shared with third parties and never used for advertising.',
        'limited_use_before' => 'Tutora\'s use and transfer to any other app of information received from Google APIs will adhere to the',
        'limited_use_link' => 'Google API Services User Data Policy',
        'limited_use_after' => ', including the Limited Use requirements.',
    ],

    'hosting' => [
        'title' => 'Hosting',
        'body' => 'The application and its database are hosted by OVH in France.',
    ],

    'retention' => [
        'title' => 'Retention',
        'body' => 'Data is kept for as long as the account is in use, then deleted. The Google OAuth token is deleted as soon as the Google account is disconnected.',
    ],

    'disconnect' => [
        'title' => 'Disconnecting Google',
        'body' => 'The teacher can disconnect the Google account from Tutora at any time, which deletes the stored token. Access can also be revoked from the Google account settings at',
    ],

    'rights' => [
        'title' => 'Your rights',
        'body' => 'Under the GDPR, you can access, correct, delete or export your data, object to or restrict its processing, by writing to the contact address above.',
        'complaint' => 'You can also file a complaint with the French data protection authority, the CNIL:',
    ],
];
