<?php

namespace Core;

use PDO;

// Singleton
class Database
{
    private static $db = null;

    private static array $config = [
        'database' => [
            'host' => 'localhost',
            'port' => 3306,
            'dbname' => 'gestion_stagiaires',
        ],
        'login' => [
            'username' => 'root',
            'password' => '',
        ]
    ];

    public function __construct() {}

    public static function db()
    {
        if (self::$db === null) {
            $dsn = 'mysql:' . http_build_query(self::$config['database'], '', ';');

            self::$db = new PDO($dsn, self::$config['login']['username'], self::$config['login']['password'], [
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }

        return self::$db;
    }
}
