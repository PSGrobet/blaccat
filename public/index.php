<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Database.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Session.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/../src/Utils.php';

// Start session and generate CSRF token
Session::start();
$csrfToken = Session::setCSRFToken();

// Generate captcha for forms (only if not already verified)
if (!isset($_SESSION['captcha_verified']) || $_SESSION['captcha_verified'] !== true) {
    $captcha = Utils::generateCaptcha();
    $_SESSION['captcha_answer'] = $captcha['answer'];
} else {
    // Captcha already verified, use dummy values
    $captcha = ['question' => 'Already verified', 'answer' => 0];
}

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
    <title>BlacCat</title>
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
                <button id="new-thread-btn" class="nav-button">New Thread</button>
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

    <!-- Thread Carousel -->
    <div class="carousel-container">
        <ul class="carousel" id="thread-carousel">
            <li class="loading">Loading threads...</li>
        </ul>
    </div>

    <!-- Main Content Area -->
    <main id="main-content">
        <div class="loading-message">
            <p>Select a thread from the carousel above or create a new one.</p>
        </div>
    </main>

    <!-- New Thread Form (Hidden by default) -->
    <div id="new-thread-form" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Create New Thread</h2>
            <form id="thread-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

                <div class="form-group">
                    <label for="thread-title">Title:</label>
                    <input type="text" id="thread-title" name="title" maxlength="200" required>
                </div>

                <div class="form-group">
                    <label for="thread-content">Content:</label>
                    <textarea id="thread-content" name="content" rows="8" maxlength="5000" required></textarea>
                </div>

                <div class="form-group" <?php if (isset($_SESSION['captcha_verified'])) {echo "style='display:none;'";} ?>>
                    <label for="thread-captcha">Captcha: <?php echo $captcha['question']; ?></label>
                    <input type="number" id="thread-captcha" name="captcha_answer" <?php echo isset($_SESSION['captcha_verified']) ? "value = 0" : "required"; ?> >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Create Thread</button>
                    <button type="button" class="btn-secondary cancel-form">Cancel</button>
                </div>
                <div id="thread-form-error" class="error-message"></div>
            </form>
        </div>
    </div>

    <!-- Comment Form (Hidden by default) -->
    <div id="comment-form-container" style="display: none;">
        <div class="card card-comment">
            <div class="card-content">
                <h3>Add Comment</h3>
                <form id="comment-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    <input type="hidden" id="comment-thread-id" name="thread_id" value="">

                    <div class="form-group">
                        <label for="comment-content">Your comment:</label>
                        <textarea id="comment-content" name="content" rows="4" maxlength="5000" required></textarea>
                    </div>

                    <div class="form-group" <?php if (isset($_SESSION['captcha_verified'])) {echo "style='display:none;'";} ?> >
                        <label for="comment-captcha">Captcha: <?php echo $captcha['question']; ?></label>
                        <input type="number" id="comment-captcha" name="captcha_answer" <?php echo isset($_SESSION['captcha_verified']) ? "value = 0" : "required"; ?> >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Post Comment</button>
                        <button type="button" class="btn-secondary cancel-comment">Cancel</button>
                    </div>
                    <div id="comment-form-error" class="error-message"></div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Pass PHP data to JavaScript
        window.APP_DATA = {
            csrfToken: '<?php echo $csrfToken; ?>',
            hasIdentity: <?php echo $hasIdentity ? 'true' : 'false'; ?>,
            username: <?php echo $hasIdentity ? "'" . htmlspecialchars($username) . "'" : 'null'; ?>,
            userColor: <?php echo $hasIdentity ? "'" . htmlspecialchars($userColor) . "'" : 'null'; ?>
        };
    </script>
    <script src="/assets/js/main.js?v=1.1"></script>
</body>
</html>
