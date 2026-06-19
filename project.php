<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/projects.php';

$slug = $_GET['slug'] ?? '';
$project = get_project($slug);

if (!$project) {
    $page_title = 'Project Not Found |' . SITE_NAME;
    require_once __DIR__ . '/includes/head.php';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <div class="not-found">
      <div class="not-found__code">404</div>
      <h1 class="not-found__title">Project not found</h1>
      <p class="not-found__text">The project you're looking for doesn't exist or may have been moved.</p>
      <a href="/" class="btn btn--primary">Back to Home</a>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$adjacent = get_adjacent_projects($slug);
$page_title = e($project['title']) . ' |' . SITE_NAME;
$page_description = $project['tagline'];

require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ═══════ PROJECT HERO ═══════ -->
<section class="project-hero">
  <div class="container container--narrow">
    <div class="section__label reveal"><?= e($project['category']) ?></div>
    <h1 class="section__title reveal reveal-delay-1" style="font-size:var(--fs-2xl);"><?= e($project['title']) ?></h1>
    <p class="hero__subtitle reveal reveal-delay-2"><?= e($project['tagline']) ?></p>

    <div class="project-hero__meta reveal reveal-delay-3">
      <div class="project-hero__meta-item">
        <span class="project-hero__meta-label">Role</span>
        <span class="project-hero__meta-value"><?= e($project['role']) ?></span>
      </div>
      <div class="project-hero__meta-item">
        <span class="project-hero__meta-label">Year</span>
        <span class="project-hero__meta-value"><?= e($project['year']) ?></span>
      </div>
      <div class="project-hero__meta-item">
        <span class="project-hero__meta-label">Type</span>
        <span class="project-hero__meta-value"><?= e($project['type']) ?></span>
      </div>
      <div class="project-hero__meta-item">
        <span class="project-hero__meta-label">Tools</span>
        <span class="project-hero__meta-value"><?= e($project['tools']) ?></span>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ MOCKUPS ═══════ -->
<div class="container">
  <div class="project-mockups reveal">
    <div class="project-mockup glass">
      <img src="<?= asset('img/' . e($project['slug']) . '/mockup-1.png') ?>"
           alt="<?= e($project['title']) ?> mockup" loading="lazy">
    </div>
    <div class="project-mockup glass">
      <img src="<?= asset('img/' . e($project['slug']) . '/mockup-2.png') ?>"
           alt="<?= e($project['title']) ?> screen" loading="lazy">
    </div>
    <div class="project-mockup glass">
      <img src="<?= asset('img/' . e($project['slug']) . '/mockup-3.png') ?>"
           alt="<?= e($project['title']) ?> detail" loading="lazy">
    </div>
  </div>
</div>

<!-- ═══════ ABOUT THE PROJECT ═══════ -->
<div class="container container--narrow">
  <div class="project-section reveal">
    <h2 class="project-section__title">About the Project</h2>
    <p class="project-section__text"><?= e($project['about']) ?></p>
  </div>

  <!-- ═══════ 01 / CHALLENGE ═══════ -->
  <div class="project-section reveal">
    <div class="project-section__number">01 / Challenge</div>
    <h2 class="project-section__title">The Problem</h2>
    <p class="project-section__text"><?= e($project['challenge']) ?></p>
  </div>

  <!-- ═══════ 02 / PROCESS ═══════ -->
  <div class="project-section reveal">
    <div class="project-section__number">02 / Process</div>
    <h2 class="project-section__title">How I Approached It</h2>
    <p class="project-section__text"><?= e($project['process']) ?></p>
  </div>

  <!-- ═══════ 03 / OUTCOME ═══════ -->
  <div class="project-section reveal">
    <div class="project-section__number">03 / Outcome</div>
    <h2 class="project-section__title">The Result</h2>
    <p class="project-section__text"><?= e($project['outcome']) ?></p>
  </div>
</div>

<!-- ═══════ FONTS & COLORS (design projects only) ═══════ -->
<?php if ($project['is_design']): ?>
<div class="container container--narrow">
  <div class="project-fonts-colors glass reveal">
    <div class="project-section__number">04 / Visual Identity</div>
    <h2 class="project-section__title" style="margin-bottom:var(--space-lg);">Fonts &amp; Colors</h2>

    <div class="project-fonts-colors__grid">
      <div>
        <div class="project-font-pair__label">Display Font</div>
        <div class="project-font-pair__sample"><?= e($project['font_display']) ?></div>
        <div class="project-font-pair__label" style="margin-top:var(--space-md);">Body Font</div>
        <div class="project-font-pair__sample" style="font-weight:400;font-size:var(--fs-md);"><?= e($project['font_body']) ?></div>
      </div>
      <div>
        <div class="project-font-pair__label">Color Palette</div>
        <div class="project-color-swatches" style="margin-top:var(--space-sm);">
          <div class="project-swatch" style="background:<?= e($project['color']) ?>;">
            <span class="project-swatch__label"><?= e($project['color']) ?></span>
          </div>
          <div class="project-swatch" style="background:<?= e($project['color_light']) ?>;">
            <span class="project-swatch__label"><?= e($project['color_light']) ?></span>
          </div>
          <div class="project-swatch" style="background:#FFFFFF;border-color:rgba(0,0,0,0.12);">
            <span class="project-swatch__label">#FFFFFF</span>
          </div>
          <div class="project-swatch" style="background:#0E1A2B;">
            <span class="project-swatch__label" style="color:var(--ink-muted);">#0E1A2B</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ═══════ GALLERY ═══════ -->
<div class="container">
  <div class="project-gallery reveal">
    <div class="project-gallery__item glass">
      <img src="<?= asset('img/' . e($project['slug']) . '/gallery-1.png') ?>"
           alt="<?= e($project['title']) ?> screenshot 1" loading="lazy">
    </div>
    <div class="project-gallery__item glass">
      <img src="<?= asset('img/' . e($project['slug']) . '/gallery-2.png') ?>"
           alt="<?= e($project['title']) ?> screenshot 2" loading="lazy">
    </div>
    <div class="project-gallery__item glass">
      <img src="<?= asset('img/' . e($project['slug']) . '/gallery-3.png') ?>"
           alt="<?= e($project['title']) ?> screenshot 3" loading="lazy">
    </div>
  </div>
</div>

<!-- ═══════ PREV / NEXT NAV ═══════ -->
<div class="container container--narrow">
  <div class="project-nav reveal">
    <a href="/project.php?slug=<?= urlencode($adjacent['prev']['slug']) ?>" class="project-nav__link glass">
      <span class="project-nav__dir">&larr; Previous</span>
      <span class="project-nav__title"><?= e($adjacent['prev']['title']) ?></span>
    </a>
    <a href="/project.php?slug=<?= urlencode($adjacent['next']['slug']) ?>" class="project-nav__link project-nav__link--next glass">
      <span class="project-nav__dir">Next &rarr;</span>
      <span class="project-nav__title"><?= e($adjacent['next']['title']) ?></span>
    </a>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
