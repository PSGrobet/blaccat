<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Session.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Utils.php';

// Start session and generate CSRF token
Session::start();
$csrfToken = Session::setCSRFToken();

// Generate captcha for forms
$captcha = Utils::generateCaptcha();
$_SESSION['captcha_answer'] = $captcha['answer'];

// Check if user has identity (only if they've posted before)
$hasIdentity = isset($_SESSION['user']);
$username = $hasIdentity ? $_SESSION['user']['username'] : null;
$userColor = $hasIdentity ? $_SESSION['user']['color'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlacCat - Archived</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="icon" href="/assets/img/icon.png">
</head>
<body>
    <header>
        <div style="display: flex; gap: 20px;">
            <img src="assets/img/icon.png" style="height: 32px; height: 32px;">
            <h1>[blacCat]</h1>
        </div>
        <nav>
            <div style="display: flex; gap: 20px;">
                <a href="index.php">Active</a>
                <a href="archived.php">Archived</a>
                <a href="about.php">About</a>
            </div>
        </nav>
        <div class="user-info">
            <?php if ($hasIdentity): ?>
                You are: <span style="color: <?php echo htmlspecialchars($userColor); ?>">
                    <?php echo htmlspecialchars($username); ?>
                </span>
            <?php else: ?>
                Browsing anonymously
            <?php endif; ?>
        </div>
    </header>

    <main>
        <div style="text-align: center; padding: 20px 0;">
            <h2>Archived Threads</h2>
            <p style="color: #aaa; font-size: 0.9rem;">Read-only threads that have been inactive for more than 7 days</p>
        </div>

        <div id="archived-list">
            <div class="loading-message">Loading archived threads...</div>
        </div>

        <!-- Thread View (shown when clicking a thread) -->
        <div id="thread-view" style="display: none;">
            <div style="margin-bottom: 20px;">
                <button id="back-to-list" class="btn-secondary">← Back to Archives</button>
            </div>
            <div id="thread-content"></div>
        </div>

        <!-- Pagination -->
        <div id="pagination" style="text-align: center; margin: 30px 0; display: none;">
            <button id="prev-page" class="btn-secondary">← Previous</button>
            <span id="page-info" style="margin: 0 20px; color: #aaa;"></span>
            <button id="next-page" class="btn-secondary">Next →</button>
        </div>
    </main>

    <script src="/assets/js/archived.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setupKeyboardNavigation();
        });
        function setupKeyboardNavigation() {
            document.addEventListener('keydown', handleKeyPress);
        }
        function handleKeyPress(e) {
            switch(e.key) {
                case 'a':
                case 'A':
                    e.preventDefault();
                    location.href = 'archived.php';
                    break;
                case 'i':
                case 'I':
                    e.preventDefault();
                    location.href = 'index.php';
                    break;
            }
        }
    </script>
</body>
</html>
