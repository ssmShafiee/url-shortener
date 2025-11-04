<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    //using Singleton pattern for db connection
    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/../Config/config.php';
            $db = $config['db'];

            $host = $db['host'] ?? '127.0.0.1';
            $port = $db['port'] ?? 3306;
            $dbname = $db['dbname'] ?? 'shortener';
            $charset = 'utf8mb4';

            $dbStr = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

            try {
                self::$pdo = new PDO($dbStr, $db['user'], $db['pass'], $db['options']);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
