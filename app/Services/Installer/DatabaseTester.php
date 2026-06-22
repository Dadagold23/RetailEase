<?php

namespace App\Services\Installer;

use PDO;
use Throwable;

class DatabaseTester
{
    public function test(array $database): array
    {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s',
                $database['db_host'],
                $database['db_port'],
                $database['db_database']
            );

            new PDO(
                $dsn,
                $database['db_username'],
                $database['db_password'] ?? '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );

            return ['ok' => true, 'message' => 'Database connection successful.'];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
