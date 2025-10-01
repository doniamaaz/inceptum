// Theme toggle functionality
document.addEventListener('DOMContentLoaded', () => {
    // Create theme toggle button
    const themeToggle = document.createElement('button');
    themeToggle.className = 'theme-toggle';
    themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    themeToggle.setAttribute('title', 'Toggle dark/light mode');
    document.body.appendChild(themeToggle);

    // Check for saved theme preference, default to dark theme
    const savedTheme = localStorage.getItem('theme') || 'dark-theme';
    document.documentElement.classList.add(savedTheme);
    updateThemeIcon(savedTheme === 'dark-theme');

    // Toggle theme on button click
    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.classList.contains('dark-theme');
        document.documentElement.classList.remove(isDark ? 'dark-theme' : 'light-theme');
        document.documentElement.classList.add(isDark ? 'light-theme' : 'dark-theme');
        localStorage.setItem('theme', isDark ? 'light-theme' : 'dark-theme');
        updateThemeIcon(!isDark);
    });

    // Update button icon based on theme
    function updateThemeIcon(isDark) {
        themeToggle.innerHTML = `<i class="fas fa-${isDark ? 'moon' : 'sun'}"></i>`;
        themeToggle.setAttribute('title', `Switch to ${isDark ? 'light' : 'dark'} mode`);
    }
});
