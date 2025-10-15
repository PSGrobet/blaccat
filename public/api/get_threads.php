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

try {
    // Get limit from URL parameter (default to 20)
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;

    // Ensure limit is reasonable (between 1 and 50)
    $limit = max(1, min(50, $limit));

    // Get active threads
    $threads = Thread::getActiveThreads($limit);

    // Format the response
    $response = [
        'threads' => [],
        'count' => count($threads)
    ];

    // Format each thread
    foreach ($threads as $thread) {
        // Get comment count for this thread
        $commentCount = Comment::countByThreadId($thread['id']);

        $response['threads'][] = [
            'id' => (int)$thread['id'],
            'title' => $thread['title'],
            'content' => substr($thread['content'], 0, 150) . (strlen($thread['content']) > 150 ? '...' : ''),
            'username' => $thread['username'],
            'user_color' => $thread['user_color'],
            'created_at' => $thread['created_at'],
            'last_activity' => $thread['last_activity'],
            'comment_count' => $commentCount,
            'time_ago' => Utils::timeAgo($thread['last_activity'])
        ];
    }

    // Send successful response
    echo json_encode($response);

} catch (Exception $e) {
    // Handle any errors
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);

    // Log the actual error for debugging
    error_log('get_threads.php error: ' . $e->getMessage());
}
?>
