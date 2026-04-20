/**
 * smooth-scroll.js
 * Lenis smooth scroll — correctly integrated with GSAP ScrollTrigger.
 * Critical: both the ticker AND the scroll event must be wired up.
 */

(function () {
  'use strict';

  let lenis;

  function initSmoothScroll() {
    // User requested window.onload initialization for absolute safety
    window.onload = () => {
      console.log('[SmoothScroll] window.onload triggered. Initializing Lenis...');
      if (typeof Lenis !== 'undefined') {
        lenis = new Lenis({
          duration: 1.2,
          easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
          smoothWheel: true,
          wheelMultiplier: 0.85,
        });

        // ── Sync: tell ScrollTrigger to update on every Lenis scroll event
        lenis.on('scroll', ScrollTrigger.update);

        // ── Drive Lenis via GSAP's ticker
        gsap.ticker.add((time) => {
          lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);

        // Refresh ScrollTrigger after Lenis starts
        setTimeout(() => {
          ScrollTrigger.refresh();
          console.log('[SmoothScroll] Lenis initialized & ScrollTrigger refreshed.');
        }, 200);

        // ── Anchor link smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
          anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            lenis.scrollTo(target, { offset: -80, duration: 1.4 });
          });
        });
      } else {
        console.error('[SmoothScroll] Lenis library is STILL missing at window.onload!');
      }
    };
  }

  window.initSmoothScroll = initSmoothScroll;
  window.getLenis = () => lenis;
})();
