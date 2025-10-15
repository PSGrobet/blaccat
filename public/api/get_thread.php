<?php
// Include our classes
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Thread.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Comment.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Session.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Utils.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/RateLimiter.php';

// Set JSON response header
header('Content-Type: application/json');

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get thread ID from URL parameter
$threadId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($threadId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid thread ID']);
    exit;
}

try {
    // Get the thread
    $thread = Thread::getById($threadId);

    if (!$thread) {
        http_response_code(404);
        echo json_encode(['error' => 'Thread not found']);
        exit;
    }

    // Get comments for this thread
    $comments = Comment::getByThreadId($threadId);

    // Format the response
    $response = [
        'thread' => [
            'id' => (int)$thread['id'],
            'title' => $thread['title'],
            'content' => $thread['content'],
            'username' => $thread['username'],
            'user_color' => $thread['user_color'],
            'created_at' => $thread['created_at'],
            'last_activity' => $thread['last_activity']
        ],
        'comments' => []
    ];

    // Format comments
    foreach ($comments as $comment) {
        $response['comments'][] = [
            'id' => (int)$comment['id'],
            'content' => $comment['content'],
            'username' => $comment['username'],
            'user_color' => $comment['user_color'],
            'created_at' => $comment['created_at']
        ];
    }

    // Send successful response
    echo json_encode($response);

} catch (Exception $e) {
    // Handle any errors
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);

    // Log the actual error for debugging
    error_log('get_thread.php error: ' . $e->getMessage());
}
?>
