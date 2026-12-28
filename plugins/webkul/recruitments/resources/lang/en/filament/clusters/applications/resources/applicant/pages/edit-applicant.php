<?php

return [
    'create-employee' => 'Create Employee',
    'goto-employee'   => 'Go to Employee',

    'notification' => [
        'title' => 'Applicant updated',
        'body'  => 'The applicant has been updated successfully.',
    ],

    'header-actions' => [
        'delete' => [
            'notification' => [
                'title' => 'Applicant deleted',
                'body'  => 'The applicant has been deleted successfully.',
            ],
        ],
        'force-delete' => [
            'notification' => [
                'title' => 'Applicant deleted',
                'body'  => 'The applicant has been force deleted successfully.',
            ],
        ],

        'restore' => [
            'notification' => [
                'title' => 'Applicant restored',
                'body'  => 'The applicant has been restored successfully.',
            ],
        ],

        'refuse' => [
            'title'        => 'Refuse Reason',
            'form'         => [
                'fields' => [
                    'notify'   => 'Notify',
                    'email-to' => 'Email To',
                ],
            ],
            'notification' => [
                'title' => 'Applicant refused',
                'body'  => 'The applicant has been refused successfully.',
            ],
        ],

        'reopen' => [
            'title'        => 'Reopen Applicant',
            'notification' => [
                'title' => 'Applicant reopened',
                'body'  => 'The applicant has been reopened successfully.',
            ],
        ],

        'state' => [
            'notification' => [
                'title' => 'Applicant state updated',
                'body'  => 'The applicant state has been updated successfully.',
            ],
        ],
    ],

    'mail' => [
        'application-refused' => [
            'subject' => 'Your Job Application: :application',
        ],

        'application-confirm' => [
            'subject' => 'Your Job Application: :job_position',
        ],
        'interviewer-assigned' => [
            'subject'      => 'You have been assigned to the Applicant :applicant.',
            'notification' => [
                'title' => 'Unable to Send Assignment Email',
                'body'  => 'The interviewers were saved, but the email could not be delivered to: :failures',
                'item'  => ':interviewer (:reason)',
            ],
        ],
    ],
];
