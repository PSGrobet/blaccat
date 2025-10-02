<?php

class Session
{
    private static bool $started = false;

    /**
     * Start session if not already started
     */
    public static function start(): void
    {
        if (!self::$started) {
            session_start();
            self::$started = true;
        }
    }

    /**
     * Get or create user session data
     */
    public static function getUserData(): array
    {
        self::start();

        if (!isset($_SESSION['user'])) {
            self::createUser();
        }

        return $_SESSION['user'];
    }

    /**
     * Create new user session with random username and color
     */
    private static function createUser(): void
    {
        $username = Utils::generateRandomUsername();
        $color = Utils::getRandomColor();

        $_SESSION['user'] = [
            'username' => $username,
            'color' => $color,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Store in database for consistency
        self::storeUserSession($username, $color);
    }

    /**
     * Store user session in database
     */
    private static function storeUserSession(string $username, string $color): void
    {
        try {
            Database::execute(
                'INSERT OR REPLACE INTO sessions (session_id, username, user_color) VALUES (?, ?, ?)',
                [session_id(), $username, $color]
            );
        } catch (Exception $e) {
            // If database fails, user data is still in PHP session
            error_log('Failed to store user session: ' . $e->getMessage());
        }
    }

    /**
     * Get current username
     */
    public static function getUsername(): string
    {
        $user = self::getUserData();
        return $user['username'];
    }

    /**
     * Get current user color
     */
    public static function getUserColor(): string
    {
        $user = self::getUserData();
        return $user['color'];
    }

    /**
     * Clean old sessions from database (call periodically)
     */
    public static function cleanOldSessions(): void
    {
        try {
            // Remove sessions older than 24 hours
            Database::execute(
                'DELETE FROM sessions WHERE created_at < datetime("now", "-1 day")'
            );
        } catch (Exception $e) {
            error_log('Failed to clean old sessions: ' . $e->getMessage());
        }
    }

    /**
     * Set CSRF token
     */
    public static function setCSRFToken(): string
    {
        self::start();
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken(string $token): bool
    {
        self::start();
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
