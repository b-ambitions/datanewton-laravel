<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Datanewton API Key
    |--------------------------------------------------------------------------
    |
    | Your Datanewton API key for authentication.
    | Get your key at: https://datanewton.ru
    |
    */
    'api_key' => env('DATANEWTON_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for Datanewton API.
    |
    */
    'base_url' => env('DATANEWTON_BASE_URL', 'https://api.datanewton.ru'),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | Request timeout in seconds.
    |
    */
    'timeout' => env('DATANEWTON_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Configure retry attempts for failed requests.
    |
    */
    'retry' => [
        'times' => env('DATANEWTON_RETRY_TIMES', 3),
        'sleep' => env('DATANEWTON_RETRY_SLEEP', 100), // milliseconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Configure caching for API responses.
    |
    */
    'cache' => [
        'enabled' => env('DATANEWTON_CACHE_ENABLED', false),
        'ttl' => env('DATANEWTON_CACHE_TTL', 3600), // seconds
        'prefix' => env('DATANEWTON_CACHE_PREFIX', 'datanewton'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Enable logging of API requests and responses.
    |
    */
    'logging' => [
        'enabled' => env('DATANEWTON_LOGGING_ENABLED', false),
        'channel' => env('DATANEWTON_LOG_CHANNEL', 'stack'),
    ],
];