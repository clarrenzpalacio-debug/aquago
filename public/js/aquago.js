/**
 * AquaGo - UI Helper Scripts
 */

document.addEventListener('DOMContentLoaded', function () {
    // Mobile Sidebar toggle handler
    window.toggleSidebar = function () {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            sidebar.classList.toggle('show');
        }
    };

    // Close mobile sidebar when clicking outside on small screens
    document.addEventListener('click', function (event) {
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = event.target.closest('[onclick="toggleSidebar()"]');
        if (sidebar && sidebar.classList.contains('show') && !sidebar.contains(event.target) && !toggleBtn) {
            sidebar.classList.remove('show');
        }
    });

    // Password visibility toggle for auth screens
    window.togglePasswordVisibility = function (inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = input.parentElement.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    };
});
