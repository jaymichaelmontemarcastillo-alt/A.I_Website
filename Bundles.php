<?php
$baseDir = '';
include 'includes/header.php';
?>
<link rel="stylesheet" href="assets/css/customer-site/gift-builder.css?v=<?php echo filemtime('assets/css/customer-site/gift-builder.css'); ?>">

<main id="bundle-page">
  <section class="bundle-hero" id="bundle-intro">
    <div class="bundle-hero-content">
      <span class="bundle-hero-tag">Gift bundles</span>
      <h1>Thoughtful gifts,<br><span>made easy.</span></h1>
      <p>Personalized gift bundles made for the people and moments that matter.</p>
      <div class="bundle-hero-actions">
        <button class="bundle-hero-button" id="startGiftBuilder" type="button">Build your own gift</button>
      </div>
    </div>
  </section>

  <?php include 'includes/gift_builder.php'; ?>
</main>

<script src="assets/js/customer-site-functions/gift_builder.js"></script>

<?php include 'includes/footer.php'; ?>
