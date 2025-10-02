<?php
require_once 'src/Database.php';
require_once 'src/Session.php';
require_once 'src/Utils.php';
require_once 'src/Thread.php';
require_once 'src/Comment.php';

echo "=== Testing Comment Model ===\n\n";

// First, create a thread to comment on
echo "1. Creating a test thread...\n";
$threadId = Thread::create(
    "Thread for Comments",
    "This thread will have comments",
    "thread_author",
    "#22ffcc"
);
echo "Created thread with ID: $threadId\n\n";

// Test 1: Add some comments
echo "2. Adding comments...\n";
$comment1Id = Comment::create($threadId, "First comment!", "user_one", "#ff50aa");
$comment2Id = Comment::create($threadId, "Second comment", "user_two", "#ffcb00");
echo "Created comments with IDs: $comment1Id, $comment2Id\n\n";

// Test 2: Get comment from the thread
echo "3. Getting comments for thread\n";
$comments = Comment::getByThreadId($threadId);
echo "Found " . count($comments) . " comments:\n";
foreach ($comments as $comment) {
    echo "- {$comment['username']}: {$comment['content']}\n";
}
echo "\n";

// Test 3: Count Comments
echo "4. Counting comments...\n";
$count = Comment::countByThreadId($threadId);
echo "Thread has $count comments\n\n";

// Test 4: Check if thread activity was updated
echo "5. Checking thread activity update...\n";
$thread = Thread::getById($threadId);
echo "Thread last activity: {$thread['last_activity']}\n\n";

echo "=== Test Complete ===\n";
?>




