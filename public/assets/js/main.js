// Blaccat Main JavaScript
// Handles SPA functionality, AJAX requests, and user interactions

// Global state
let currentThreadId = null;
let threads = [];
let selectedCarouselIndex = 0;

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    loadCarousel();
    setupEventListeners();
    setupKeyboardNavigation();
});

// ==================== CAROUSEL FUNCTIONALITY ====================

/**
 * Load threads into carousel
 */
async function loadCarousel() {
    const carousel = document.getElementById('thread-carousel');

    try {
        const response = await fetch('/blaccat/public/api/get_threads.php');
        const data = await response.json();

        if (data.threads && data.threads.length > 0) {
            threads = data.threads;
            renderCarousel(threads);

            // Load first thread by default
            loadThread(threads[0].id);
        } else {
            carousel.innerHTML = '<li class="empty">No active threads yet. Be the first to create one!</li>';
        }
    } catch (error) {
        console.error('Error loading carousel:', error);
        carousel.innerHTML = '<li class="error">Error loading threads</li>';
    }
}

/**
 * Render carousel items
 */
function renderCarousel(threadsList) {
    const carousel = document.getElementById('thread-carousel');
    carousel.innerHTML = '';

    threadsList.forEach((thread, index) => {
        const li = document.createElement('li');
        const a = document.createElement('a');

        a.href = '#';
        a.style.borderColor = thread.user_color;
        a.dataset.threadId = thread.id;
        a.dataset.index = index;
        a.innerHTML = `
        <h3>${escapeHtml(thread.title)}</h3>
        <p>${escapeHtml(thread.content)}</p>
        <div class="thread-meta">
        <span>${thread.comment_count} comments</span>
        <span>${thread.time_ago}</span>
        </div>
        `;

        // Click handler
        a.addEventListener('click', function(e) {
            e.preventDefault();
            loadThread(thread.id);
            selectedCarouselIndex = index;
            setActiveCarouselItem(a);
        });

        li.appendChild(a);
        carousel.appendChild(li);
    });

    // Set first item as active
    if (threadsList.length > 0) {
        const firstItem = carousel.querySelector('a');
        setActiveCarouselItem(firstItem);
    }
}

/**
 * Set active carousel item styling
 */
function setActiveCarouselItem(activeElement) {
    document.querySelectorAll('.carousel a').forEach(a => {
        a.classList.remove('active');
    });
    activeElement.classList.add('active');
}

// ==================== THREAD DISPLAY ====================

/**
 * Load and display a specific thread
 */
async function loadThread(threadId) {
    const mainContent = document.getElementById('main-content');
    mainContent.innerHTML = '<div class="loading-message"><p>Loading thread...</p></div>';

    currentThreadId = threadId;

    try {
        const response = await fetch(`/blaccat/public/api/get_thread.php?id=${threadId}`);
        const data = await response.json();

        if (response.ok && data.thread) {
            renderThread(data.thread, data.comments);
        } else {
            mainContent.innerHTML = `<div class="error-message"><p>${data.error || 'Thread not found'}</p></div>`;
        }
    } catch (error) {
        console.error('Error loading thread:', error);
        mainContent.innerHTML = '<div class="error-message"><p>Error loading thread</p></div>';
    }
}

/**
 * Render thread and comments
 */
function renderThread(thread, comments) {
    const mainContent = document.getElementById('main-content');

    let html = `
    <div class="card main-thread">
    <div class="card-content">
    <div class="info" style="color: ${thread.user_color}">
    <span class="thread-number">${String(thread.id).padStart(3, '0')}</span>
    |
    <span class="username">${escapeHtml(thread.username)}</span>
    </div>
    <h2>${escapeHtml(thread.title)}</h2>
    <p>${escapeHtml(thread.content)}</p>
    <div class="post-date">
    Posted at <time>${formatDate(thread.created_at)}</time>
    </div>
    </div>
    </div>
    `;

    // Render comments
    comments.forEach((comment, index) => {
        html += `
        <div class="card response">
        <div class="card-content" style="border-color: ${comment.user_color}">
        <div class="info" style="color: ${comment.user_color}">
        <span class="comment-number">${String(index + 1).padStart(3, '0')}</span>
        |
        <span class="username">${escapeHtml(comment.username)}</span>
        </div>
        <p>${escapeHtml(comment.content)}</p>
        <div class="post-date">
        Posted at <time>${formatDate(comment.created_at)}</time>
        </div>
        </div>
        </div>
        `;
    });

    // Add reply button
    html += `
    <div class="reply-section">
    <button id="show-comment-form" class="btn-primary">Reply to Thread</button>
    </div>
    `;

    mainContent.innerHTML = html;

    // Setup reply button
    document.getElementById('show-comment-form').addEventListener('click', showCommentForm);
}

// ==================== FORM HANDLING ====================

/**
 * Setup all event listeners
 */
function setupEventListeners() {
    // New thread button
    document.getElementById('new-thread-btn').addEventListener('click', showNewThreadForm);

    // Close modals
    document.querySelectorAll('.close-modal, .cancel-form').forEach(el => {
        el.addEventListener('click', hideNewThreadForm);
    });

    // Thread form submission
    document.getElementById('thread-form').addEventListener('submit', handleThreadSubmit);

    // Comment form submission
    document.getElementById('comment-form').addEventListener('submit', handleCommentSubmit);

    // Cancel comment
    document.querySelector('.cancel-comment').addEventListener('click', hideCommentForm);
}

/**
 * Show new thread form
 */
function showNewThreadForm() {
    document.getElementById('new-thread-form').style.display = 'block';
    document.getElementById('thread-title').focus();
}

/**
 * Hide new thread form
 */
function hideNewThreadForm() {
    document.getElementById('new-thread-form').style.display = 'none';
    document.getElementById('thread-form').reset();
    document.getElementById('thread-form-error').textContent = '';
}

/**
 * Show comment form
 */
function showCommentForm() {
    const commentContainer = document.getElementById('comment-form-container');
    commentContainer.style.display = 'block';
    document.getElementById('comment-thread-id').value = currentThreadId;
    document.getElementById('comment-content').focus();
}

/**
 * Hide comment form
 */
function hideCommentForm() {
    document.getElementById('comment-form-container').style.display = 'none';
    document.getElementById('comment-form').reset();
    document.getElementById('comment-form-error').textContent = '';
}

/**
 * Handle thread form submission
 */
async function handleThreadSubmit(e) {
    e.preventDefault();

    const formData = new FormData(e.target);
    const data = {
        title: formData.get('title'),
        content: formData.get('content'),
        captcha_answer: parseInt(formData.get('captcha_answer')),
        csrf_token: formData.get('csrf_token')
    };

    const errorDiv = document.getElementById('thread-form-error');
    errorDiv.textContent = '';

    try {
        const response = await fetch('/blaccat/public/api/create_thread.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok && result.success) {
            hideNewThreadForm();
            loadCarousel(); // Refresh carousel
            loadThread(result.thread_id); // Load new thread

            // Reload page to get new captcha and update identity display
            setTimeout(() => location.reload(), 1000);
        } else {
        	const errorMsg = result.message || result.error || 'Failed to create thread';
errorDiv.textContent = errorMsg;
		}
    } catch (error) {
        console.error('Error creating thread:', error);
        errorDiv.textContent = 'Error creating thread. Please try again.';
    }
}

/**
 * Handle comment form submission
 */
async function handleCommentSubmit(e) {
    e.preventDefault();

    const formData = new FormData(e.target);
    const data = {
        thread_id: parseInt(formData.get('thread_id')),
        content: formData.get('content'),
        captcha_answer: parseInt(formData.get('captcha_answer')),
        csrf_token: formData.get('csrf_token')
    };

    const errorDiv = document.getElementById('comment-form-error');
    errorDiv.textContent = '';

    try {
        const response = await fetch('/blaccat/public/api/create_comment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (response.ok && result.success) {
            hideCommentForm();
            loadThread(currentThreadId); // Reload thread with new comment

            // Reload page to get new captcha
            setTimeout(() => location.reload(), 1000);
        } else {
            const errorMsg = result.message || result.error || 'Failed to post comment';
errorDiv.textContent = errorMsg;		
        }
    } catch (error) {
        console.error('Error posting comment:', error);
        errorDiv.textContent = 'Error posting comment. Please try again.';
    }
}

// ==================== KEYBOARD NAVIGATION ====================

/**
 * Setup keyboard navigation
 */
function setupKeyboardNavigation() {
    document.addEventListener('keydown', handleKeyPress);
}

/**
 * Handle keyboard shortcuts
 */
function handleKeyPress(e) {
    // Don't intercept if user is typing in a form
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
        return;
    }

    // Don't intercept if modal is open
    const modal = document.getElementById('new-thread-form');
    if (modal && modal.style.display !== 'none') {
        if (e.key === 'Escape') {
            hideNewThreadForm();
        }
        return;
    }

    switch(e.key) {
        case 'ArrowLeft':
            e.preventDefault();
            navigateCarousel(-1);
            break;
        case 'ArrowRight':
            e.preventDefault();
            navigateCarousel(1);
            break;
        case 'n':
        case 'N':
            e.preventDefault();
            showNewThreadForm();
            break;
        case 'r':
        case 'R':
            e.preventDefault();
            if (currentThreadId && document.getElementById('comment-form-container').style.display === 'none') {
                showCommentForm();
            }
            break;
        case 'Escape':
            e.preventDefault();
            if (document.getElementById('new-thread-form').style.display !== 'none') {
                hideNewThreadForm();
            } else if (document.getElementById('comment-form-container').style.display !== 'none') {
                hideCommentForm();
            }
            break;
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

/**
 * Navigate carousel with arrow keys
 */
function navigateCarousel(direction) {
    if (threads.length === 0) return;

    selectedCarouselIndex += direction;

    // Wrap around
    if (selectedCarouselIndex < 0) {
        selectedCarouselIndex = threads.length - 1;
    } else if (selectedCarouselIndex >= threads.length) {
        selectedCarouselIndex = 0;
    }

    const thread = threads[selectedCarouselIndex];
    loadThread(thread.id);

    // Update visual selection
    const carouselItems = document.querySelectorAll('.carousel a');
    const selectedItem = carouselItems[selectedCarouselIndex];
    setActiveCarouselItem(selectedItem);

    // Scroll carousel to show selected item
    if (selectedItem) {
        selectedItem.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
    }
}

// ==================== UTILITY FUNCTIONS ====================

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Format date for display in user's local timezone
 */
function formatDate(datetime) {
    const date = new Date(datetime + ' UTC'); // Treat DB time as UTC
    return date.toLocaleString(undefined, {
        month: '2-digit',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    });
}


