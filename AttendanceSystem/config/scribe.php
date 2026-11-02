<?php

use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Extracting\Strategies;

use function Knuckles\Scribe\Config\configureStrategy;

return [

    // API documentation title
    'title' => 'Attendance Management and Monitoring System API',

    // API description
    'description' => 'API documentation for the Attendance Management and Monitoring System.',

    // Introduction
    'intro_text' => <<<'INTRO'
        Welcome to the Attendance Management and Monitoring System API documentation.

        This API allows users and managers to manage attendance records and user accounts.

        Authentication uses JWT Bearer Tokens. Include your token in the Authorization header when accessing protected endpoints.
        INTRO,

    // Base URL
    'base_url' => config('app.url'),

    // Routes to include in documentation
    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/v1/*'],
                'domains' => ['*'],
            ],
            'include' => [],
            'exclude' => [],
        ],
    ],

    // Documentation output
    'type' => 'laravel',

    'theme' => 'default',

    'static' => [
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        'add_routes' => true,
        'docs_url' => '/docs',
        'assets_directory' => null,
        'middleware' => [],
    ],

    'external' => [
        'html_attributes' => [],
    ],

    // API testing
    'try_it_out' => [
        'enabled' => true,
        'base_url' => null,
        'use_csrf' => false,
        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    // JWT Authentication
    'auth' => [
        'enabled' => true,
        'default' => true,
        'in' => AuthIn::BEARER->value,
        'name' => 'Authorization',
        'use_value' => env('SCRIBE_AUTH_KEY'),
        'placeholder' => 'YOUR_JWT_TOKEN',
        'extra_info' => 'Log in using your account to obtain a JWT token. Include the token as a Bearer token in the Authorization header.',
    ],

    // Example request languages
    'example_languages' => [
        'bash',
        'javascript',
    ],

    // Postman collection
    'postman' => [
        'enabled' => true,
        'overrides' => [],
    ],

    // OpenAPI specification
    'openapi' => [
        'enabled' => true,
        'version' => '3.0.3',
        'overrides' => [],
        'generators' => [],
    ],

    // Documentation groups
    'groups' => [
        'default' => 'Endpoints',
        'order' => [],
    ],

    // Logo
    'logo' => false,

    // Last updated
    'last_updated' => 'Last updated: {date:F j, Y}',

    // Example data
    'examples' => [
        'faker_seed' => 1234,
        'models_source' => [
            'factoryCreate',
            'factoryMake',
            'databaseFirst',
        ],
    ],

    // Documentation extraction strategies
    'strategies' => [
        'metadata' => [
            ...Defaults::METADATA_STRATEGIES,
        ],

        'headers' => [
            ...Defaults::HEADERS_STRATEGIES,

            Strategies\StaticData::withSettings(data: [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ]),
        ],

        'urlParameters' => [
            ...Defaults::URL_PARAMETERS_STRATEGIES,
        ],

        'queryParameters' => [
            ...Defaults::QUERY_PARAMETERS_STRATEGIES,
        ],

        'bodyParameters' => [
            ...Defaults::BODY_PARAMETERS_STRATEGIES,
        ],

        'responses' => configureStrategy(
            Defaults::RESPONSES_STRATEGIES,
            Strategies\Responses\ResponseCalls::withSettings(
                only: ['GET *'],
                config: [
                    'app.debug' => false,
                ]
            )
        ),

        'responseFields' => [
            ...Defaults::RESPONSE_FIELDS_STRATEGIES,
        ],
    ],

    // Database connections used during response generation
    'database_connections_to_transact' => [
        config('database.default'),
    ],

    'fractal' => [
        'serializer' => null,
    ],

];
