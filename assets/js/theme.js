/**
 * theme.js
 * Handles Theme Switching (Light/Dark), LocalStorage persistence, 
 * and Sound triggers for the Sun/Moon toggle.
 */

(function () {
    'use strict';

    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;

    if (!themeToggle) return;

    /**
     * Set Theme
     * @param {string} theme - 'light' or 'dark'
     * @param {boolean} playSound - Whether to trigger audio feedback
     */
    const setTheme = (theme, playSound = false) => {
        if (theme === 'light') {
            body.classList.add('light-mode');
            localStorage.setItem('theme', 'light');
            if (playSound && window.AudioController) {
                window.AudioController.play('sun');
            }
        } else {
            body.classList.remove('light-mode');
            localStorage.setItem('theme', 'dark');
            if (playSound && window.AudioController) {
                window.AudioController.play('moon');
            }
        }
        console.log(`[Theme] Switched to ${theme} mode.`);
    };

    // 1. Initial Load: Apply saved preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'light') {
        setTheme('light');
    } else if (savedTheme === 'dark') {
        setTheme('dark');
    } else {
        // Default to dark mode (existing project style)
        setTheme('dark');
    }

    // 2. Click Logic with Animation
    themeToggle.addEventListener('click', () => {
        // Add rotation animation class
        themeToggle.classList.add('rotating');
        
        const isLight = body.classList.contains('light-mode');
        setTheme(isLight ? 'dark' : 'light', true);

        // Remove rotation class after animation finishes (0.6s)
        setTimeout(() => {
            themeToggle.classList.remove('rotating');
        }, 600);
    });

})();
