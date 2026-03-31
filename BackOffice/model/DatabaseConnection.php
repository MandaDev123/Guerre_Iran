<?php

class DatabaseConnection
{
    // Instance unique de connexion partagee dans tout le projet
    private static $connection = null;

    // Environment variable support for Docker, with local XAMPP defaults
    private static function getDbHost() { return getenv('DB_HOST') ?: 'localhost'; }
    private static function getDbName() { return getenv('DB_NAME') ?: 'journal'; }
    private static function getDbUser() { return getenv('DB_USER') ?: 'root'; }
    private static function getDbPass() { $pass = getenv('DB_PASS'); return $pass !== false ? $pass : ''; }

    private function __construct()
    {
    }

    public static function getConnection()
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . self::getDbHost() . ';dbname=' . self::getDbName() . ';charset=utf8mb4';

            self::$connection = new PDO($dsn, self::getDbUser(), self::getDbPass(), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        return self::$connection;
    }
}
