/**
 * Dark Mode Toggle Script - Admin Panel
 * Quản lý chuyển đổi giữa Light Mode và Dark Mode cho trang Admin
 * Lưu trữ preference trong localStorage
 */

// Đợi DOM load xong hoàn toàn
if (document.readyState === 'loading') {
    console.log('⏳ [ADMIN DARK MODE] DOM is still loading, waiting...');
    document.addEventListener('DOMContentLoaded', initAdminDarkMode);
} else {
    console.log('✅ [ADMIN DARK MODE] DOM already loaded, initializing now');
    initAdminDarkMode();
}

function initAdminDarkMode() {
    console.log('🌓 [ADMIN DARK MODE] Script initialization started');
    console.log('🌓 [ADMIN DARK MODE] Current URL:', window.location.href);
    console.log('🌓 [ADMIN DARK MODE] Document ready state:', document.readyState);

    const THEME_KEY = 'clover-admin-theme';
    const DARK_MODE_CLASS = 'dark-mode';
    const LIGHT_ICON = 'bi-sun-fill';
    const DARK_ICON = 'bi-moon-fill';

    // Lấy các phần tử DOM
    const body = document.body;
    console.log('✅ [ADMIN DARK MODE] Body element:', body);

    const toggleButton = document.getElementById('admin-theme-toggle');
    console.log('🔍 [ADMIN DARK MODE] Looking for toggle button with ID: admin-theme-toggle');
    console.log('🔘 [ADMIN DARK MODE] Toggle button found:', toggleButton);

    if (!toggleButton) {
        console.error('❌ [ADMIN DARK MODE] Theme toggle button NOT FOUND!');
        console.log('💡 [ADMIN DARK MODE] All elements with IDs:', 
            Array.from(document.querySelectorAll('[id]')).map(el => `#${el.id}`).join(', ')
        );
        console.log('💡 [ADMIN DARK MODE] All buttons:', 
            Array.from(document.querySelectorAll('button')).map((btn, i) => `Button ${i}: class="${btn.className || 'none'}" id="${btn.id || 'none'}"`)
        );
        return;
    }

    console.log('✅ [ADMIN DARK MODE] Toggle button found successfully!');

    const icon = toggleButton.querySelector('i');
    console.log('🎨 [ADMIN DARK MODE] Icon element:', icon);

    /**
     * Áp dụng theme
     */
    function applyTheme(theme) {
        console.log('🎨 [ADMIN DARK MODE] Applying theme:', theme);
        
        if (theme === 'dark') {
            body.classList.add(DARK_MODE_CLASS);
            console.log('✅ [ADMIN DARK MODE] Added dark-mode class to body');
            
            if (icon) {
                icon.classList.remove(DARK_ICON);
                icon.classList.add(LIGHT_ICON);
                console.log('🌞 [ADMIN DARK MODE] Changed icon to sun');
            }
            toggleButton.setAttribute('title', 'Chuyển sang chế độ sáng');
        } else {
            body.classList.remove(DARK_MODE_CLASS);
            console.log('✅ [ADMIN DARK MODE] Removed dark-mode class from body');
            
            if (icon) {
                icon.classList.remove(LIGHT_ICON);
                icon.classList.add(DARK_ICON);
                console.log('🌙 [ADMIN DARK MODE] Changed icon to moon');
            }
            toggleButton.setAttribute('title', 'Chuyển sang chế độ tối');
        }
        
        console.log('📋 [ADMIN DARK MODE] Body classes:', body.className);
    }

    /**
     * Lấy theme hiện tại
     */
    function getCurrentTheme() {
        const theme = body.classList.contains(DARK_MODE_CLASS) ? 'dark' : 'light';
        console.log('📊 [ADMIN DARK MODE] Current theme:', theme);
        return theme;
    }

    /**
     * Toggle theme
     */
    function toggleTheme() {
        console.log('🔄 [ADMIN DARK MODE] Toggle theme function called');
        
        const currentTheme = getCurrentTheme();
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        console.log(`🔄 [ADMIN DARK MODE] Switching from ${currentTheme} to ${newTheme}`);
        
        applyTheme(newTheme);
        localStorage.setItem(THEME_KEY, newTheme);
        
        console.log('💾 [ADMIN DARK MODE] Theme saved to localStorage:', newTheme);

        // Thêm animation khi chuyển đổi
        body.style.transition = 'background 0.3s ease, color 0.3s ease';
    }

    /**
     * Khởi tạo theme khi load trang
     */
    function initTheme() {
        console.log('🚀 [ADMIN DARK MODE] Initializing theme...');
        
        // Kiểm tra localStorage
        const savedTheme = localStorage.getItem(THEME_KEY);
        console.log('💾 [ADMIN DARK MODE] Saved theme from localStorage:', savedTheme);
        
        if (savedTheme) {
            console.log('✅ [ADMIN DARK MODE] Applying saved theme:', savedTheme);
            applyTheme(savedTheme);
        } else {
            console.log('ℹ️ [ADMIN DARK MODE] No saved theme found, checking system preference');
            
            // Kiểm tra system preference (nếu có)
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                console.log('🌙 [ADMIN DARK MODE] System prefers dark mode');
                applyTheme('dark');
                localStorage.setItem(THEME_KEY, 'dark');
            } else {
                console.log('☀️ [ADMIN DARK MODE] System prefers light mode or no preference');
                applyTheme('light');
            }
        }
        
        console.log('✅ [ADMIN DARK MODE] Theme initialization complete');
    }

    /**
     * Event listeners
     */
    console.log('🎯 [ADMIN DARK MODE] Attaching click event listener to toggle button');
    
    toggleButton.addEventListener('click', function(event) {
        console.log('🖱️ [ADMIN DARK MODE] Toggle button clicked!');
        console.log('🖱️ [ADMIN DARK MODE] Event:', event);
        console.log('🖱️ [ADMIN DARK MODE] Target:', event.target);
        toggleTheme();
    });

    // Listen for system theme changes
    if (window.matchMedia) {
        console.log('👂 [ADMIN DARK MODE] Listening for system theme changes');
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            console.log('🔔 [ADMIN DARK MODE] System theme changed:', e.matches ? 'dark' : 'light');
            
            // Chỉ áp dụng nếu user chưa có preference riêng
            if (!localStorage.getItem(THEME_KEY)) {
                console.log('✅ [ADMIN DARK MODE] Applying system theme change');
                applyTheme(e.matches ? 'dark' : 'light');
            } else {
                console.log('ℹ️ [ADMIN DARK MODE] User has saved preference, ignoring system change');
            }
        });
    }

    // Khởi tạo
    console.log('🎬 [ADMIN DARK MODE] Starting theme initialization...');
    initTheme();

    // Log final state
    console.log('✅ [ADMIN DARK MODE] Script fully loaded and initialized');
    console.log('📊 [ADMIN DARK MODE] Final theme:', getCurrentTheme());
    console.log('📊 [ADMIN DARK MODE] LocalStorage value:', localStorage.getItem(THEME_KEY));
    console.log('📊 [ADMIN DARK MODE] Body classes:', body.className);
    console.log('📊 [ADMIN DARK MODE] Toggle button:', toggleButton);
    console.log('📊 [ADMIN DARK MODE] Icon:', icon);
}
