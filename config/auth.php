<?php

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // ✅ Applicant guard for public job applicants
        'applicant' => [
            'driver' => 'session',
            'provider' => 'applicants',
        ],

        // ✅ Client guard for B2B clients
        'client' => [
            'driver' => 'session',
            'provider' => 'clients',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        // ✅ Applicant provider
        'applicants' => [
            'driver' => 'eloquent',
            'model' => App\Models\hrm\ApplicantAccount::class,
        ],

        // ✅ Client provider - uses your existing Client model
        'clients' => [
            'driver' => 'eloquent',
            'model' => App\Models\Client::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        // ✅ Applicant password reset
        'applicants' => [
            'provider' => 'applicants',
            'table' => 'applicant_password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        // ✅ Client password reset
        'clients' => [
            'provider' => 'clients',
            'table' => 'client_password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];