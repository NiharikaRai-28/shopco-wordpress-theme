/**
 * SHOP.CO Mobile Homepage Theme - Vanilla JavaScript
 * Lightweight, zero-dependency script for interactive elements
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Mobile Menu Toggle
    const menuToggleBtn = document.getElementById('mobile-menu-toggle-btn');
    const menuCloseBtn = document.getElementById('mobile-menu-close-btn');
    const mobileNavModal = document.getElementById('mobile-nav-modal');

    if (menuToggleBtn && mobileNavModal) {
        menuToggleBtn.addEventListener('click', function() {
            mobileNavModal.classList.add('is-active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (menuCloseBtn && mobileNavModal) {
        menuCloseBtn.addEventListener('click', function() {
            mobileNavModal.classList.remove('is-active');
            document.body.style.overflow = '';
        });

        mobileNavModal.addEventListener('click', function(e) {
            if (e.target === mobileNavModal) {
                mobileNavModal.classList.remove('is-active');
                document.body.style.overflow = '';
            }
        });
    }

    // 2. Announcement Bar Dismiss
    const announcementCloseBtn = document.getElementById('announcement-close-btn');
    const announcementBar = document.getElementById('announcement-bar');

    if (announcementCloseBtn && announcementBar) {
        announcementCloseBtn.addEventListener('click', function() {
            announcementBar.style.display = 'none';
        });
    }
});
