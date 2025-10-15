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
    <title>BlacCat - About</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="icon" href="/assets/img/icon.png">
    <style>
        .about-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
            line-height: 1.8;
            font-size: 1.2rem;
        }
        .about-content h2 {
            margin-top: 40px;
            margin-bottom: 20px;
            font-size: 1.6rem;
            font-weight: normal;
            border-bottom: 1px solid #444;
            padding-bottom: 10px;
        }
        .about-content h3 {
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 1.4rem;
            font-weight: normal;
            color: #aaa;
        }
        .about-content p {
            margin-bottom: 15px;
        }
        .about-content ul {
            margin: 20px 0;
            padding-left: 40px;
        }
        .about-content li {
            margin-bottom: 15px;
        }
        .about-content strong {
            color: #fff;
        }
        .about-content a {
            color: #0f0;
            text-decoration: none;
            border-bottom: 1px solid #0f0;
        }
        .about-content a:hover {
            color: #fff;
            border-color: #fff;
        }
        .logo-container {
            text-align: center;
            margin: 40px 0;
        }
        .logo-container img {
            max-width: 400px;
            width: 100%;
            height: auto;
        }
        .keyboard-shortcuts {
            background: #111;
            border: 1px solid #444;
            padding: 20px;
            margin: 20px 0;
            font-family: 'Courier New', Courier, monospace;
        }
        .keyboard-shortcuts code {
            color: #0f0;
            background: #000;
            padding: 2px 6px;
            border: 1px solid #333;
        }
    </style>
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

    <main class="about-content">
        <div class="logo-container">
            <img src="/blaccat/public/assets/img/logo.png" alt="BlacCat Logo">
        </div>

        <h2>A social platform or forum focused on anonymity, free and open speech and a simplified UI.</h2>

        <h3>What is BlacCat about?</h3>
        <p>
            It's not about reinventing the wheel, but it's my attempt at simplifying a few things that have gotten out of hand regarding social media. Namely:
        </p>

        <ul>
            <li>
                <strong>Surveillance:</strong> Social media as we know it today is basically spyware at this point. It exists first and foremost to get you to generate data for them. Whether that is acceptable or not is for you to decide, but I'm just here to say that it wasn't always like that and it doesn't <strong>have</strong> to be like that either. I'm not interested in your data. Too much data complicates everything. I'm interested in encouraging conversations.
            </li>
            <li>
                <strong>Toxicity/Algorithms:</strong> Not that long ago, social media corporations came to realize that the best way to get users to generate endless amounts of data for them is to get them permanently engaged, to the point that we are seriously talking about social media addiction as a mental health condition now. There are many ways to achieve that, but maybe the most powerful one of all is controversy. So they started changing how their apps work to fit this knowledge, implementing things like infinite scroll, gamification (likes, shares, notifications, etc.), and algorithms that decide for you what you need to see and what you don't, giving you only the illusion that you can shape your "feed" to your liking, but in reality, getting you deeper and deeper into an echo chamber and letting you peek out only to engage in controversy.
            </li>
        </ul>

        <h3>So what is the proposal?</h3>
        <p>
            Anonymity and a de-gamified UI/UX are the biggest parts of this. The way we see it, by eliminating the parts that are vulnerable to being gamified, you eliminate the incentive to gamify the platform. We make it anonymous because the possibility of having an online <em>persona</em> is one of the things that makes it most addictive as well. We cut out likes, upvotes, follows, notifications, etc., because those are the elements of gamification that get you constantly engaged. It's not just limiting functionality to disincentivize or punish the bad actors, but cutting from the root the very elements that make it vulnerable to these bad uses.
        </p>
        <p>
            That is, at least, the idea. It's a bit of an experiment.
        </p>

        <h3>A word about the UI/UX</h3>
        <p>
            The main page is the <a href="index.php">[active]</a> tab. All the active threads are directly accessible in the top carousel in order of latest activity. Threads that have remained inactive for 7 days go straight to the <a href="archived.php">[archived]</a> section and can be accessed there but are read-only.
        </p>
        <p>
            When a user first enters the site, they have no username but are free to read all the content. Only when they attempt to comment on a thread or create a new thread, they answer a simple captcha and are assigned a random username and a color that corresponds to the font color in their username and the border color for their comments. But this username/color lasts only as long as the browser session, so it's not even a persistent "cookie" that stores or fetches any kind of user-data.
        </p>
        <p>
            It's a throwaway, ephemeral identity that just helps us keep track of who we are talking to in a conversation, at least temporarirly, and not permanent enough to form an online <em>persona</em>.
        </p>

        <h3>Keyboard friendly</h3>
            <p>BlacCat is designed to be navigated efficiently with keyboard shortcuts:</p>
            <div class="keyboard-shortcuts">
                <p><code>Left/Right Arrow</code> → Navigate active threads in the main page</p>
                <p><code>N</code> or <code>n</code> → Create a new thread</p>
                <p><code>R</code> or <code>r</code> → Respond to current thread</p>
                <p><code>I</code> or <code>i</code> → Go to or refresh main (index) page.</p>
                <p><code>A</code> or <code>a</code> → Go to or refresh archved page.</p>
                <p><code>Escape</code> → Cancel, close new thread modal or comment form</p>
            </div>

        <h3>FAQs</h3>
        <p>
            A couple of clarifications might be in order:
        </p>
        <p>
            <strong>1. Does this page harvest my data?</strong> No. We collect minimal data necessary for the site to function: your IP address is combined with your session ID, hashed, and stored temporarily in the database only to prevent spam and maintain your username/color during your browser session. This hash cannot be reversed to identify you. We don't use analytics, tracking cookies, or any third-party services. The code is open-source - check the GitHub repo to verify.
        </p>
        <p>
            <strong>2. Did you use AI to create this site?</strong> Yes. This site was vibe-coded over about 1 month of scraping together the little free time I have here and there. Part of the purpose of creating it was precisely to see how far I could get in developing a complex project such as this from start to finish, by complementing my beginner-level programming knowledge with the help of AI. The other part is that I really thought it's an interesting concept worth at least putting out there as an experiment; and thanks to AI, I've been able to get it out of my head and share it with the world. So there.
        </p>
    </main>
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
