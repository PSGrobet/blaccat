<?php
/**
 * Database Configuration
 * SQLite configuration for Blaccat
 */

return [
    'driver' => 'sqlite',
    'database' => __DIR__ . '/../data/blaccat.db',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
