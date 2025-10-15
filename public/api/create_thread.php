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

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    // Check rate limit: 5 threads per hour
    if (!RateLimiter::check('create_thread', 5, 3600)) {
        $blockedTime = RateLimiter::getBlockedTime('create_thread');
        $minutes = ceil($blockedTime / 60);
        http_response_code(429);
        echo json_encode([
            'error' => 'Rate limit exceeded',
            'message' => "You can create a new thread in {$minutes} minute(s)"
        ]);
        exit;
    }

    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);

    // If no JSON data, try form data
    if (!$input) {
        $input = $_POST;
    }

    // Validate required fields
    if (!isset($input['title']) || !isset($input['content']) || !isset($input['captcha_answer'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    // Get and sanitize input
    $title = Utils::sanitizeInput($input['title']);
    $content = Utils::sanitizeInput($input['content']);
    $captchaAnswer = (int)$input['captcha_answer'];

    // Verify CSRF token
    if (!isset($input['csrf_token']) || !Session::verifyCSRFToken($input['csrf_token'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid CSRF token']);
        exit;
    }

    // Verify captcha (only if not already verified this session)
    Session::start();
    if (!isset($_SESSION['captcha_verified']) || $_SESSION['captcha_verified'] !== true) {
        if (!isset($_SESSION['captcha_answer']) || !Utils::verifyCaptcha($captchaAnswer, $_SESSION['captcha_answer'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid captcha answer']);
            exit;
        }
        // Mark captcha as verified for this session
        $_SESSION['captcha_verified'] = true;
    }

    // Validate title and content
    $titleErrors = Utils::validateTitle($title);
    $contentErrors = Utils::validateContent($content);
    $errors = array_merge($titleErrors, $contentErrors);

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['error' => 'Validation failed', 'details' => $errors]);
        exit;
    }

    // Get user data (creates session if needed)
    $userData = Session::getUserData();

    // Create the thread
    $threadId = Thread::create($title, $content, $userData['username'], $userData['color']);

    // Record this attempt for rate limiting
    RateLimiter::recordAttempt('create_thread');

    // Clear the captcha answer but keep verified flag
    unset($_SESSION['captcha_answer']);

    // Return success response
    $response = [
        'success' => true,
        'thread_id' => $threadId,
        'message' => 'Thread created successfully'
    ];

    echo json_encode($response);

} catch (Exception $e) {
    // Handle any errors
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);

    // Log the actual error for debugging
    error_log('create_thread.php error: ' . $e->getMessage());
}
?>
