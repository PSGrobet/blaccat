<?php
require_once 'src/Database.php';
require_once 'src/Thread.php';
require_once 'src/Comment.php';
require_once 'src/Session.php';
require_once 'src/Utils.php';

echo "=== Testing Comment Creation Logic ===\n";

try {
    // First, make sure we have a thread to comment on
    echo "1. Getting existing thread...\n";
    $threads = Thread::getActiveThreads(1);

    if (empty($threads)) {
        echo "No threads found, creating one first...\n";
        $userData = Session::getUserData();
        $threadId = Thread::create(
            "Thread for Comment Test",
            "This thread is for testing comments.",
            $userData['username'],
            $userData['color']
        );
        echo "Created thread ID: $threadId\n";
    } else {
        $threadId = $threads[0]['id'];
        echo "Using existing thread ID: $threadId\n";
    }

    // Get user data (might be same as thread creator, might be different)
    $userData = Session::getUserData();
    echo "2. Commenter: {$userData['username']} ({$userData['color']})\n";

    // Test validation
    $content = "This is a test comment for validation and database insertion.";
    $contentErrors = Utils::validateContent($content);

    if (empty($contentErrors)) {
        echo "3. Validation: PASSED\n";

        // Create comment directly
        $commentId = Comment::create($threadId, $content, $userData['username'], $userData['color']);
        echo "4. Comment created with ID: $commentId\n";

        // Verify comment was created and thread activity updated
        $comments = Comment::getByThreadId($threadId);
        $thread = Thread::getById($threadId);

        echo "5. Verification:\n";
        echo "   - Thread has " . count($comments) . " comments\n";
        echo "   - Thread last activity: {$thread['last_activity']}\n";
        echo "   - Latest comment: '{$comments[array_key_last($comments)]['content']}'\n";

    } else {
        echo "3. Validation errors: " . implode(', ', $contentErrors) . "\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "=== Test Complete ===\n";
?>
