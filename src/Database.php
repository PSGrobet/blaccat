<?php

class Database
{
    private static ?PDO $instance = null;
    private static array $config;

    /**
     * Get database instance (Singleton pattern)
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            self::loadConfig();
            self::connect();
        }

        return self::$instance;
    }

    /**
     * Load database configuration
     */
    private static function loadConfig(): void
    {
        self::$config = require __DIR__ . '/../config/database.php';
    }

    /**
     * Create database connection
     */
    private static function connect(): void
    {
        try {
            $dsn = 'sqlite:' . self::$config['database'];

            self::$instance = new PDO(
                $dsn,
                null,
                null,
                self::$config['options']
            );

            // Create tables if they don't exist
            self::initializeDatabase();

        } catch (PDOException $e) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage());
        }
    }

    /**
     * Initialize database with schema if needed
     */
    private static function initializeDatabase(): void
    {
        $schemaFile = __DIR__ . '/../data/schema.sql';

        if (!file_exists(self::$config['database']) && file_exists($schemaFile)) {
            $schema = file_get_contents($schemaFile);
            self::$instance->exec($schema);
        }
    }

    /**
     * Execute a prepared statement with parameters
     */
    public static function execute(string $sql, array $params = []): PDOStatement
    {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Get last inserted ID
     */
    public static function lastInsertId(): string
    {
        return self::getInstance()->lastInsertId();
    }

    /**
     * Begin transaction
     */
    public static function beginTransaction(): bool
    {
        return self::getInstance()->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public static function commit(): bool
    {
        return self::getInstance()->commit();
    }

    /**
     * Rollback transaction
     */
    public static function rollback(): bool
    {
        return self::getInstance()->rollBack();
    }
}
