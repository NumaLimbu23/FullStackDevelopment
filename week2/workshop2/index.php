<?php
  $courses = [
    [
      "title" => "Full-Stack Web Foundations",
      "description" => "Master semantic HTML5, responsive CSS Grid and Flexbox layouts, web accessibility standards, and server deployment workflows.",
      "image" => "images/course-web.jpg",
      "alt" => "Clean modern workspace with a laptop running web development code",
      "category" => "CS-101 • Core Track",
      "link_text" => "Access Module Notes",
      "featured" => true,
      "topics" => [
        "Semantic Document Architecture",
        "Responsive Media Queries",
        "SSH & Server Deployment"
      ]
    ],
    [
      "title" => "Applied Data Structures & Algorithms",
      "description" => "Analyze time complexity, trees, graphs, and sorting algorithms with visual walkthroughs and weekly problem sets.",
      "image" => "images/course-data.jpg",
      "alt" => "Bright desk setup with charts, graphs, and data analysis dashboards",
      "category" => "DS-204 • Quantitative",
      "link_text" => "View Problem Sets",
      "featured" => false,
      "topics" => []
    ],
    [
      "title" => "Technical & Academic Writing",
      "description" => "Learn IEEE and APA citation standards, research paper structuring, literature reviews, and clear technical documentation.",
      "image" => "images/course-writing.jpg",
      "alt" => "Student writing structured study notes beside an open textbook in daylight",
      "category" => "ENG-110 • Research",
      "link_text" => "Download Style Guide",
      "featured" => false,
      "topics" => []
    ]
  ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ScholarHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header & Navigation -->
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <span class="brand-badge">SH</span>
        <div>
          <h1 class="brand-title">ScholarHub</h1>
          <p class="brand-tagline">Open Academic &amp; Study Resource Portal</p>
        </div>
      </div>

      <nav class="main-nav" aria-label="Primary Navigation">
        <ul class="nav-list">
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Study Materials</a></li>
          <li><a href="#multimedia">Multimedia Lab</a></li>
          <li><a href="#announcements">Announcements</a></li>
          <li><a href="#footer-links">Academic Links</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero Banner -->
  <section class="hero">
    <div class="hero-stars" aria-hidden="true">
      <span class="star star-lg s1">✦</span>
      <span class="star star-sm s2">✦</span>
      <span class="star star-lg s3">★</span>
      <span class="star star-sm s4">✦</span>
      <span class="star star-lg s5">✦</span>
      <span class="star star-sm s6">★</span>
      <span class="star star-lg s7">✦</span>
      <span class="star star-sm s8">✦</span>
    </div>

    <div class="container hero-centered">
      <div class="hero-copy">
        <span class="hero-pill">Academic Year 2026/27</span>
        <h2>Everything You Need to Master Your Coursework</h2>
        <p class="hero-lead">
          Access curated lecture notes, open-source coding labs, recorded seminars, and audio study guides designed for university students.
        </p>
        <div class="hero-actions">
          <a href="#courses" class="btn btn-primary">Explore Courses</a>
          <a href="#multimedia" class="btn btn-secondary">Watch Lectures</a>
        </div>
      </div>

      <figure class="hero-showcase">
        <div class="hero-image-frame">
          <img src="images/hero-study.jpg" alt="University students collaborating over laptops in the library">
        </div>
        <figcaption class="hero-floating-caption">
          <span class="caption-dot" aria-hidden="true"></span>
          Collaborative peer study sessions at the Central Learning Commons.
        </figcaption>
      </figure>
    </div>
  </section>

  <!-- Main Content & Sidebar Grid Layout -->
  <div class="container page-layout">
    
    <!-- Primary Content Area -->
    <main id="main-content">

      <!-- Section 1: Featured Courses (Dynamic PHP Foreach Loop) -->
      <section id="courses" class="content-section">
        <div class="section-header">
          <h2>Core Academic Modules</h2>
          <p>Structured self-paced modules with downloadable syllabi and lab exercises.</p>
        </div>

        <div class="course-grid">
          <?php foreach ($courses as $course): ?>
            <article class="card course-card<?= $course['featured'] ? ' featured-card' : '' ?>">
              <img 
                src="<?= htmlspecialchars($course['image']) ?>" 
                alt="<?= htmlspecialchars($course['alt']) ?>"
              >
              <div class="card-body">
                <span class="tag"><?= htmlspecialchars($course['category']) ?></span>
                <h3><?= htmlspecialchars($course['title']) ?></h3>
                <p><?= htmlspecialchars($course['description']) ?></p>

                <?php if (!empty($course['topics'])): ?>
                  <ul class="topic-list">
                    <?php foreach ($course['topics'] as $topic): ?>
                      <li><?= htmlspecialchars($topic) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>

                <a href="#resources" class="card-link"><?= htmlspecialchars($course['link_text']) ?> &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Section 2: Study Materials (Flexbox Cards with Real PDF Downloads) -->
      <section id="resources" class="content-section">
        <div class="section-header">
          <h2>Downloadable Study Materials</h2>
          <p>Quick-reference cheat sheets, past exam archives, and lab manuals.</p>
        </div>

        <div class="resource-flex">
          <article class="resource-item">
            <div class="resource-meta">
              <span class="badge-type">PDF Guide</span>
              <span class="file-size">2.4 MB</span>
            </div>
            <h3>CSS Grid &amp; Flexbox Visual Cheat Sheet</h3>
            <p>Complete property reference covering container alignment, track sizing, and responsive breakpoints.</p>
            <a href="materials/css-cheatsheet.pdf" class="btn-outline" download>Download Cheat Sheet</a>
          </article>

          <article class="resource-item">
            <div class="resource-meta">
              <span class="badge-type">Lab Manual</span>
              <span class="file-size">4.1 MB</span>
            </div>
            <h3>Linux Command Line &amp; SCP Handbook</h3>
            <p>Step-by-step terminal commands for navigating directories, file permissions, and remote server uploads.</p>
            <a href="materials/linux-scp-handbook.pdf" class="btn-outline" download>Download Handbook</a>
          </article>

          <article class="resource-item">
            <div class="resource-meta">
              <span class="badge-type">Exam Bank</span>
              <span class="file-size">5.8 MB</span>
            </div>
            <h3>2023–2025 Midterm &amp; Final Past Papers</h3>
            <p>Annotated past examination papers with marking rubrics and worked solutions across core modules.</p>
            <a href="materials/past-papers-archive.pdf" class="btn-outline" download>Download Archive</a>
          </article>
        </div>
      </section>

      <!-- Section 3: Multimedia Learning Lab (<video> with <track> & <audio>) -->
      <section id="multimedia" class="content-section">
        <div class="section-header">
          <h2>Multimedia Learning Lab</h2>
          <p>Watch recorded workshop demonstrations with closed captions and listen to commute-friendly concept summaries.</p>
        </div>

        <div class="media-grid">
          <article class="media-card">
            <h3>Video Workshop: Responsive Web Architecture</h3>
            <p>Watch a visual walkthrough with audio and English captions demonstrating fluid layout containers and media queries.</p>
            <figure class="media-figure">
              <video controls preload="metadata" poster="images/video-poster.jpg">
                <source src="media/workshop.mov" type="video/mp4">
                <source src="media/workshop.mov" type="video/quicktime">
                <track src="media/captions.vtt" kind="captions" srclang="en" label="English" default>
                Your browser does not support the HTML5 video element.
              </video>
              <figcaption>Lecture Recording 04 — Visual Layout Systems &amp; Media Queries (with Captions).</figcaption>
            </figure>
          </article>

          <article class="media-card">
            <h3>Audio Focus: Ocean Waves &amp; Sea Breeze Soundscape</h3>
            <p>Listen to calming coastal waves and ocean breeze ambiance designed for deep reading and distraction-free study sessions.</p>
            <figure class="media-figure">
              <img 
                src="images/audio-cover.jpg" 
                alt="Sunlit turquoise ocean waves gently washing onto a bright sandy beach under a clear sky"
              >
              <audio controls preload="metadata">
                <source src="media/ocean-breeze.ogg" type="audio/ogg">
                Your browser does not support the HTML5 audio element.
              </audio>
              <figcaption>Study Soundscape 01 — Coastal Ocean Waves &amp; Sea Breeze Ambience.</figcaption>
            </figure>
          </article>
        </div>
      </section>

    </main>

    <!-- Secondary Information Sidebar -->
    <aside id="announcements" class="sidebar" aria-label="Academic Announcements and Deadlines">
      
      <div class="sidebar-widget">
        <h3>Notice Board</h3>
        <ul class="announcement-list">
          <li>
            <span class="date-badge">Week 1 Workshop</span>
            <h4>BIC Server Deployment</h4>
            <p>Upload your completed HTML/CSS project folder to <code>~/workshops/week1/</code> using SCP and verify live URL access.</p>
          </li>
          <li>
            <span class="date-badge">Code Quality</span>
            <h4>W3C Markup &amp; CSS Validation</h4>
            <p>Run both <code>index.html</code> and <code>styles.css</code> through the W3C validators to confirm zero syntax errors.</p>
          </li>
          <li>
            <span class="date-badge">Lab Demo</span>
            <h4>Layout Architecture Review</h4>
            <p>Be prepared to explain your CSS Grid tracks, Flexbox alignment properties, and responsive media query breakpoints.</p>
          </li>
        </ul>
      </div>

      <div class="sidebar-widget">
        <h3>Submission Checklist</h3>
        <ol class="checklist">
          <li>Validate HTML5 semantic structure</li>
          <li>Verify all local images &amp; PDFs load</li>
          <li>Test video captions &amp; audio playback</li>
          <li>Check mobile, tablet &amp; desktop views</li>
          <li>Deploy via SCP to BIC student server</li>
        </ol>
      </div>

      <div class="sidebar-widget highlight-widget">
        <h3>Need Validation Tools?</h3>
        <p>Use the official W3C HTML and CSS validators linked below before submitting your workshop URL.</p>
        <a href="#footer-links" class="btn btn-primary btn-full">Jump to Validator Links</a>
      </div>

    </aside>

  </div>

  <!-- Footer (CSS Grid) -->
  <footer id="footer-links" class="site-footer">
    <div class="container footer-grid">
      <div class="footer-col">
        <h3>ScholarHub</h3>
        <p>
          A responsive student learning resource platform built with clean semantic HTML5 and modern CSS3.
        </p>
      </div>

      <div class="footer-col">
        <h4>Quick Navigation</h4>
        <ul>
          <li><a href="#courses">Core Modules</a></li>
          <li><a href="#resources">Study Materials</a></li>
          <li><a href="#multimedia">Multimedia Lab</a></li>
          <li><a href="#announcements">Notice Board</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>External Academic Tools</h4>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">W3C Markup Validator</a></li>
          <li><a href="https://jigsaw.w3.org/css-validator/" target="_blank" rel="noopener">W3C CSS Validator</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <p>&copy; 2026 ScholarHub Student Learning Platform. Designed for Web Development Workshop Week 1.</p>
      </div>
    </div>
  </footer>

</body>
</html>