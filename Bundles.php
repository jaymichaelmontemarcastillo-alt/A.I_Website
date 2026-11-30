<?php
$baseDir = '';
include 'includes/header.php';
require_once 'includes/merchandise_catalog.php';
?>
<link rel="stylesheet" href="assets/css/customer-site/gift-builder.css?v=<?php echo filemtime('assets/css/customer-site/gift-builder.css'); ?>">

<main id="bundle-page">
  <div id="bundle-intro">
    <section class="bundle-hero" id="bundle-hero" aria-labelledby="bundle-hero-title">
      <div class="bundle-hero-content">
        <span class="bundle-hero-tag">Gift bundles</span>
        <h1 id="bundle-hero-title">Thoughtful gifts,<br><span class="bundle-hero-script">made easy.</span></h1>
        <p>Personalized gift bundles made for the people and moments that matter.</p>
        <div class="bundle-hero-actions">
          <button class="bundle-hero-button" id="startGiftBuilder" type="button">Let's Start</button>
        </div>
      </div>
    </section>

    <section class="bundle-entry-section" id="bundle-entry-options" aria-labelledby="bundle-entry-heading" hidden>
      <div class="bundle-entry-container">
        <div class="bundle-entry-head">
          <span class="bundle-entry-label">Choose How to Gift</span>
          <h2 id="bundle-entry-heading">Start your gift experience</h2>
        </div>
        <div class="bundle-entry-grid">
          <article class="bundle-entry-card">
            <div class="bundle-entry-icon" aria-hidden="true">
              <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <h3>Build Your Own Gift</h3>
            <p>Set your budget, mix and match merchandise items, and add your personal touches.</p>
            <button type="button" class="bundle-hero-button bundle-entry-cta" data-start-mode="custom">
              Build Your Own Gift
            </button>
          </article>

          <article class="bundle-entry-card">
            <div class="bundle-entry-icon" aria-hidden="true">
              <i class="fa-solid fa-gift"></i>
            </div>
            <h3>Shop Ready-Made Gifts</h3>
            <p>Pick from curated gift bundles and jump straight to personalization and packaging.</p>
            <button type="button" class="bundle-hero-button bundle-entry-cta is-disabled" data-start-mode="ready-made" disabled aria-disabled="true" title="Coming soon">
              Shop Ready-Made Gifts
            </button>
          </article>
        </div>
      </div>
    </section>
  </div>

  <?php include 'includes/gift_builder.php'; ?>
</main>

<script src="assets/js/customer-site-functions/gift_builder.js?v=<?php echo filemtime('assets/js/customer-site-functions/gift_builder.js'); ?>"></script>

<?php include 'includes/footer.php'; ?>
