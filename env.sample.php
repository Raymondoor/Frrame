<?php declare(strict_types=1);
return [
    'APP_PROD' => true,
    'APP_ERROR_ALL' => true,
    'APP_DEBUG' => true,
    'APP_NAME' => 'Frrame',
    'APP_VERSION' => '1.0.0',
    'APP_URL' => 'http://localhost', // set to app root
    'APP_LOCALE' => 'en',
    'APP_TIMEZONE' => 'UTC',

    'DB_DRIVER' => 'sqlite',
    'DB_DSN' => __DIR__.'/resource/data/database.db',
    'DB_USER' => null,
    'DB_PASS' => null,

    'MAIL_DRIVER' => 'smtp',
    'MAIL_HOST' => '',
    'MAIL_PORT' => 25,
    'MAIL_USER' => '',
    'MAIL_PASS' => '',
];