<?php
require_once 'src/Database.php';
require_once 'src/Thread.php';
require_once 'src/Session.php';
require_once 'src/Utils.php';

echo "=== Testing Thread Creation Logic ===\n";

// Test the core functionality directly
try {
    // Start session and create user
    $userData = Session::getUserData();
    echo "User: {$userData['username']} ({$userData['color']})\n";

    // Test validation
    $title = "Test Thread Title";
    $content = "This is test content for validation.";

    $titleErrors = Utils::validateTitle($title);
    $contentErrors = Utils::validateContent($content);

    if (empty($titleErrors) && empty($contentErrors)) {
        echo "Validation: PASSED\n";

        // Create thread directly
        $threadId = Thread::create($title, $content, $userData['username'], $userData['color']);
        echo "Thread created with ID: $threadId\n";

        // Verify it was created
        $thread = Thread::getById($threadId);
        echo "Verification: Thread '{$thread['title']}' exists\n";

    } else {
        echo "Validation errors: " . implode(', ', array_merge($titleErrors, $contentErrors)) . "\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "=== Test Complete ===\n";
?>
