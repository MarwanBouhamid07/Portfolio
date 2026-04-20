<?php
/**
 * index.php — Marwan Bouhamid Portfolio
 * Projects are rendered server-side via PHP/MySQL for maximum reliability.
 */
require_once __DIR__ . '/includes/db.php';

// ── Fetch projects from MySQL ────────────────────────────────────
$projects   = [];
$fetchError = '';

try {
    $pdo    = getDB();
    $stmt   = $pdo->query(
        'SELECT id, title, category, description, image_url, grad_from, grad_to,
                tech_stack, live_url, github_url, featured, sort_order
         FROM projects ORDER BY sort_order ASC, id ASC'
    );
    $projects = $stmt->fetchAll();
    foreach ($projects as &$p) {
        $p['tech_stack'] = array_map('trim', explode(',', $p['tech_stack']));
        $p['featured']   = (bool) $p['featured'];
    }
    unset($p);
} catch (Throwable $e) {
    $fetchError = 'Could not load projects: ' . $e->getMessage();
}

// ── Masonry span cycle ───────────────────────────────────────────
$spanCycle = ['span-1','span-2','span-1','span-2','span-1','span-2','span-1','span-1','span-2','span-1'];

// ── Helper: render one project card ─────────────────────────────
function renderCard(array $p, int $idx, array $spanCycle): string {
    $span      = $spanCycle[$idx % count($spanCycle)];
    $hasImg    = !empty(trim($p['image_url']));
    $img       = htmlspecialchars($p['image_url'] ?? '');
    $gradA     = htmlspecialchars($p['grad_from']  ?? '#6c63ff');
    $gradB     = htmlspecialchars($p['grad_to']    ?? '#00e5ff');
    $title     = htmlspecialchars($p['title']);
    $cat       = htmlspecialchars($p['category']);
    $desc      = htmlspecialchars($p['description']);
    $liveUrl   = htmlspecialchars($p['live_url']   ?? '');
    $ghUrl     = htmlspecialchars($p['github_url'] ?? '');
    $id        = (int) $p['id'];

    // Initials from first two words
    $words    = explode(' ', $p['title']);
    $initials = implode('', array_map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2)));

    // Tech tags
    $tags = implode('', array_map(
        fn($t) => '<span class="tech-tag">' . htmlspecialchars($t) . '</span>',
        $p['tech_stack']
    ));

    // Image or gradient placeholder
    $visual = $hasImg
        ? '<img src="' . $img . '" alt="' . $title . '" loading="lazy" />'
        : '<div class="card-grad-bg" style="background:linear-gradient(135deg,' . $gradA . ',' . $gradB . ')">
             <span class="card-initials">' . $initials . '</span>
           </div>';

    $featured = $p['featured']
        ? '<span class="project-featured-badge">Featured</span>' : '';

    $liveBtn = $liveUrl
        ? '<a href="' . $liveUrl . '" target="_blank" rel="noopener" class="overlay-btn">
             <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
               <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>
               <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
             </svg>Live Preview
           </a>' : '';

    $ghBtn = $ghUrl
        ? '<a href="' . $ghUrl . '" target="_blank" rel="noopener" class="overlay-btn">
             <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
               <path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.083-.729.083-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12"/>
             </svg>Source Code
           </a>' : '';

    return <<<HTML
    <article class="project-card {$span}"
             data-category="{$cat}"
             data-image="{$img}"
             id="project-{$id}"
             style="--grad-a:{$gradA};--grad-b:{$gradB}">
      {$featured}
      <div class="project-img-wrap">
        {$visual}
        <div class="project-overlay">{$liveBtn}{$ghBtn}</div>
      </div>
      <div class="project-body">
        <p class="project-category">{$cat}</p>
        <h3 class="project-title">{$title}</h3>
        <p class="project-desc">{$desc}</p>
        <div class="project-tech">{$tags}</div>
      </div>
    </article>
HTML;
}

// ── All categories for filter buttons ──────────────────────────
$categories = array_values(array_unique(array_column($projects, 'category')));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Marwan Bouhamid — Programmer &amp; Full-Stack Developer</title>
  <meta name="description" content="Marwan Bouhamid — programmer and full-stack developer building clean, reliable web solutions. PHP, JavaScript, HTML/CSS/SASS, SQL, Git." />
  <meta name="author" content="Marwan Bouhamid" />
  <meta property="og:title"       content="Marwan Bouhamid — Programmer &amp; Full-Stack Developer" />
  <meta property="og:description" content="Dedicated programmer crafting high-performance digital experiences." />
  <meta property="og:type"        content="website" />
  <link rel="canonical" href="https://marwan-portfolio.infinityfreeapp.com/" />
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <script type="module" src="https://unpkg.com/@splinetool/viewer@1.12.86/build/spline-viewer.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            accent: '#6c63ff',
            'accent-2': '#00e5ff',
          }
        }
      }
    }
  </script>

  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<!-- ── Background Patterns ──────────────────────────────────────── -->
<div class="bg-patterns" aria-hidden="true">
  <svg style="width:0; height:0; position:absolute;">
    <defs>
      <linearGradient id="icon-grad" x1="0%" y1="0%" x2="100%" y2="100%">
        <stop offset="0%" style="stop-color:var(--clr-accent); stop-opacity:1" />
        <stop offset="100%" style="stop-color:var(--clr-accent-2); stop-opacity:1" />
      </linearGradient>
    </defs>
  </svg>
  <?php 
    $icons = [
      '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>', // lightning
      '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>', // star
      '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>', // heart
      '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>', // chat
      '<path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>', // search
      '<path d="M7 11V7a5 5 0 0 1 10 0v4"/>' // lock
    ];
    for($i=0; $i<40; $i++): 
      $icon = $icons[array_rand($icons)];
      $top = rand(0, 100);
      $left = rand(0, 100);
      $size = rand(30, 80); // slightly larger
      $dur = rand(25, 70);
      $delay = rand(-50, 0);
  ?>
    <div class="bg-icon-item" style="top:<?= $top ?>%; left:<?= $left ?>%; width:<?= $size ?>px; height:<?= $size ?>px; animation-duration:<?= $dur ?>s; animation-delay:<?= $delay ?>s;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= $icon ?></svg>
    </div>
  <?php endfor; ?>
</div>

<!-- ── Page Loader ──────────────────────────────────────────────── -->
<div id="page-loader" role="status" aria-label="Loading">
  <div class="loader-num">0</div>
  <div class="loader-bar-wrap"><div class="loader-bar"></div></div>
</div>

<!-- ── Custom Cursor ────────────────────────────────────────────── -->
<div id="cursor-dot"  aria-hidden="true"></div>
<div id="cursor-ring" aria-hidden="true"></div>
<!-- Ghost image overlay -->
<div id="project-ghost" aria-hidden="true"></div>

<!-- ══════════════════════════════════════════════════════════════
     THEME SELECTION (Audio Unlock)
════════════════════════════════════════════════════════════════ -->
<div id="theme-unlock" class="fixed inset-0 z-[10000] bg-black flex items-center justify-center transition-opacity duration-1000">
    <div class="text-center space-y-12">
        <h2 class="text-white text-4xl md:text-6xl font-bold tracking-tighter uppercase">Select Your Vibe</h2>
        <div class="flex gap-8 justify-center">
            <button class="theme-choice w-16 h-16 rounded-full bg-[#6c63ff] border-4 border-white transform hover:scale-110 transition-transform" data-theme="indigo"></button>
            <button class="theme-choice w-16 h-16 rounded-full bg-[#00e5ff] border-4 border-white transform hover:scale-110 transition-transform" data-theme="cyan"></button>
            <button class="theme-choice w-16 h-16 rounded-full bg-white border-4 border-gray-400 transform hover:scale-110 transition-transform" data-theme="minimal"></button>
        </div>
        <p class="text-gray-500 text-sm uppercase tracking-widest">Click a color to enter site</p>
    </div>
</div>

<div id="main-wrapper">

<!-- ── Navigation ────────────────────────────────────────────────── -->
<header>
  <nav id="nav" role="navigation" aria-label="Main navigation">
    <a href="#hero" class="nav-logo">MB</a>
    <ul class="nav-links" role="list">
      <li><a href="#works">Works</a></li>
      <li><a href="#experience">Experience</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <button class="theme-toggle-btn magnetic" id="theme-toggle" aria-label="Switch Theme">
        <div class="theme-toggle-inner">
            <span class="sun">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            </span>
            <span class="moon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </span>
        </div>
    </button>
    <button class="nav-toggle magnetic" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </nav>
  <nav class="mobile-menu" aria-label="Mobile navigation">
    <a href="#works">Works</a>
    <a href="#experience">Experience</a>
    <a href="#about">About</a>
    <a href="#contact">Contact</a>
  </nav>
</header>
<main>
<!-- ══════════════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════════════ -->
<section id="hero" aria-label="Hero">
    <div class="hero-bg" aria-hidden="true"></div>
    
    <div class="hero-container">
        <div class="hero-text">
            <p class="hero-eyebrow">Open to work · Based in Morocco</p>
            <h1 class="hero-title">
                Building <span class="accent-word">Digital</span><br />
                Experiences<br />That Endure
            </h1>
            <p class="hero-sub">
                I'm <strong>Marwan Bouhamid</strong> — a passionate programmer &amp;
                full-stack developer delivering clean, reliable, and beautiful web solutions.
            </p>
            <div class="hero-actions">
                <a href="#works" style="margin-right:10px;" class="btn btn-primary magnetic" id="cta-works">
                    <span>See My Work</span>
                    <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
                    </svg>
                </a>
                <a href="#contact" class="btn btn-ghost magnetic"><span>Hire Me</span></a>
            </div>

            <div class="hero-stats">
                <div class="stat-item"><div class="stat-num"><?= count($projects) ?: '10' ?>+</div><div class="stat-label">Projects Shipped</div></div>
                <div class="stat-item"><div class="stat-num">8+</div><div class="stat-label">Technologies</div></div>
                <div class="stat-item"><div class="stat-num">1</div><div class="stat-label">AI Certificate</div></div>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <spline-viewer url="https://prod.spline.design/1dkiQBaghB4kOAML/scene.splinecode"></spline-viewer>
        </div>
    </div>

    <div class="scroll-hint" aria-hidden="true">
        <div class="scroll-hint-line"></div><span>Scroll</span>
    </div>
</section>


<!-- ══════════════════════════════════════════════════════════════
     SKILLS BANNER
════════════════════════════════════════════════════════════════ -->
<div class="skills-banner" aria-label="Skills marquee">
  <div class="skills-banner-inner">
    <ul class="skills-track" role="list">
      <li class="skill-item"><span class="skill-dot"></span>Rust</li>
      <li class="skill-item"><span class="skill-dot"></span>Python</li>
      <li class="skill-item"><span class="skill-dot"></span>C</li>
      <li class="skill-item"><span class="skill-dot"></span>HTML / CSS / SASS</li>
      <li class="skill-item"><span class="skill-dot"></span>JavaScript</li>
      <li class="skill-item"><span class="skill-dot"></span>JSON</li>
      <li class="skill-item"><span class="skill-dot"></span>Responsive UI/UX</li>
      <li class="skill-item"><span class="skill-dot"></span>SQL</li>
      <li class="skill-item"><span class="skill-dot"></span>PHP</li>
      <li class="skill-item"><span class="skill-dot"></span>Git &amp; GitHub</li>
      <li class="skill-item"><span class="skill-dot"></span>MySQL</li>
      <li class="skill-item"><span class="skill-dot"></span>Front-End Dev</li>
    </ul>
    <!-- Duplicate for seamless loop -->
    <ul class="skills-track" aria-hidden="true" role="list">
      <li class="skill-item"><span class="skill-dot"></span>Rust</li>
      <li class="skill-item"><span class="skill-dot"></span>Python</li>
      <li class="skill-item"><span class="skill-dot"></span>C</li>
      <li class="skill-item"><span class="skill-dot"></span>HTML / CSS / SASS</li>
      <li class="skill-item"><span class="skill-dot"></span>JavaScript</li>
      <li class="skill-item"><span class="skill-dot"></span>JSON</li>
      <li class="skill-item"><span class="skill-dot"></span>Responsive UI/UX</li>
      <li class="skill-item"><span class="skill-dot"></span>SQL</li>
      <li class="skill-item"><span class="skill-dot"></span>PHP</li>
      <li class="skill-item"><span class="skill-dot"></span>Git &amp; GitHub</li>
      <li class="skill-item"><span class="skill-dot"></span>MySQL</li>
      <li class="skill-item"><span class="skill-dot"></span>Front-End Dev</li>
    </ul>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     WORKS — PHP-rendered project cards
════════════════════════════════════════════════════════════════ -->
<section id="works" class="section" aria-labelledby="works-heading">
  <div class="works-header">
    <div>
      <p class="section-label">Selected Work</p>
      <h2 id="works-heading" class="section-title" data-split>Projects &amp;<br />Case Studies</h2>
    </div>
    <div class="filter-tabs" role="tablist" aria-label="Filter by category">
      <button class="filter-btn active" data-filter="all"              role="tab">All</button>
      <button class="filter-btn"        data-filter="Full-Stack Web App" role="tab">Full-Stack</button>
      <button class="filter-btn"        data-filter="Front-End"       role="tab">Front-End</button>
    </div>
  </div>

  <div id="projects-grid" class="projects-grid" aria-live="polite">
    <?php if ($fetchError): ?>
      <p style="color:var(--clr-muted);grid-column:1/-1;text-align:center;padding:3rem">
        ⚠️ <?= htmlspecialchars($fetchError) ?>
      </p>
    <?php elseif (empty($projects)): ?>
      <p style="color:var(--clr-muted);grid-column:1/-1;text-align:center;padding:3rem">
        No projects found. Please import <code>sql/portfolio.sql</code> in phpMyAdmin.
      </p>
    <?php else: ?>
      <?php foreach ($projects as $idx => $project): ?>
        <?= renderCard($project, $idx, $spanCycle) ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- Pass projects data to JS for filter functionality -->
  <script id="projects-data" type="application/json">
    <?= json_encode(array_map(function($p) {
        return [
            'id'       => $p['id'],
            'title'    => $p['title'],
            'category' => $p['category'],
            'description' => $p['description'],
            'image_url'=> $p['image_url'] ?? '',
            'grad_from'=> $p['grad_from'] ?? '#6c63ff',
            'grad_to'  => $p['grad_to']   ?? '#00e5ff',
            'tech_stack'=> $p['tech_stack'],
            'live_url' => $p['live_url']  ?? '',
            'github_url'=> $p['github_url'] ?? '',
            'featured' => $p['featured'],
        ];
    }, $projects), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
  </script>
</section>

<!-- ══════════════════════════════════════════════════════════════
     EXPERIENCE — Timeline (always visible, GSAP animates)
════════════════════════════════════════════════════════════════ -->
<section id="experience" class="section" aria-labelledby="exp-heading">
  <p class="section-label anim-reveal">Journey</p>
  <h2 id="exp-heading" class="section-title" data-split>Education &amp;<br />Milestones</h2>

  <ol class="timeline" aria-label="Education and career timeline">

    <li class="timeline-item">
      <div class="timeline-dot" aria-hidden="true"></div>
      <p class="timeline-period">2025 — 2026</p>
      <h3 class="timeline-role">Solicode — Programming &amp; Digital Skills Training</h3>
      <p class="timeline-company">Full-Stack Development Programme · Morocco</p>
      <p class="timeline-desc">Intensive training covering full-stack web development, modern programming paradigms, database design, and professional software delivery practices. Built 10+ real-world projects across front-end and back-end stacks.</p>
      <div class="timeline-tags">
        <span class="tech-tag">PHP</span><span class="tech-tag">MySQL</span>
        <span class="tech-tag">JavaScript</span><span class="tech-tag">HTML/CSS</span>
      </div>
    </li>

    <li class="timeline-item">
      <div class="timeline-dot" aria-hidden="true"></div>
      <p class="timeline-period">2026</p>
      <h3 class="timeline-role">Certificate — Work Smarter with AI</h3>
      <p class="timeline-company">Professional AI Literacy Certification</p>
      <p class="timeline-desc">Earned a professional certificate in leveraging AI tools for productivity, development workflows, and digital problem-solving — staying at the forefront of human-AI collaboration.</p>
      <div class="timeline-tags">
        <span class="tech-tag">AI Tools</span><span class="tech-tag">Productivity</span>
      </div>
    </li>

    <li class="timeline-item">
      <div class="timeline-dot" aria-hidden="true"></div>
      <p class="timeline-period">2024 — 2025</p>
      <h3 class="timeline-role">High School Diploma — Science (Physics)</h3>
      <p class="timeline-company">Baccalaureate · Science Track</p>
      <p class="timeline-desc">Graduated with a science focus (Physics) — developing strong analytical, logical, and mathematical foundations that directly support rigorous software engineering.</p>
      <div class="timeline-tags">
        <span class="tech-tag">Mathematics</span><span class="tech-tag">Physics</span>
      </div>
    </li>

    <li class="timeline-item">
      <div class="timeline-dot" aria-hidden="true"></div>
      <p class="timeline-period">Ongoing</p>
      <h3 class="timeline-role">Self-Directed Learning</h3>
      <p class="timeline-company">Open Source · Online Platforms · Personal Projects</p>
      <p class="timeline-desc">Continuously expanding across Rust, advanced JavaScript, system design, and UI/UX through hands-on projects, documentation, and the global developer community.</p>
      <div class="timeline-tags">
        <span class="tech-tag">Rust</span><span class="tech-tag">C</span><span class="tech-tag">Open Source</span>
      </div>
    </li>

  </ol>
</section>

<!-- ══════════════════════════════════════════════════════════════
     ABOUT
════════════════════════════════════════════════════════════════ -->
<section id="about" class="section" aria-labelledby="about-heading">
  <div class="about-text">
    <p class="section-label anim-reveal">About Me</p>
    <h2 id="about-heading" class="section-title" data-split>The Human<br />Behind the Code</h2>
    <div class="anim-reveal">
      <p>I'm a dedicated programmer with experience across multiple languages and technologies. I excel at solving problems, writing clean and efficient code, and adapting quickly to new tools.</p>
      <p>I stay updated with industry trends and focus on delivering high-quality, reliable solutions. I'm organised, detail-oriented, and able to collaborate effectively to exceed expectations.</p>
      <p>Currently completing a full-stack training programme at Solicode — actively looking for new opportunities.</p>
    </div>
    <div style="margin-top:2.5rem">
      <a href="mailto:marwanbouhamid123@gmail.com" class="btn btn-primary magnetic">
        <span>Work With Me</span>
        <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
        </svg>
      </a>
    </div>
  </div>
  <div class="about-visual anim-reveal">
    <div style="width:100%;height:100%;background:linear-gradient(135deg,rgba(108,99,255,0.35),rgba(0,229,255,0.15));display:flex;align-items:center;justify-content:center;font-size:8rem;color:rgba(255,255,255,0.1);font-weight:900;letter-spacing:-0.05em;"><img src="assets/img/me1.jpg" alt="assests/img/"></div>
    <div class="about-blob" aria-hidden="true"></div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════════
     CONTACT
════════════════════════════════════════════════════════════════ -->
<section id="contact" class="section" aria-labelledby="contact-heading">
  <p class="section-label anim-reveal">Get In Touch</p>
  <div class="contact-wrap">
    <div class="contact-info anim-reveal">
      <h2 id="contact-heading" class="section-title" data-split>Let's Build<br />Something Great</h2>
      <a href="mailto:marwanbouhamid123@gmail.com" class="big-email">marwanbouhamid123@gmail.com</a>
      <p class="contact-sub">Have a project? A question? Or just want to say hi? I usually reply within 24 hours.</p>
      <ul class="contact-socials">
        <li>
          <a href="tel:+212645905095" class="social-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 010.06 1.18 2 2 0 012.03 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
            +212 645 905 095
          </a>
        </li>
        <li>
          <a href="https://marwan-portfolio.infinityfreeapp.com" target="_blank" rel="noopener" class="social-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
            marwan-portfolio.infinityfreeapp.com
          </a>
        </li>
        <li>
          <a href="https://github.com/MarwanBouhamid07" target="_blank" rel="noopener" class="social-link">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.083-.729.083-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 21.795 24 17.295 24 12c0-6.63-5.37-12-12-12"/></svg>
            GitHub
          </a>
        </li>
      </ul>
    </div>

    <div class="form-card glass anim-reveal">
      <form id="contact-form" novalidate aria-label="Contact form">
        <div class="form-row">
          <div class="field-group">
            <label for="contact-name">Name</label>
            <input type="text"  id="contact-name"    name="name"    placeholder="Your name"       required />
            <span class="field-error" role="alert"></span>
          </div>
          <div class="field-group">
            <label for="contact-email">Email</label>
            <input type="email" id="contact-email"   name="email"   placeholder="you@example.com"  required />
            <span class="field-error" role="alert"></span>
          </div>
        </div>
        <div class="field-group">
          <label for="contact-subject">Subject</label>
          <input type="text" id="contact-subject" name="subject" placeholder="What's this about?" required />
          <span class="field-error" role="alert"></span>
        </div>
        <div class="field-group">
          <label for="contact-message">Message</label>
          <textarea id="contact-message" name="message" rows="5" placeholder="Tell me about your project…" required></textarea>
          <span class="field-error" role="alert"></span>
        </div>
        <div class="form-submit-wrap">
          <button type="submit" class="btn btn-primary magnetic" style="width:100%;justify-content:center;">
            <span>Send Message</span>
            <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/>
            </svg>
          </button>
        </div>
        <div id="form-status" role="alert" aria-live="polite"></div>
      </form>
    </div>
  </div>
</section>
</div> <!-- End #main-wrapper -->
</main>

</footer>
</div> <!-- End #main-wrapper -->

<!-- ── Scripts ────────────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Flip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/bundled/lenis.min.js"></script>

<script src="assets/js/smooth-scroll.js"></script>
<script src="assets/js/cursor.js"></script>
<script src="assets/js/animations.js"></script>
<script src="assets/js/audio.js"></script>
<script src="assets/js/theme.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
