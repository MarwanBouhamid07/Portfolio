/**
 * audio.js - Central Audio Controller for Portfolio
 * Handles loading and playing UI sound effects.
 */

const AudioController = {
    sounds: {
        intro: new Audio('assets/audio/intro.mp3'),
        click: new Audio('assets/audio/click.mp3'),
        hover: new Audio('assets/audio/hover.mp3'),
        success: new Audio('assets/audio/success.mp3'),
        whoosh: new Audio('assets/audio/whoosh.mp3'),
        sun: new Audio('assets/audio/sun.mp3'),
        moon: new Audio('assets/audio/moon.mp3')
    },

    init() {
        // Set volume for all sounds (0.3 - 0.4 as requested)
        Object.values(this.sounds).forEach(sound => {
            sound.volume = 0.35;
        });

        // Preload sounds
        Object.values(this.sounds).forEach(sound => {
            sound.load();
        });

        console.log('Audio Controller Initialized');
    },

    play(soundName) {
        const sound = this.sounds[soundName];
        if (sound) {
            // Reset to start in case it's still playing
            sound.currentTime = 0;
            sound.play().catch(err => {
                console.warn(`Audio playback failed for ${soundName}:`, err);
            });
        }
    }
};

// Initialize the controller
AudioController.init();

// Global access for other scripts
window.AudioController = AudioController;

// Signal for the page loader to wait
let resolveVibe;
window.VibeSelection = new Promise((resolve) => {
    resolveVibe = resolve;
});

/**
 * Global Event Listeners for Audio
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Selection / Audio Unlock
    const themeUnlock = document.getElementById('theme-unlock');
    const themeButtons = document.querySelectorAll('.theme-choice');

    themeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const theme = btn.dataset.theme;
            console.log(`[Audio] Theme selected: ${theme}. Unlocking audio...`);

            // Resolve the vibe selection signal for main.js
            if (typeof resolveVibe === 'function') resolveVibe();

            // 1. Play Intro Sound (Power-up)
            AudioController.play('intro');

            // 2. Apply Theme Colors
            const root = document.documentElement;
            if (theme === 'indigo') {
                root.style.setProperty('--clr-accent', '#6c63ff');
                root.style.setProperty('--clr-accent-2', '#00e5ff');
            } else if (theme === 'cyan') {
                root.style.setProperty('--clr-accent', '#00e5ff');
                root.style.setProperty('--clr-accent-2', '#6c63ff');
            } else if (theme === 'minimal') {
                root.style.setProperty('--clr-accent', '#ffffff');
                root.style.setProperty('--clr-accent-2', '#a1a1aa');
            }

            // 3. Fade out the overlay
            if (themeUnlock) {
                themeUnlock.style.transition = 'opacity 1s ease-in-out';
                themeUnlock.style.opacity = '0';
                setTimeout(() => {
                    themeUnlock.style.display = 'none';
                }, 1000);
            }
        });
    });

    // 2. Global Hover Sounds
    // Attach to links, buttons, and specific UI elements
    const hoverTargets = 'a, button, .project-card, .filter-btn, .theme-choice';
    document.addEventListener('mouseover', (e) => {
        if (e.target.closest(hoverTargets)) {
            AudioController.play('hover');
        }
    });

    // 3. Global Click Sounds
    document.addEventListener('click', (e) => {
        if (e.target.closest(hoverTargets)) {
            AudioController.play('click');
        }
    });

    // 4. Contact Form Success Trigger
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        // We'll hook into the fetch response in main.js or generic success check
        // For now, let's observe the form-status for a 'success' class
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.target.classList.contains('success')) {
                    AudioController.play('success');
                }
            });
        });
        const status = document.getElementById('form-status');
        if (status) {
            observer.observe(status, { attributes: true, attributeFilter: ['class'] });
        }
    }

    // 5. Scroll Whoosh Logic
    // Play sound when scrolling significantly between sections
    let lastSection = "";
    const sections = document.querySelectorAll('section');
    window.addEventListener('scroll', () => {
        let currentSection = "";
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (pageYOffset >= sectionTop - 60) {
                currentSection = section.getAttribute('id');
            }
        });

        if (currentSection !== lastSection && lastSection !== "") {
            AudioController.play('whoosh');
        }
        lastSection = currentSection;
    }, { passive: true });
});
