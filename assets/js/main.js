/**
 * main.js — Boot orchestrator
 * Loader · Nav · Skills Banner · Projects fetch + masonry · Contact AJAX
 */

(function () {
  'use strict';

  /* ── Page Loader ─────────────────────────────────────────────── */
  function runLoader() {
    const loader = document.getElementById('page-loader');
    const numEl  = loader?.querySelector('.loader-num');
    const barEl  = loader?.querySelector('.loader-bar');
    if (!loader) return Promise.resolve();

    return new Promise((resolve) => {
      const count = { val: 0 };
      gsap.to(count, {
        val: 100, duration: 1.6, ease: 'power2.inOut',
        onUpdate() {
          const v = Math.round(count.val);
          if (numEl) numEl.textContent = v;
          if (barEl)  barEl.style.width = v + '%';
        },
        onComplete() {
          gsap.to(loader, {
            yPercent: -100, duration: 0.8, ease: 'power3.inOut',
            onComplete() { loader.style.display = 'none'; resolve(); },
          });
        },
      });
    });
  }

  /* ── Navigation ───────────────────────────────────────────────── */
  function initNav() {
    const nav    = document.getElementById('nav');
    const toggle = document.querySelector('.nav-toggle');
    const mobile = document.querySelector('.mobile-menu');
    let lastY = 0, ticking = false;

    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          const y = window.scrollY;
          nav.classList.toggle('scrolled', y > 60);
          nav.classList.toggle('hide', y > lastY && y > 200);
          lastY = y; ticking = false;
        });
        ticking = true;
      }
    });

    toggle?.addEventListener('click', () => {
      const open = toggle.classList.toggle('open');
      mobile?.classList.toggle('open', open);
      document.body.style.overflow = open ? 'hidden' : '';
    });
    mobile?.querySelectorAll('a').forEach((a) =>
      a.addEventListener('click', () => {
        toggle.classList.remove('open');
        mobile.classList.remove('open');
        document.body.style.overflow = '';
      })
    );
  }

  /* ── Project Rendering ────────────────────────────────────────── */

  // Map: assign a masonry span class for visual variety
  const SPAN_CYCLE = ['span-1', 'span-2', 'span-1', 'span-2', 'span-1', 'span-2', 'span-1', 'span-1', 'span-2', 'span-1'];

  function buildCard(p, idx) {
    const techTags = (Array.isArray(p.tech_stack)
      ? p.tech_stack
      : p.tech_stack.split(',')
    ).map((t) => `<span class="tech-tag">${t.trim()}</span>`).join('');

    const hasImg  = p.image_url && p.image_url.trim() !== '';
    const imgPath = hasImg ? p.image_url : '';
    const spanCls = SPAN_CYCLE[idx % SPAN_CYCLE.length];

    const imagePart = hasImg
      ? `<img src="${imgPath}" alt="${p.title} project screenshot" loading="lazy" />`
      : `<div class="card-grad-bg" style="background:linear-gradient(135deg,${p.grad_from},${p.grad_to})">
           <span class="card-initials">${p.title.split(' ').slice(0,2).map(w=>w[0]).join('')}</span>
         </div>`;

    return `
      <article class="project-card ${spanCls}"
               data-category="${p.category}"
               data-image="${imgPath}"
               id="project-${p.id}"
               style="--grad-a:${p.grad_from};--grad-b:${p.grad_to}">

        ${p.featured ? '<span class="project-featured-badge">Featured</span>' : ''}

        <div class="project-img-wrap">
          ${imagePart}
          <div class="project-overlay">
            ${p.live_url   ? `<a href="${p.live_url}"   target="_blank" rel="noopener" class="overlay-btn magnetic">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              Live Preview
            </a>` : ''}
            ${p.github_url ? `<a href="${p.github_url}" target="_blank" rel="noopener" class="overlay-btn magnetic">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.083-.729.083-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12"/></svg>
              Source Code
            </a>` : ''}
          </div>
        </div>

        <div class="project-body">
          <p class="project-category">${p.category}</p>
          <h3 class="project-title">${p.title}</h3>
          <p class="project-desc">${p.description}</p>
          <div class="project-tech">${techTags}</div>
        </div>
      </article>`;
  }

  let allProjects = [];

  function renderProjects(projects) {
    const grid = document.getElementById('projects-grid');
    if (!grid) return;
    grid.innerHTML = projects.map((p, i) => buildCard(p, i)).join('');

    // Cursor hover on dynamically added elements
    grid.querySelectorAll('a, .overlay-btn, .project-card').forEach((el) => {
      el.addEventListener('mouseenter', () => document.body.classList.add('cursor-hover'));
      el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-hover'));
    });

    window.dispatchEvent(new Event('projectsLoaded'));
  }

  function initFilters() {
    try {
      if (typeof Flip === 'undefined') {
        console.warn('GSAP Flip Plugin not found. Loading fallback filtering.');
      } else {
        gsap.registerPlugin(Flip);
      }
    } catch (e) {
      console.error('Error registering Flip:', e);
    }

    const grid  = document.getElementById('projects-grid');
    if (!grid) return;

    // ── Use event delegation on filter-tabs parent for robustness ──
    const filterTabs = document.querySelector('.filter-tabs');
    if (!filterTabs) {
      console.error('[Filter] filter-tabs container not found');
      return;
    }

    const btns = filterTabs.querySelectorAll('.filter-btn');

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (btn.classList.contains('active')) return;
        const filter = btn.dataset.filter;
        console.log('[Filter] Clicked:', filter);

        // 1. Snapshot ALL cards currently in the grid
        const allCards = Array.from(grid.querySelectorAll('.project-card'));
        if (!allCards.length) {
          console.error('[Filter] No cards found in grid.');
          return;
        }

        // 2. Toggle active button
        btns.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');

        // 3. Logic: Show vs Hide (Case-insensitive & Trimmed)
        const normalize = (s) => (s || '').trim().toLowerCase();
        const targetCat = normalize(filter);
        
        const toShow = filter === 'all' 
          ? allCards 
          : allCards.filter(c => normalize(c.dataset.category) === targetCat);
        const toHide = allCards.filter(c => !toShow.includes(c));
        
        console.log(`[Filter] Filter: "${filter}" | Match found: ${toShow.length} | Hidden: ${toHide.length}`);
        
        if (toShow.length === 0 && filter !== 'all') {
          console.warn('[Filter] No projects matched this category string. Check if data-category matches exactly.');
        }

        if (typeof Flip === 'undefined') {
          // Fallback if Flip is missing
          toHide.forEach(el => el.style.display = 'none');
          toShow.forEach(el => el.style.display = 'block');
          gsap.fromTo(toShow, { opacity: 0, scale: 0.9 }, { opacity: 1, scale: 1, duration: 0.4 });
          return;
        }

        // 4. Capture state for Flip
        const state = Flip.getState(allCards);

        // 5. Transition Sequence
        if (toHide.length > 0) {
          // Animate OUT then Flip
          gsap.to(toHide, {
            scale: 0.85,
            opacity: 0,
            duration: 0.3,
            stagger: 0.02,
            onComplete: () => {
              toHide.forEach(el => el.style.display = 'none');
              toShow.forEach(el => el.style.display = 'block');
              executeFlip(state, toShow);
            }
          });
        } else {
          // Nothing to hide, just show and Flip
          toShow.forEach(el => el.style.display = 'block');
          executeFlip(state, toShow);
        }
      });
    });
  }

  function executeFlip(state, toShow) {
    if (typeof Flip === 'undefined') return;
    Flip.from(state, {
      duration: 0.7,
      ease: 'power3.inOut',
      stagger: 0.03,
      onStart: () => {
        // Reveal elements that were previously hidden
        const appearing = toShow.filter(el => gsap.getProperty(el, 'opacity') < 0.1);
        if (appearing.length > 0) {
          gsap.fromTo(appearing, 
            { scale: 0.85, opacity: 0 },
            { scale: 1, opacity: 1, duration: 0.5, stagger: 0.05, ease: 'back.out(1.7)' }
          );
        }
      }
    });
  }

  function initProjectsData() {
    try {
      const dataStr = document.getElementById('projects-data')?.textContent;
      if (dataStr) {
        allProjects = JSON.parse(dataStr);
      }
      initFilters();
      
      // Wire up cursor hover on PHP-rendered cards
      const grid = document.getElementById('projects-grid');
      if (grid) {
        grid.querySelectorAll('a, .overlay-btn, .project-card').forEach((el) => {
          el.addEventListener('mouseenter', () => document.body.classList.add('cursor-hover'));
          el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-hover'));
        });
        window.dispatchEvent(new Event('projectsLoaded'));
      }
    } catch (err) {
      console.error('Could not parse projects data', err);
    }
  }

  /* ── Contact Form ─────────────────────────────────────────────── */
  function initContactForm() {
    const form   = document.getElementById('contact-form');
    const status = document.getElementById('form-status');
    if (!form) {
      console.warn('[Contact] Form not found');
      return;
    }
    console.log('[Contact] Form initialized', form);

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      console.log('[Contact] Form submitted');
      form.querySelectorAll('.field-group').forEach((g) => g.classList.remove('has-error'));
      form.querySelectorAll('.field-error').forEach((el) => (el.textContent = ''));
      status.className = ''; status.style.display = 'none';

      const body = {
        name:    form.name.value.trim(),
        email:   form.email.value.trim(),
        subject: form.subject.value.trim(),
        message: form.message.value.trim(),
      };

      const btn = form.querySelector('[type=submit]');
      btn.disabled = true;
      btn.querySelector('span').textContent = 'Sending…';
      console.log('[Contact] Sending to api/contact.php');

      try {
        const res  = await fetch('api/contact.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(body),
        });
        const json = await res.json();
        console.log('[Contact] Response:', json);

        if (json.success) {
          status.textContent   = json.message;
          status.className     = 'success';
          status.style.display = 'block';
          form.reset();
          gsap.from(status, { opacity: 0, y: 10, duration: 0.4 });
        } else if (json.errors) {
          Object.entries(json.errors).forEach(([f, msg]) => {
            const grp = form.querySelector(`[name="${f}"]`)?.closest('.field-group');
            if (grp) { grp.classList.add('has-error'); grp.querySelector('.field-error').textContent = msg; }
          });
        } else throw new Error(json.error || 'Unknown error');
      } catch (err) {
        status.textContent   = err.message;
        status.className     = 'error';
        status.style.display = 'block';
      } finally {
        btn.disabled = false;
        btn.querySelector('span').textContent = 'Send Message';
      }
    });
  }

  /* ── Boot ─────────────────────────────────────────────────────── */
  async function boot() {
    // Wait for the user to select their "vibe" (unlocks audio and starts the experience)
    if (window.VibeSelection) {
      await window.VibeSelection;
    }
    
    await runLoader();
    
    // Fade in the main content smoothly (Power-up feel)
    const wrapper = document.getElementById('main-wrapper');
    if (wrapper) {
      wrapper.style.opacity = '1';
    }

    if (typeof initSmoothScroll === 'function') initSmoothScroll();
    initNav();
    if (typeof initAnimations === 'function') initAnimations(); // Attach listeners FIRST
    initProjectsData(); // Then fetch projects which dispatches the event
    initContactForm();

    const yearEl = document.getElementById('footer-year');
    if (yearEl) yearEl.textContent = new Date().getFullYear();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
