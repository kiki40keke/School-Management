<?php

namespace App\Lib;

use PDO;
use PDOException;

class DatabaseConnection
{
    const HOST = 'localhost';
    const DB_NAME = 'ecoleeta';
    const USERNAME = 'root';
    const PASSWORD = '3059';

    private ?PDO $database = null;

    public function getConnection(): PDO
    {
        if ($this->database === null) {
            try {
                $this->database = new PDO(
                    'mysql:host=' . self::HOST . ';dbname=' . self::DB_NAME . ';charset=utf8',
                    self::USERNAME,
                    self::PASSWORD,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                    ]
                );
            } catch (PDOException $e) {
                // Handle the error appropriately
                // For example, log the error or display a message to the user
                die('Unable to connect to database: ' . $e->getMessage());
            }
        }

        return $this->database;
    }
}
