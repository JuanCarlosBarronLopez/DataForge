<?php

declare(strict_types=1);

use DataForge\Support\Env;

$root = dirname(__DIR__);

return [
    'name'    => 'Data Forge',
    'company' => 'OMNARA S.A.S.',
    'env'     => Env::get('APP_ENV', 'development'),
    'debug'   => Env::bool('APP_DEBUG', false),
    'version' => Env::get('APP_VERSION', '5.0.0'),
    'key'     => Env::get('APP_KEY', ''),
    'url'     => Env::get('APP_URL', 'http://localhost:8080'),

    'paths' => [
        'root'       => $root,
        'templates'  => $root.'/templates',
        'storage'    => $root.'/storage',
        'logs'       => $root.'/storage/logs',
        'cache'      => $root.'/storage/cache',
        'framework'  => $root.'/storage/framework',
        'uploads'    => $root.'/storage/uploads/avatars',
        'migrations' => $root.'/database/migrations',
    ],
];
