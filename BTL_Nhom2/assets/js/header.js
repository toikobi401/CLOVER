document.addEventListener('DOMContentLoaded', function() {
    console.log('header.js loaded');

    // Hamburger menu toggle
    const hamburger = document.querySelector('.hamburger');
    const headerNav = document.querySelector('.header-nav');
    if (hamburger && headerNav) {
        hamburger.addEventListener('click', function() {
            headerNav.classList.toggle('active');
        });
    } else {
        console.error('Hamburger hoặc header-nav không tìm thấy:', { hamburger, headerNav });
    }

    // Account dropdown toggle (trong trường hợp header.php có dropdown)
    const accountBtn = document.querySelector('.account-btn');
    const dropdown = document.querySelector('.dropdown-content');
    if (accountBtn && dropdown) {
        accountBtn.addEventListener('click', function(event) {
            event.stopPropagation();
            dropdown.classList.toggle('show');
        });
    } else {
        console.error('Account button hoặc dropdown không tìm thấy:', { accountBtn, dropdown });
    }

    // Close dropdown when clicking outside
    window.addEventListener('click', function(event) {
        if (!event.target.closest('.account-btn') && !event.target.closest('.dropdown-content')) {
            const dropdowns = document.querySelectorAll('.dropdown-content');
            dropdowns.forEach(openDropdown => {
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            });
        }
    });
});