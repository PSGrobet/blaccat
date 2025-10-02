<?php

class Utils
{
    /**
     * Available colors for user identification
     */
    private static array $colors = [
        '#ffcb00', // yellow
        '#20ffcc', // cyan
        '#ff50aa', // pink
        '#20ff20', // green
        '#ff6b35', // orange
        '#4ecdc4', // teal
        '#45b7d1', // blue
        '#96ceb4', // sage
        '#ffa07a', // salmon
        '#dda0dd'  // plum
    ];

    /**
     * Generate random username from adjectives and nouns
     */
    public static function generateRandomUsername(): string
    {
        $adjectives = self::loadWordList('adjectives.txt');
        $nouns = self::loadWordList('nouns.txt');

        $adjective = $adjectives[array_rand($adjectives)];
        $noun = $nouns[array_rand($nouns)];

        return strtolower($adjective . '_' . $noun);
    }

    /**
     * Get random color for user
     */
    public static function getRandomColor(): string
    {
        return self::$colors[array_rand(self::$colors)];
    }

    /**
     * Load word list from file
     */
    private static function loadWordList(string $filename): array
    {
        $filepath = __DIR__ . '/../data/' . $filename;

        if (!file_exists($filepath)) {
            // Fallback words if files don't exist
            if ($filename === 'adjectives.txt') {
                return ['red', 'blue', 'green', 'bright', 'dark', 'swift', 'quiet', 'bold'];
            } else {
                return ['cat', 'dog', 'bird', 'fish', 'tree', 'rock', 'star', 'moon'];
            }
        }

        $words = file($filepath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return array_filter(array_map('trim', $words));
    }

    /**
     * Sanitize user input for storage (trim only, no HTML encoding)
     */
    public static function sanitizeInput(string $input): string
    {
        return trim($input);
    }

    /**
     * Escape output for safe HTML display
     */
    public static function escapeOutput(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Validate thread title
     */
    public static function validateTitle(string $title): array
    {
        $errors = [];

        if (empty(trim($title))) {
            $errors[] = 'Title cannot be empty';
        }

        if (strlen($title) > 200) {
            $errors[] = 'Title cannot exceed 200 characters';
        }

        return $errors;
    }

    /**
     * Validate content (thread or comment)
     */
    public static function validateContent(string $content): array
    {
        $errors = [];

        if (empty(trim($content))) {
            $errors[] = 'Content cannot be empty';
        }

        if (strlen($content) > 5000) {
            $errors[] = 'Content cannot exceed 5000 characters';
        }

        return $errors;
    }

    /**
     * Generate simple math captcha
     */
    public static function generateCaptcha(): array
    {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $answer = $num1 + $num2;

        return [
            'question' => "What is {$num1} + {$num2}?",
            'answer' => $answer
        ];
    }

    /**
     * Verify captcha answer
     */
    public static function verifyCaptcha(int $userAnswer, int $correctAnswer): bool
    {
        return $userAnswer === $correctAnswer;
    }

    /**
     * Format relative time (e.g., "2 hours ago")
     */
    public static function timeAgo(string $datetime): string
    {
        $time = time() - strtotime($datetime);

        if ($time < 60) return 'just now';
        if ($time < 3600) return floor($time / 60) . 'm ago';
        if ($time < 86400) return floor($time / 3600) . 'h ago';
        if ($time < 604800) return floor($time / 86400) . 'd ago';

        return date('M j, Y', strtotime($datetime));
    }
}
