<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

if (!class_exists('Database', false)) {
    class Database {
        private static ?PDO $pdo = null;

        public static function instance(): PDO {
            global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $DB_CHARSET;

            if (self::$pdo === null) {
                $dsn = sprintf(
                    'mysql:host=%s;dbname=%s;charset=%s',
                    (string)$DB_HOST,
                    (string)$DB_NAME,
                    (string)($DB_CHARSET ?: 'utf8mb4')
                );

                self::$pdo = new PDO($dsn, (string)$DB_USER, (string)$DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            }

            return self::$pdo;
        }
    }
}

