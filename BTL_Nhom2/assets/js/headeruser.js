document.addEventListener('DOMContentLoaded', function() {
    console.log('headeruser.js loaded');

    // Hamburger menu toggle
    const hamburger = document.querySelector('.hamburger');
    const headerNav = document.querySelector('.header-nav');
    if (hamburger && headerNav) {
        hamburger.addEventListener('click', function() {
            headerNav.classList.toggle('active');
        });
    } else {
        console.warn('Hamburger hoặc header-nav không tìm thấy trên trang này.');
    }

    // Account dropdown toggle
    const accountBtn = document.querySelector('.account-btn');
    const dropdown = document.querySelector('.dropdown-content');
    if (accountBtn && dropdown) {
        accountBtn.addEventListener('click', function(event) {
            event.stopPropagation();
            dropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function(event) {
            if (!event.target.closest('.account-btn') && !event.target.closest('.dropdown-content')) {
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        });
    } else {
        console.warn('Account button hoặc dropdown không tìm thấy trên trang này.');
    }
});