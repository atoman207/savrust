<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Display Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for image display and storage
    | handling across different server environments.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Default Display Method
    |--------------------------------------------------------------------------
    |
    | The default method to use for displaying images. Options:
    | - 'auto': Automatically detect the best method
    | - 'public_disk': Use direct public disk URLs (requires storage:link)
    | - 'streaming_endpoint': Use the streaming endpoint (always works)
    | - 'relative_path': Use relative paths (requires storage:link)
    |
    */
    'default_method' => env('IMAGE_DISPLAY_METHOD', 'auto'),

    /*
    |--------------------------------------------------------------------------
    | Fallback Methods
    |--------------------------------------------------------------------------
    |
    | Array of fallback methods to try if the primary method fails.
    | Methods will be tried in order until one succeeds.
    |
    */
    'fallback_methods' => [
        'public_disk',
        'streaming_endpoint',
        'relative_path',
    ],

    /*
    |--------------------------------------------------------------------------
    | Streaming Endpoint Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for the image streaming endpoint.
    |
    */
    'streaming' => [
        'enabled' => env('IMAGE_STREAMING_ENABLED', true),
        'cache_headers' => [
            'Cache-Control' => 'public, max-age=3600', // 1 hour
            'Expires' => null,
        ],
        'max_file_size' => env('IMAGE_MAX_STREAM_SIZE', 50 * 1024 * 1024), // 50MB
    ],

    /*
    |--------------------------------------------------------------------------
    | Public Disk Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for public disk access.
    |
    */
    'public_disk' => [
        'enabled' => env('IMAGE_PUBLIC_DISK_ENABLED', true),
        'timeout' => env('IMAGE_PUBLIC_DISK_TIMEOUT', 2), // seconds
        'verify_ssl' => env('IMAGE_VERIFY_SSL', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Path Normalization
    |--------------------------------------------------------------------------
    |
    | Settings for normalizing image paths across different environments.
    |
    */
    'normalization' => [
        'strip_absolute_paths' => env('IMAGE_STRIP_ABSOLUTE_PATHS', true),
        'strip_storage_prefix' => env('IMAGE_STRIP_STORAGE_PREFIX', true),
        'normalize_separators' => env('IMAGE_NORMALIZE_SEPARATORS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Error Handling
    |--------------------------------------------------------------------------
    |
    | How to handle image loading errors.
    |
    */
    'error_handling' => [
        'show_placeholders' => env('IMAGE_SHOW_PLACEHOLDERS', true),
        'log_errors' => env('IMAGE_LOG_ERRORS', true),
        'fallback_image' => env('IMAGE_FALLBACK_IMAGE', 'images/default-avatar.png'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    |
    | Performance-related configuration options.
    |
    */
    'performance' => [
        'lazy_loading' => env('IMAGE_LAZY_LOADING', true),
        'preload_critical' => env('IMAGE_PRELOAD_CRITICAL', true),
        'thumbnail_generation' => env('IMAGE_THUMBNAIL_GENERATION', false),
        'webp_support' => env('IMAGE_WEBP_SUPPORT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Server-Specific Overrides
    |--------------------------------------------------------------------------
    |
    | Override settings for specific server environments.
    | These can be set in your .env file.
    |
    */
    'servers' => [
        'localhost' => [
            'default_method' => 'public_disk',
            'fallback_methods' => ['streaming_endpoint'],
        ],
        'production' => [
            'default_method' => 'auto',
            'fallback_methods' => ['public_disk', 'streaming_endpoint', 'relative_path'],
        ],
        'shared_hosting' => [
            'default_method' => 'streaming_endpoint',
            'fallback_methods' => ['relative_path'],
            'public_disk' => ['enabled' => false],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Settings
    |--------------------------------------------------------------------------
    |
    | Debug and logging configuration for image display.
    |
    */
    'debug' => [
        'enabled' => env('IMAGE_DEBUG_ENABLED', false),
        'log_paths' => env('IMAGE_LOG_PATHS', false),
        'log_methods' => env('IMAGE_LOG_METHODS', false),
        'show_config_status' => env('IMAGE_SHOW_CONFIG_STATUS', true),
    ],
];
