<?php
require_once '../src/Database.php';
require_once '../src/Session.php';

Session::start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlacCat - Archived</title>
    <link rel="stylesheet" href="/blaccat/public/assets/css/styles.css">
</head>
<body>
    <header>
        <h1>[BlacCat]</h1>
        <nav>
            <div style="display: flex; gap: 20px;">
                <a href="index.php">Active</a>
                <a href="archived.php">Archived</a>
                <a href="about.php">About</a>
            </div>
        </nav>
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

    <script src="/blaccat/public/assets/js/archived.js"></script>
</body>
</html>
