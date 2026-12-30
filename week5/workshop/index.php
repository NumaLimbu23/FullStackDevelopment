<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'r.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'r.course_id = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM resources r';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.resource_id, r.title, r.url, r.date_added, r.course_id, r.type_id, r.MainImage'
     . $fromSql . $whereSql
     . ' ORDER BY r.resource_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Grab existing course IDs for the filter dropdown
$courseOptions = $pdo->query('SELECT DISTINCT course_id FROM resources ORDER BY course_id')->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ScholarHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css?v=2">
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
          <li><a href="#courses">Resources</a></li>
          <li><a href="add.php">Add Resource</a></li>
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
          <a href="#courses" class="btn btn-primary">Explore Resources</a>
          <a href="add.php" class="btn btn-secondary">Add Resource</a>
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

      <!-- Section 1: Resources from Database -->
      <section id="courses" class="content-section">
        <div class="section-header">
          <h2>Learning Resources</h2>
          <p>Live resources loaded directly from the database.</p>
        </div>

        <form method="get" action="index.php" class="search-bar">
          <input type="search" name="q" placeholder="Search resources..." value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All Courses</option>
            <?php foreach ($courseOptions as $cid): ?>
              <option value="<?= (int) $cid ?>" <?= $filter === (string) $cid ? 'selected' : '' ?>>
                Course #<?= (int) $cid ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <div class="course-grid">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
            <article class="card course-card">
              <?php if (!empty($row['MainImage'])): ?>
                <img
                  src="uploads/<?= rawurlencode($row['MainImage']) ?>"
                  alt="<?= htmlspecialchars($row['title']) ?>"
                >
              <?php endif; ?>
              <div class="card-body">
                <span class="tag">Course #<?= (int) $row['course_id'] ?> • Type #<?= (int) $row['type_id'] ?></span>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p>Added: <?= htmlspecialchars($row['date_added']) ?></p>

                <p>
                  <a href="<?= htmlspecialchars($row['url']) ?>" class="card-link" target="_blank" rel="noopener noreferrer">
                    Open Resource &rarr;
                  </a>
                </p>

                <div class="card-actions">
                  <a href="edit.php?id=<?= (int) $row['resource_id'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $row['resource_id'] ?>">Delete</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <nav class="pagination" aria-label="Pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++):
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $pageUrl = 'index.php?' . http_build_query($linkParams) . '#courses';
            ?>
              <a href="<?= htmlspecialchars($pageUrl) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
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
          <li><a href="#courses">Resources</a></li>
          <li><a href="add.php">Add Resource</a></li>
          <li><a href="#resources">Study Materials</a></li>
          <li><a href="#multimedia">Multimedia Lab</a></li>
          <li><a href="#announcements">Announcements</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Academic Links</h4>
        <ul>
          <li><a href="https://validator.w3.org/" target="_blank" rel="noopener noreferrer">W3C HTML Validator</a></li>
          <li><a href="https://jigsaw.w3.org/css-validator/" target="_blank" rel="noopener noreferrer">W3C CSS Validator</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <p>&copy; 2026 ScholarHub — Open Academic &amp; Study Resource Portal.</p>
      </div>
    </div>
  </footer>

</body>
</html>