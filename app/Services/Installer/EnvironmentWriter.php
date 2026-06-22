<?php

namespace App\Services\Installer;

class EnvironmentWriter
{
    public function writeDatabaseConfig(array $database): void
    {
        $envPath = base_path('.env');

        if (!file_exists($envPath)) {
            copy(base_path('.env.example'), $envPath);
        }

        $env = file_get_contents($envPath);

        $replacements = [
            'DB_HOST' => $database['db_host'],
            'DB_PORT' => $database['db_port'],
            'DB_DATABASE' => $database['db_database'],
            'DB_USERNAME' => $database['db_username'],
            'DB_PASSWORD' => $database['db_password'] ?? '',
        ];

        foreach ($replacements as $key => $value) {
            $env = $this->setEnvValue($env, $key, $value);
        }

        file_put_contents($envPath, $env);
    }

    protected function setEnvValue(string $env, string $key, string $value): string
    {
        $escaped = str_contains($value, ' ') ? "\"{$value}\"" : $value;

        if (preg_match("/^{$key}=.*/m", $env)) {
            return preg_replace("/^{$key}=.*/m", "{$key}={$escaped}", $env);
        }

        return rtrim($env) . PHP_EOL . "{$key}={$escaped}" . PHP_EOL;
    }
}
