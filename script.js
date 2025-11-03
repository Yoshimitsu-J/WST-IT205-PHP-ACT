document.addEventListener('DOMContentLoaded', function() {
    // Highlight active tab by URL
    const pages = document.querySelectorAll('.pages a');
    pages.forEach(a => a.classList.remove('active-tab'));
    const path = window.location.pathname.toLowerCase();
    // Determine active tab: records or form (index)
    if (path.includes('records')) {
        const el = document.querySelector('.pages a[href="records.html"]');
        if (el) el.classList.add('active-tab');
    } else {
        const el = document.querySelector('.pages a[href="index.php"]');
        if (el) el.classList.add('active-tab');
    }

    // No special result handling needed - moved to index.php
});