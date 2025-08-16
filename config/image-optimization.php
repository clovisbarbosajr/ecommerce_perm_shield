<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configurações de Otimização de Imagens
    |--------------------------------------------------------------------------
    |
    | Este arquivo contém as configurações para otimização automática
    | de imagens no sistema.
    |
    */

    'default' => [
        'quality' => 85,
        'max_width' => 800,
        'max_height' => 800,
        'thumb_quality' => 80,
        'thumb_width' => 150,
        'thumb_height' => 150,
    ],

    'sizes' => [
        'thumb' => [
            'width' => 150,
            'height' => 150,
            'quality' => 80,
            'suffix' => '_thumb'
        ],
        'small' => [
            'width' => 300,
            'height' => 300,
            'quality' => 85,
            'suffix' => '_small'
        ],
        'medium' => [
            'width' => 600,
            'height' => 600,
            'quality' => 85,
            'suffix' => '_medium'
        ],
        'large' => [
            'width' => 800,
            'height' => 800,
            'quality' => 85,
            'suffix' => '_large'
        ],
        'original' => [
            'width' => null,
            'height' => null,
            'quality' => 90,
            'suffix' => ''
        ]
    ],

    'formats' => [
        'webp' => [
            'enabled' => true,
            'quality' => 85,
            'fallback' => true
        ],
        'jpg' => [
            'enabled' => true,
            'quality' => 85
        ],
        'png' => [
            'enabled' => true,
            'optimize' => true
        ]
    ],

    'storage' => [
        'disk' => 'public',
        'keep_original' => true,
        'cleanup_after_days' => 30
    ],

    'optimization' => [
        'auto_optimize_on_upload' => true,
        'generate_thumbnails' => true,
        'convert_to_webp' => true,
        'strip_metadata' => true,
        'progressive_jpeg' => true
    ],

    'cache' => [
        'enabled' => true,
        'ttl' => 86400, // 24 horas
        'prefix' => 'img_opt_'
    ],

    'commands' => [
        'batch_size' => 100,
        'memory_limit' => '512M',
        'timeout' => 300
    ]
];
