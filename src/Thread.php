<?php

class Thread
{
    /**
     * Get all active threads (not archived) ordered by last activity
     */
    public static function getActiveThreads(int $limit = 20): array
    {
        $sql = "SELECT id, title, content, username, user_color, created_at, last_activity
                FROM threads
                WHERE is_archived = 0
                ORDER BY last_activity DESC
                LIMIT ?";

        $stmt = Database::execute($sql, [$limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get a single thread by ID
     */
    public static function getById(int $id): ?array
    {
        $sql = "SELECT id, title, content, username, user_color, created_at, last_activity, is_archived
                FROM threads
                WHERE id = ?";

        $stmt = Database::execute($sql, [$id]);
        $thread = $stmt->fetch();

        return $thread ? $thread : null;
    }

    /**
     * Create a new thread
     */
    public static function create(string $title, string $content, string $username, string $userColor): int
    {
        $sql = "INSERT INTO threads (title, content, username, user_color)
                VALUES (?, ?, ?, ?)";

        Database::execute($sql, [$title, $content, $username, $userColor]);

        return (int) Database::lastInsertId();
    }

    /**
     * Update thread's last activity (called when someone comments)
     */
    public static function updateLastActivity(int $threadId): bool
    {
        $sql = "UPDATE threads
                SET last_activity = CURRENT_TIMESTAMP
                WHERE id = ?";

        $stmt = Database::execute($sql, [$threadId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Archive old threads that haven't been active
     */
    public static function archiveInactiveThreads(int $daysInactive = 7): int
    {
        $sql = "UPDATE threads
                SET is_archived = 1
                WHERE is_archived = 0
                AND last_activity < datetime('now', '-{$daysInactive} days')";

        $stmt = Database::execute($sql);
        return $stmt->rowCount();
    }
}
