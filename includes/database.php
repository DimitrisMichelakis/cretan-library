<?php

function connectDatabase(): PDO
{
    $host = getenv('LIBRARY_DB_HOST') ?: '127.0.0.1';
    $port = getenv('LIBRARY_DB_PORT') ?: '3306';
    $user = getenv('LIBRARY_DB_USER') ?: 'root';
    $password = getenv('LIBRARY_DB_PASSWORD') ?: '';

    return new PDO(
        "mysql:host=$host;port=$port;dbname=cretan_library;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_EMULATE_PREPARES => false]
    );
}
