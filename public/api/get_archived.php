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
    // Get pagination parameters
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $perPage = isset($_GET['per_page']) ? max(1, min(50, (int)$_GET['per_page'])) : 20;
    $offset = ($page - 1) * $perPage;
    
    // Get archived threads
    $sql = "SELECT id, title, content, username, user_color, created_at, last_activity 
            FROM threads 
            WHERE is_archived = 1 
            ORDER BY last_activity DESC 
            LIMIT ? OFFSET ?";
    
    $stmt = Database::execute($sql, [$perPage, $offset]);
    $threads = $stmt->fetchAll();
    
    // Get total count for pagination
    $countStmt = Database::execute("SELECT COUNT(*) FROM threads WHERE is_archived = 1");
    $totalCount = (int)$countStmt->fetchColumn();
    
    // Format the response
    $response = [
        'threads' => [],
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total_threads' => $totalCount,
            'total_pages' => ceil($totalCount / $perPage)
        ]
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
    error_log('get_archived.php error: ' . $e->getMessage());
}
?>
