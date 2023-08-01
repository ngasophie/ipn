<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for all database work. Of course
    | you may use many connections at once using the Database library.
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Here are each of the database connections setup for your application.
    | Of course, examples of configuring each database platform that is
    | supported by Laravel is shown below to make development simple.
    |
    |
    | All database work in Laravel is done through the PHP PDO facilities
    | so make sure you have the driver for your particular database of
    | choice installed on your machine before you begin development.
    |
    */

    'connections' => [
        'sqlite' => [
            'driver'                  => 'sqlite',
            'url'                     => env('DATABASE_URL'),
            'database'                => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix'                  => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],

        'mysql' => [
            'driver'         => 'mysql',
            'url'            => env('DB_URL'),
            'host'           => env('DB_HOST', '127.0.0.1'),
            'port'           => env('DB_PORT', '3306'),
            'database'       => env('DB_DATABASE', 'forge'),
            'username'       => env('DB_USERNAME', 'forge'),
            'password'       => env('DB_PASSWORD', ''),
            'unix_socket'    => env('DB_SOCKET', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_slave' => [
            'driver'         => 'mysql',
            'url'            => env('DB_URL_SLAVE'),
            'host'           => env('DB_HOST_SLAVE', '127.0.0.1'),
            'port'           => env('DB_PORT_SLAVE', '3306'),
            'database'       => env('DB_DATABASE_SLAVE', 'forge'),
            'username'       => env('DB_USERNAME_SLAVE', 'forge'),
            'password'       => env('DB_PASSWORD_SLAVE', ''),
            'unix_socket'    => env('DB_SOCKET_SLAVE', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_ecom' => [
            'driver'         => 'mysql',
            'url'            => env('DB_URL_ECOM'),
            'host'           => env('DB_HOST_ECOM', '127.0.0.1'),
            'port'           => env('DB_PORT_ECOM', '3306'),
            'database'       => env('DB_DATABASE_ECOM', 'forge'),
            'username'       => env('DB_USERNAME_ECOM', 'forge'),
            'password'       => env('DB_PASSWORD_ECOM', ''),
            'unix_socket'    => env('DB_SOCKET_ECOM', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_erp' => [
            'driver'         => 'mysql',
            'url'            => env('DB_URL_ERP'),
            'host'           => env('DB_HOST_ERP', '127.0.0.1'),
            'port'           => env('DB_PORT_ERP', '3306'),
            'database'       => env('DB_DATABASE_ERP', 'forge'),
            'username'       => env('DB_USERNAME_ERP', 'forge'),
            'password'       => env('DB_PASSWORD_ERP', ''),
            'unix_socket'    => env('DB_SOCKET_ERP', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_erp_log' => [
            'driver'         => 'mysql',
            'url'            => env('DB_URL_ERP_LOG'),
            'host'           => env('DB_HOST_ERP_LOG', '127.0.0.1'),
            'port'           => env('DB_PORT_ERP_LOG', '3306'),
            'database'       => env('DB_DATABASE_ERP_LOG', 'forge'),
            'username'       => env('DB_USERNAME_ERP_LOG', 'forge'),
            'password'       => env('DB_PASSWORD_ERP_LOG', ''),
            'unix_socket'    => env('DB_SOCKET_ERP_LOG', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_report' => [
            'driver'         => 'mysql',
            'url'            => env('DATABASE_URL'),
            'host'           => env('DB_HOST_REPORT', '127.0.0.1'),
            'port'           => env('DB_PORT_REPORT', '3306'),
            'database'       => env('DB_DATABASE_REPORT', 'forge'),
            'username'       => env('DB_USERNAME_REPORT', 'forge'),
            'password'       => env('DB_PASSWORD_REPORT', ''),
            'unix_socket'    => env('DB_SOCKET', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mysql_call_center' => [
            'driver'         => 'mysql',
            'url'            => env('DB_URL_CALL_CENTER'),
            'host'           => env('DB_HOST_CALL_CENTER', '127.0.0.1'),
            'port'           => env('DB_PORT_CALL_CENTER', '3306'),
            'database'       => env('DB_DATABASE_CALL_CENTER', 'forge'),
            'username'       => env('DB_USERNAME_CALL_CENTER', 'forge'),
            'password'       => env('DB_PASSWORD_CALL_CENTER', ''),
            'unix_socket'    => env('DB_SOCKET_CALL_CENTER', ''),
            'charset'        => 'utf8mb4',
            'collation'      => 'utf8mb4_unicode_ci',
            'prefix'         => '',
            'prefix_indexes' => true,
            'strict'         => false,
            'engine'         => null,
            'options'        => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver'         => 'pgsql',
            'url'            => env('DATABASE_URL'),
            'host'           => env('DB_HOST', '127.0.0.1'),
            'port'           => env('DB_PORT', '5432'),
            'database'       => env('DB_DATABASE', 'forge'),
            'username'       => env('DB_USERNAME', 'forge'),
            'password'       => env('DB_PASSWORD', ''),
            'charset'        => 'utf8',
            'prefix'         => '',
            'prefix_indexes' => true,
            'search_path'    => 'public',
            'sslmode'        => 'prefer',
        ],

        'sqlsrv' => [
            'driver'         => 'sqlsrv',
            'url'            => env('DATABASE_URL'),
            'host'           => env('DB_HOST', 'localhost'),
            'port'           => env('DB_PORT', '1433'),
            'database'       => env('DB_DATABASE', 'forge'),
            'username'       => env('DB_USERNAME', 'forge'),
            'password'       => env('DB_PASSWORD', ''),
            'charset'        => 'utf8',
            'prefix'         => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run in the database.
    |
    */

    'migrations' => 'migrations',

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as APC or Memcached. Laravel makes it easy to dig right in.
    |
    */

    'redis' => [
        'client' => env('REDIS_CLIENT', 'predis'),

        'default' => [
            'url'      => env('REDIS_URL'),
            'host'     => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port'     => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        // Create a custom connection to use redis sentinel
        'cache_sentinel' => [
            // Set the Sentinel Host from Environment (optional you can hardcode if you want to use in prod only)
            [
                'host' => env('REDIS_SENTINEL_CACHE_1'),
                'port' => env('REDIS_SENTINEL_CACHE_PORT_1'),
            ],
            [
                'host' => env('REDIS_SENTINEL_CACHE_2'),
                'port' => env('REDIS_SENTINEL_CACHE_PORT_2'),
            ],
            [
                'host' => env('REDIS_SENTINEL_CACHE_3'),
                'port' => env('REDIS_SENTINEL_CACHE_PORT_3'),
            ],
            'options' => [
                'replication' => 'sentinel',
                'service'     => env('REDIS_SENTINEL_CACHE_SERVICE', 'redis'),
                'parameters'  => [
                    'password' => env('REDIS_CACHE_PASSWORD', null),
                    'database' => env('REDIS_CACHE_DB', 0),
                ],
                'sentinel_timeout' => env('REDIS_SENTINEL_TIMEOUT', 6),
                'prefix'           => 'c:',
            ],
        ],

        'queue_sentinel' => [
            // Set the Sentinel Host from Environment (optional you can hardcode if you want to use in prod only)
            [
                'host' => env('REDIS_SENTINEL_QUEUE_1'),
                'port' => env('REDIS_SENTINEL_QUEUE_PORT_1'),
            ],
            [
                'host' => env('REDIS_SENTINEL_QUEUE_2'),
                'port' => env('REDIS_SENTINEL_QUEUE_PORT_2'),
            ],
            [
                'host' => env('REDIS_SENTINEL_QUEUE_3'),
                'port' => env('REDIS_SENTINEL_QUEUE_PORT_3'),
            ],
            'options' => [
                'replication' => 'sentinel',
                'service'     => env('REDIS_SENTINEL_QUEUE_SERVICE', 'redis'),
                'parameters'  => [
                    'password' => env('REDIS_QUEUE_PASSWORD', null),
                    'database' => env('REDIS_QUEUE_DB', 0),
                ],
                'sentinel_timeout' => env('REDIS_SENTINEL_TIMEOUT', 6),
                'prefix'           => 'q:',
            ],
        ],
    ],
];
