<?php

class Comment
{
    /**
     * Get all comments for a specific thread
     */
    public static function getByThreadId(int $threadId): array
    {
        $sql = "SELECT id, content, username, user_color, created_at
        FROM comments
        WHERE thread_id = ?
        ORDER BY created_at ASC";

        $stmt = Database::execute($sql, [$threadId]);
        return $stmt->fetchAll();
    }

    /**
     * Create a new comment
     */
    public static function create(int $threadId, string $content, string $username, string $userColor): int
    {
        $sql = "INSERT INTO comments (thread_id, content, username, user_color)
        VALUES (?, ?, ?, ?)";

        Database::execute($sql, [$threadId, $content, $username, $userColor]);

        // Update the thread's last activity when someone comments
        Thread::updateLastActivity($threadId);

        return (int) Database::lastInsertId();
    }

    /**
     * Count comments for a thread
     */
    public static function countByThreadId(int $threadId): int
    {
        $sql = "SELECT COUNT(*) FROM comments WHERE thread_id = ?";

        $stmt = Database::execute($sql, [$threadId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Get recent comments across all threads (for activity tracking)
     */
    public static function getRecent(int $limit = 10): array
    {
        $sql = "SELECT c.*, t.title as thread_title
        FROM comments c
        JOIN threads t ON c.thread_id = t.id
        WHERE t.is_archived = 0
        ORDER BY c.created_at DESC
        LIMIT ?";

        $stmt = Database::execute($sql, [$limit]);
        return $stmt->fetchAll();
    }
}
