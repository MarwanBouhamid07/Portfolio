/**
 * animations.js — Enhanced GSAP animations
 * • Split-text hero & section reveals
 * • Infinite Skills Banner (marquee)
 * • Project card 3D tilt on hover
 * • Full-screen image ghost reveal on project hover
 * • Timeline narrative draw
 */

(function () {
  'use strict';

  gsap.registerPlugin(ScrollTrigger);

  /* ── Utility: split words into spans ───────────────────────── */
  function splitWords(el) {
    const words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words
      .map((w) => `<span class="split-line"><span class="split-word">${w}</span></span>`)
      .join(' ');
    return el.querySelectorAll('.split-word');
  }

  /* ── 1. Hero title word reveal ─────────────────────────────── */
  function animateHero() {
    const titleEl = document.querySelector('.hero-title');
    if (!titleEl) return;
    const words = splitWords(titleEl);
    const eyebrow = document.querySelector('.hero-eyebrow');
    const sub = document.querySelector('.hero-sub');
    const actions = document.querySelector('.hero-actions');
    const stats = document.querySelector('.hero-stats');
    const hint = document.querySelector('.scroll-hint');

    gsap.timeline({ delay: 0.3 })
      .from(eyebrow, { opacity: 0, y: 20, duration: 0.7, ease: 'power3.out' })
      .from(words, {
        y: '110%', opacity: 0,
        duration: 1.05, stagger: 0.055, ease: 'power4.out',
      }, '-=0.2')
      .from(sub,            { opacity: 0, y: 24, duration: 0.7, ease: 'power3.out' }, '-=0.5')
      .from(actions?.children, { opacity: 0, y: 20, duration: 0.6, stagger: 0.12, ease: 'power3.out' }, '-=0.4')
      .from(stats?.children,   { opacity: 0, y: 16, duration: 0.5, stagger: 0.09, ease: 'power2.out' }, '-=0.3')
      .from(hint,           { opacity: 0, y: 10, duration: 0.45 }, '-=0.2');
  }

  /* ── 2. Section title splits on scroll ─────────────────────── */
  function animateSectionTitles() {
    document.querySelectorAll('.section-title[data-split]').forEach((el) => {
      const words = splitWords(el);
      ScrollTrigger.create({
        trigger: el, start: 'top 95%',
        onEnter: () => gsap.from(words, {
          y: '110%', opacity: 0,
          duration: 0.9, stagger: 0.06, ease: 'power4.out',
        }),
        once: true,
      });
    });
  }

  /* ── 3. Generic .reveal elements ───────────────────────────── */
  function animateReveal() {
    document.querySelectorAll('.reveal, .anim-reveal').forEach((el) => {
      ScrollTrigger.create({
        trigger: el, start: 'top 90%',
        onEnter: () => gsap.to(el, { opacity: 1, y: 0, duration: 1, ease: 'power3.out' }),
        once: true,
      });
    });

    // Special premium reveal for the "About Me" photo
    const aboutVisual = document.querySelector('.about-visual');
    if (aboutVisual) {
      ScrollTrigger.create({
        trigger: aboutVisual,
        start: 'top 85%',
        onEnter: () => {
          gsap.fromTo(aboutVisual,
            { opacity: 0, scale: 0.8, y: 50 },
            { opacity: 1, scale: 1, y: 0, duration: 1.4, ease: 'expo.out' }
          );
          // Animate the blob behind it
          gsap.from('.about-blob', {
            scale: 0, opacity: 0, duration: 1.8, delay: 0.4, ease: 'elastic.out(1, 0.6)'
          });
        },
        once: true
      });
    }
  }

  /* ── 4. Infinite Horizontal Skills Banner ───────────────────── */
  function initSkillsBanner() {
    // Now handled natively in CSS (style.css) for better performance and hover-pause capability.
    // HTML is duplicated in index.php for a seamless infinite loop.
  }

  /* ── 5. Staggered project cards ─────────────────────────────── */
  function animateProjectCards() {
    console.log('[Animations] animateProjectCards starting...');
    const cards = document.querySelectorAll('.project-card');
    if (!cards.length) {
      console.warn('[Animations] No .project-card elements found to animate.');
      return;
    }
    console.log(`[Animations] Found ${cards.length} cards. Initiating GSAP...`);

    if (typeof ScrollTrigger === 'undefined') {
      console.error('[Animations] ScrollTrigger is MISSING. Check your script tags.');
      gsap.set(cards, { opacity: 1, visibility: 'visible', x: 0 });
      return;
    }

    // Set initial hidden state (FOUC protection handled in CSS or here)
    gsap.set(cards, { opacity: 0, x: -100, visibility: 'visible' });

    // Individual ScrollTrigger for each card (More robust than batch for dynamic grids)
    cards.forEach((card, i) => {
      gsap.fromTo(card,
        { opacity: 0, x: -100 },
        {
          opacity: 1,
          x: 0,
          duration: 0.8,
          ease: 'power2.out',
          scrollTrigger: {
            trigger: card,
            start: 'top 80%', // User requested 80%
            toggleActions: 'play none none reverse', // Animate back when scrolling up
            markers: false,
            id: `card-${i}`
          }
        }
      );
    });

    console.log('[Animations] ScrollTrigger.batch initialized for project cards.');
  }

  /* ── 6. Card 3D Tilt + Full-Screen image ghost ──────────────── */
  function initCardHoverEffects() {
    const ghostEl = document.getElementById('project-ghost');

    document.querySelectorAll('.project-card').forEach((card) => {
      const img = card.dataset.image;

      // 3D tilt
      card.addEventListener('mousemove', (e) => {
        const r = card.getBoundingClientRect();
        const cx = r.left + r.width / 2;
        const cy = r.top + r.height / 2;
        const rotX = ((e.clientY - cy) / (r.height / 2)) * -8;
        const rotY = ((e.clientX - cx) / (r.width / 2)) * 8;
        gsap.to(card, {
          rotateX: rotX, rotateY: rotY,
          transformPerspective: 800,
          duration: 0.35, ease: 'power2.out',
        });
      });

      card.addEventListener('mouseleave', () => {
        gsap.to(card, { rotateX: 0, rotateY: 0, duration: 0.6, ease: 'elastic.out(1,0.5)' });
        if (ghostEl) gsap.to(ghostEl, { opacity: 0, duration: 0.4 });
      });

      // Full-screen ghost image reveal
      if (ghostEl && img) {
        card.addEventListener('mouseenter', () => {
          ghostEl.style.backgroundImage = `url(${img})`;
          gsap.to(ghostEl, { opacity: 1, scale: 1, duration: 0.5, ease: 'power2.out' });
        });
      }
    });
  }

  /* ── 7. Hero parallax bg ────────────────────────────────────── */
  function animateHeroBg() {
    gsap.to('.hero-bg', {
      y: '25%', ease: 'none',
      scrollTrigger: { trigger: '#hero', start: 'top top', end: 'bottom top', scrub: true },
    });
  }

  /* ── 8. Timeline narrative draw ─────────────────────────────── */
  function animateTimeline() {
    const items = document.querySelectorAll('.timeline-item');

    items.forEach((item, i) => {
      ScrollTrigger.create({
        trigger: item, start: 'top 97%',
        onEnter: () => {
          const dot = item.querySelector('.timeline-dot');
          if (dot) {
            gsap.fromTo(dot,
              { scale: 0, opacity: 0 },
              { scale: 1, opacity: 1, duration: 0.4, ease: 'back.out(1.7)' }
            );
          }
          gsap.from(item, {
            opacity: 0, x: -20, duration: 0.75, delay: 0.15,
            ease: 'power3.out',
          });
        },
        once: true,
      });
    });

    ScrollTrigger.create({
      trigger: '.timeline',
      start: 'top 75%',
      end: 'bottom 60%',
      scrub: 0.5,
      onUpdate(self) {
        document.documentElement.style.setProperty('--timeline-progress', self.progress);
      },
    });
  }

  /* ── 9. Contact section slide in ───────────────────────────── */
  function animateContact() {
    ScrollTrigger.create({
      trigger: '#contact', start: 'top 80%',
      onEnter: () => {
        gsap.from('.contact-info', { opacity: 0, x: -40, duration: 0.9, ease: 'power3.out' });
        gsap.from('.form-card', { opacity: 0, x: 40, duration: 0.9, ease: 'power3.out', delay: 0.15 });
      },
      once: true,
    });
  }

  /* ── Init ───────────────────────────────────────────────────── */
  function init() {
    animateHero();
    animateSectionTitles();
    animateReveal();
    animateHeroBg();
    animateTimeline();
    animateContact();
    initSkillsBanner();

    // After projects are inserted, refresh ScrollTrigger so new elements are measured
    window.addEventListener('projectsLoaded', () => {
      console.log('[Animations] projectsLoaded event received.');
      animateProjectCards();
      initCardHoverEffects();

      // Delay refresh slightly to allow masonry layout to settle
      setTimeout(() => {
        ScrollTrigger.refresh();
        console.log('[Animations] ScrollTrigger refreshed after project mount.');
      }, 150);
    });
  }

  console.log('[Animations] GSAP & ScrollTrigger Ready:', !!gsap, !!ScrollTrigger);
  window.initAnimations = init;
})();
