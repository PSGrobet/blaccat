// Blaccat Archived Threads JavaScript

let currentPage = 1;
let totalPages = 1;

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    loadArchivedThreads(1);
    setupPagination();
});

/**
 * Load archived threads with pagination
 */
async function loadArchivedThreads(page) {
    const listContainer = document.getElementById('archived-list');
    listContainer.innerHTML = '<div class="loading-message">Loading archived threads...</div>';
    
    try {
        const response = await fetch(`/blaccat/public/api/get_archived.php?page=${page}&per_page=20`);
        const data = await response.json();
        
        if (response.ok && data.threads) {
            currentPage = data.pagination.current_page;
            totalPages = data.pagination.total_pages;
            
            if (data.threads.length > 0) {
                renderArchivedList(data.threads);
                updatePagination(data.pagination);
            } else {
                listContainer.innerHTML = '<div class="loading-message"><p>No archived threads yet.</p></div>';
                document.getElementById('pagination').style.display = 'none';
            }
        } else {
            listContainer.innerHTML = '<div class="error-message"><p>Error loading archived threads</p></div>';
        }
    } catch (error) {
        console.error('Error loading archived threads:', error);
        listContainer.innerHTML = '<div class="error-message"><p>Error loading archived threads</p></div>';
    }
}

/**
 * Render list of archived threads
 */
function renderArchivedList(threads) {
    const listContainer = document.getElementById('archived-list');
    let html = '<div class="archived-threads-list">';
    
    threads.forEach(thread => {
        html += `
            <div class="card" style="cursor: pointer;" data-thread-id="${thread.id}">
                <div class="card-content" style="border-color: ${thread.user_color}">
                    <div class="info" style="color: ${thread.user_color}">
                        <span class="thread-number">${String(thread.id).padStart(3, '0')}</span>
                        |
                        <span class="username">${escapeHtml(thread.username)}</span>
                    </div>
                    <h3 style="margin: 10px 0;">${escapeHtml(thread.title)}</h3>
                    <p style="color: #aaa; font-size: 0.9rem;">${escapeHtml(thread.content)}</p>
                    <div class="thread-meta" style="margin-top: 10px; font-size: 0.85rem; color: #777;">
                        <span>${thread.comment_count} comments</span>
                        <span>Last activity: ${thread.time_ago}</span>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    listContainer.innerHTML = html;
    
    // Add click handlers to load thread
    document.querySelectorAll('.archived-threads-list .card').forEach(card => {
        card.addEventListener('click', function() {
            const threadId = this.dataset.threadId;
            loadArchivedThread(threadId);
        });
    });
}

/**
 * Load a specific archived thread
 */
async function loadArchivedThread(threadId) {
    const threadContent = document.getElementById('thread-content');
    threadContent.innerHTML = '<div class="loading-message"><p>Loading thread...</p></div>';
    
    // Show thread view, hide list
    document.getElementById('archived-list').style.display = 'none';
    document.getElementById('pagination').style.display = 'none';
    document.getElementById('thread-view').style.display = 'block';
    
    try {
        const response = await fetch(`/blaccat/public/api/get_thread.php?id=${threadId}`);
        const data = await response.json();
        
        if (response.ok && data.thread) {
            renderArchivedThread(data.thread, data.comments);
        } else {
            threadContent.innerHTML = '<div class="error-message"><p>Thread not found</p></div>';
        }
    } catch (error) {
        console.error('Error loading thread:', error);
        threadContent.innerHTML = '<div class="error-message"><p>Error loading thread</p></div>';
    }
    
    // Setup back button
    document.getElementById('back-to-list').addEventListener('click', function() {
        document.getElementById('thread-view').style.display = 'none';
        document.getElementById('archived-list').style.display = 'block';
        document.getElementById('pagination').style.display = 'block';
    }, { once: true });
}

/**
 * Render archived thread (read-only)
 */
function renderArchivedThread(thread, comments) {
    const threadContent = document.getElementById('thread-content');
    
    let html = `
        <div style="background: #111; padding: 10px; margin-bottom: 20px; border: 1px solid #444;">
            <p style="color: #aaa; font-size: 0.9rem;">⚠ This is an archived thread (read-only)</p>
        </div>
        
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
    
    threadContent.innerHTML = html;
}

/**
 * Update pagination controls
 */
function updatePagination(pagination) {
    const paginationDiv = document.getElementById('pagination');
    const prevBtn = document.getElementById('prev-page');
    const nextBtn = document.getElementById('next-page');
    const pageInfo = document.getElementById('page-info');
    
    paginationDiv.style.display = 'block';
    pageInfo.textContent = `Page ${pagination.current_page} of ${pagination.total_pages}`;
    
    prevBtn.disabled = pagination.current_page <= 1;
    nextBtn.disabled = pagination.current_page >= pagination.total_pages;
    
    prevBtn.style.opacity = prevBtn.disabled ? '0.5' : '1';
    nextBtn.style.opacity = nextBtn.disabled ? '0.5' : '1';
}

/**
 * Setup pagination button handlers
 */
function setupPagination() {
    document.getElementById('prev-page').addEventListener('click', function() {
        if (currentPage > 1) {
            loadArchivedThreads(currentPage - 1);
            window.scrollTo(0, 0);
        }
    });
    
    document.getElementById('next-page').addEventListener('click', function() {
        if (currentPage < totalPages) {
            loadArchivedThreads(currentPage + 1);
            window.scrollTo(0, 0);
        }
    });
}

// Utility functions (same as main.js)
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(datetime) {
    const date = new Date(datetime + ' UTC');
    return date.toLocaleString(undefined, {
        month: '2-digit',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    });
}
