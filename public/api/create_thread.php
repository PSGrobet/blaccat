<?php

// error_log('POST data: ' . file_get_contents('php://input'));
// error_log('Session CSRF: ' . ($_SESSION['csrf_token'] ?? 'NOT SET'));

// Include our classes
require_once '../../src/Database.php';
require_once '../../src/Thread.php';
require_once '../../src/Session.php';
require_once '../../src/Utils.php';

// Set JSON response header
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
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

    // Verify captcha
    Session::start();
    if (!isset($_SESSION['captcha_answer']) || !Utils::verifyCaptcha($captchaAnswer, $_SESSION['captcha_answer'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid captcha answer']);
        exit;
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

    // Clear the captcha from session (one-time use)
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
