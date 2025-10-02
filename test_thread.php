<?php
require_once 'src/Database.php';
require_once 'src/Session.php';
require_once 'src/Utils.php';
require_once 'src/Thread.php';

echo "=== Testing Thread Model ===\n\n";

// Test 1: create a thread
echo "1. Creating a test thread...\n";
$threadId = Thread::create(
    "Test Thread Title",
    "This is test content for our thread.",
    "test_user",
    "#ff3b35"
);
echo "Created thread with ID: $threadId\n\n";

// Test 2: Get the thread back
echo "2. Getting thread by ID...\n";
$thread = Thread::getById($threadId);
if ($thread) {
    echo "Found thread: " . $thread['title'] . "\n";
    echo "Content: " . $thread['content'] . "\n";
    echo "Created by: " . $thread['username'] . "\n\n";
} else {
    echo  "ERROR: Could not find thread!\n\n";
}

// Test 3: Get all active threads
echo "3. Getting all active threads...\n";
$threads = Thread::getActiveThreads();
echo "Found " . count($threads) . " active threads\n";
foreach ($threads as $t) {
    echo "- " . $t['title'] . " (ID: " . $t['id']. ")\n";
}

echo "\n=== Test Complete ===\n";
?>
