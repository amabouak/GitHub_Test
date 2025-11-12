<?php

namespace GitHubTest\TP7;

class DatabaseService
{
    private string $host;
    private string $database;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->database = getenv('DB_DATABASE') ?: 'testdb';
        $this->username = getenv('DB_USERNAME') ?: 'root';
        $this->password = getenv('DB_PASSWORD') ?: '';
    }

    public function getConnectionString(): string
    {
        return "mysql:host={$this->host};dbname={$this->database}";
    }

    public function getCredentials(): array
    {
        return [
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
