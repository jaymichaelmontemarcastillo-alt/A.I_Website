
<?php
session_start();
// Database connection removed as requested
include 'includes/header.php';
?>

<style>
/* ================= PRODUCT DETAIL & GALLERY STYLES ================= */
.problem-card {
  cursor: pointer;
  transition: all 0.3s ease;
}

.problem-card.is-selected {
  border-color: #f4a300 !important;
  background-color: #fffaf0 !important;
  box-shadow: 0 8px 24px rgba(244, 163, 0, 0.18) !important;
  transform: translateY(-2px);
}

.product-detail {
  margin-top: 30px;
  padding: 10px 0 0 0;
  background: transparent !important;
  border-radius: 0;
  box-shadow: none !important;
  border: none !important;
  text-align: center;
  transition: all 0.3s ease;
}

.product-image-grid-wrapper {
  position: relative;
  overflow: hidden;
  transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.product-image-grid-wrapper.is-collapsed {
  max-height: 480px; /* Shows row 1 full and half of row 2 */
  -webkit-mask-image: linear-gradient(to bottom, black calc(100% - 100px), transparent 100%);
  mask-image: linear-gradient(to bottom, black calc(100% - 100px), transparent 100%);
}

.product-image-grid-wrapper.is-expanded {
  max-height: 4500px;
  -webkit-mask-image: none;
  mask-image: none;
}

.product-image-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
}

.product-image-tile {
  position: relative;
  aspect-ratio: 1 / 1;
  border-radius: 8px;
  overflow: hidden;
  background-color: #0a2a44;
  box-shadow: 0 6px 20px rgba(10, 42, 68, 0.07);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0;
}

.product-image-tile.tile-light {
  background-color: #ffffff;
  border: 1px solid #edf2f7;
}

.product-image-tile:hover {
  transform: translateY(-4px);
  box-shadow: 0 14px 28px rgba(10, 42, 68, 0.16);
}

.product-image-tile img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  display: block;
  transition: transform 0.35s ease;
}

.product-image-tile:hover img {
  transform: scale(1.02);
}

/* See more button wrapper */
.see-more-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 24px;
}

.see-more-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 28px;
  border-radius: 999px;
  background: #fff9eb;
  border: 1.5px solid #f4ba31;
  color: #0a2a44;
  font-family: 'Poppins', sans-serif;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(244, 186, 49, 0.16);
  transition: all 0.25s ease;
}

.see-more-btn:hover {
  background: #f4ba31;
  color: #0a2a44;
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(244, 186, 49, 0.3);
}

.see-more-btn i {
  font-size: 13px;
  transition: transform 0.25s ease;
}

@media (max-width: 900px) {
  .product-image-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  .product-image-grid-wrapper.is-collapsed {
    max-height: 420px;
  }
}

@media (max-width: 550px) {
  .product-image-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  .product-image-grid-wrapper.is-collapsed {
    max-height: 340px;
  }
  .product-detail {
    padding: 20px 15px;
  }
}

/* ========== HERO SECTION (Matched Height Limit to Gift Bundles Hero) ========== */
#merch-page {
  min-height: 0;
}

#merch-page .hero {
  min-height: 0;
  max-height: 640px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: clamp(76px, 10vw, 128px) 20px;
  box-sizing: border-box;
  text-align: center;
  background: linear-gradient(135deg, #0a2a44 0%, #1a4a6e 100%);
}

#merch-page .hero-inner {
  max-width: min(92vw, 1280px);
  width: 100%;
  margin: 0 auto;
  padding: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

/* 1. Main Heading: Custom Merchandise */
#merch-page .hero h2 {
  font-family: "TNRM", "Georgia", serif;
  font-size: clamp(40px, 6.2vw, 72px);
  font-weight: 400;
  line-height: 1.08;
  color: #ffffff;
  margin: 0 0 14px 0;
  letter-spacing: -0.02em;
}

/* 2. Decorative Subtitle: Made for your purpose. */
#merch-page .hero-tagline {
  font-family: "GWbently", Georgia, serif;
  font-size: clamp(54px, 8.6vw, 110px);
  font-weight: 400;
  font-style: normal;
  color: var(--accent, #f4ba31);
  margin: 0 0 18px 0;
  line-height: 0.98;
  text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
}

/* 3. Supporting Text: Turn your idea into something tangible */
#merch-page .hero-sub {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(15px, 2vw, 19px);
  line-height: 1.7;
  color: rgba(255, 255, 255, 0.86);
  max-width: 720px;
  margin: 0 auto 30px;
}

/* 4. CTA Button Group & Button: Explore Items */
#merch-page .hero-buttons {
  display: flex;
  justify-content: center;
  padding: 0;
  margin: 0;
  width: 100%;
}

#merch-page #start-order-btn {
  min-height: 48px;
  font-size: 14px;
  padding: 13px 28px;
  min-width: 180px;
  border-radius: 999px;
}

@media (max-width: 768px) {
  #merch-page .hero {
    min-height: 0;
    max-height: none;
    padding: clamp(56px, 8vw, 88px) 16px;
  }
  #merch-page .hero-buttons .btn {
    width: 100%;
    max-width: 300px;
  }
}

@media (max-width: 480px) {
  #merch-page .hero {
    min-height: 0;
    padding: 52px 14px 60px;
  }
  #merch-page .hero h2 {
    font-size: clamp(32px, 8vw, 40px);
  }
  #merch-page .hero-tagline {
    font-size: clamp(44px, 11vw, 56px);
  }
  #merch-page .hero-sub {
    font-size: 15px;
  }
}

.wizard-step {
  display: none;
}

.wizard-step.active {
  display: block;
  animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ================= PREVIOUS WORK SECTION SPACING & GALLERY COMPOSITIONS ================= */
#merch-page #frame-3.gallery-section {
  padding: 28px 0 64px;
}

#merch-page #frame-3 .top-step-back-bar {
  margin-bottom: 12px;
}

#merch-page #frame-3 .section-head {
  margin-bottom: 20px;
}

#merch-page .reference-collage {
  display: flex;
  flex-direction: column;
  gap: var(--collage-gap, 14px);
  max-width: 960px;
  margin: 24px auto 0;
  width: 100%;
  box-sizing: border-box;
  --collage-gap: 14px;
}

#merch-page .collage-row {
  display: grid;
  gap: var(--collage-gap, 14px);
  width: 100%;
  min-width: 0;
}

/* Row 1 (Top): 4 small equal-size tiles */
#merch-page .collage-row-sm {
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

/* Row 2 (Middle): 3 medium equal-size landscape tiles */
#merch-page .collage-row-md {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

/* Row 3 (Bottom): 3 larger equal-size tall portrait tiles */
#merch-page .collage-row-lg {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

#merch-page .collage-item {
  position: relative;
  overflow: hidden;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.04);
  line-height: 0;
  width: 100%;
}

#merch-page .collage-item img {
  width: 100%;
  height: 100%;
  display: block;
  object-fit: cover;
  transition: transform 0.35s ease, filter 0.35s ease;
}

#merch-page .collage-item:hover img {
  transform: scale(1.03);
  filter: brightness(1.06);
}

/* Aspect ratios matching natural photo proportions */
#merch-page .aspect-landscape {
  aspect-ratio: 4 / 3;
}

#merch-page .aspect-portrait {
  aspect-ratio: 3 / 4;
}

/* Tablet adjustments */
@media (max-width: 768px) {
  #merch-page #frame-3.gallery-section {
    padding: 20px 0 48px;
  }
  #merch-page .reference-collage {
    --collage-gap: 10px;
  }
}

/* Mobile adjustments: preserve small-to-bigger progression & equal sizing per row */
@media (max-width: 560px) {
  #merch-page .reference-collage {
    --collage-gap: 10px;
  }
  #merch-page .collage-row-sm {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  #merch-page .collage-row-md,
  #merch-page .collage-row-lg {
    grid-template-columns: 1fr;
  }
  #merch-page .collage-item {
    border-radius: 5px;
  }
}

/* Navigation buttons (Back & Next) */
.step-nav-row {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  flex-wrap: wrap;
  margin-top: 45px;
}

.btn-step-back {
  font-family: "Poppins", sans-serif;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 34px;
  border-radius: 50px;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.25s ease;
  text-decoration: none;
}

.top-step-back-bar {
  display: flex;
  justify-content: flex-start;
  margin-bottom: 25px;
}

.top-step-back-btn {
  padding: 8px 18px;
  border-radius: 50px;
  font-size: 14px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.25s ease;
  font-family: "Poppins", sans-serif;
  font-weight: 500;
}

/* Light / White background sections (What We Offer #frame-2 & How It Works #frame-4) */
#frame-2 .btn-step-back,
#frame-4 .btn-step-back {
  background: #f0f2f5;
  color: var(--primary, #0c2340);
  border: 1.5px solid rgba(12, 35, 64, 0.25);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}

#frame-2 .btn-step-back:hover,
#frame-4 .btn-step-back:hover {
  background: #e2e6eb;
  color: var(--primary, #0c2340);
  border-color: var(--primary, #0c2340);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(12, 35, 64, 0.12);
}

#frame-2 .top-step-back-btn,
#frame-4 .top-step-back-btn {
  background: transparent;
  color: var(--primary, #0c2340);
  border: none;
  padding: 6px 0;
  box-shadow: none;
  outline: none;
}

#frame-2 .top-step-back-btn:hover,
#frame-4 .top-step-back-btn:hover {
  background: transparent;
  color: var(--accent, #f4ba31);
  border: none;
  transform: translateX(-4px);
  box-shadow: none;
}

#frame-2 .top-step-back-btn:focus,
#frame-2 .top-step-back-btn:active,
#frame-4 .top-step-back-btn:focus,
#frame-4 .top-step-back-btn:active {
  outline: none;
  box-shadow: none;
  background: transparent;
}

#frame-2 .top-step-back-btn:focus-visible,
#frame-4 .top-step-back-btn:focus-visible {
  outline: 2px solid var(--primary, #0c2340);
  outline-offset: 3px;
  border-radius: 4px;
}

/* Dark blue background sections (Previous Works #frame-3 & Final Section #frame-5) */
#frame-3 .btn-step-back,
#frame-5 .btn-step-back {
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
  border: 1.5px solid rgba(255, 255, 255, 0.3);
}

#frame-3 .btn-step-back:hover,
#frame-5 .btn-step-back:hover {
  background: rgba(255, 255, 255, 0.18);
  border-color: #ffffff;
  color: #ffffff;
  transform: translateY(-2px);
}

#frame-3 .top-step-back-btn,
#frame-5 .top-step-back-btn {
  background: transparent;
  color: rgba(255, 255, 255, 0.9);
  border: none;
  padding: 6px 0;
  box-shadow: none;
  outline: none;
}

#frame-3 .top-step-back-btn:hover,
#frame-5 .top-step-back-btn:hover {
  background: transparent;
  color: var(--accent, #f4ba31);
  border: none;
  transform: translateX(-4px);
  box-shadow: none;
}

#frame-3 .top-step-back-btn:focus,
#frame-3 .top-step-back-btn:active,
#frame-5 .top-step-back-btn:focus,
#frame-5 .top-step-back-btn:active {
  outline: none;
  box-shadow: none;
  background: transparent;
}

#frame-3 .top-step-back-btn:focus-visible,
#frame-5 .top-step-back-btn:focus-visible {
  outline: 2px solid rgba(255, 255, 255, 0.8);
  outline-offset: 3px;
  border-radius: 4px;
}

/* Frame 5: Full-height all-blue section with hero-matching typography */
#merch-page #frame-5 {
  position: relative;
  min-height: calc(100vh - 75px);
  background: var(--primary, #0a2a44) !important;
  display: flex !important;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 80px 20px;
  box-sizing: border-box;
}

#merch-page #frame-5:not(.active) {
  display: none !important;
}

#merch-page #frame-5 h2 {
  font-family: "TNRM", "Georgia", serif !important;
  font-size: clamp(2.2rem, 5vw, 3.5rem) !important;
  font-weight: 400 !important;
  line-height: 1.12 !important;
  color: #ffffff !important;
  margin-bottom: 20px !important;
  letter-spacing: -0.02em !important;
  text-align: center;
}

/* Tiny top-left back button */
.frame5-back-btn {
  position: absolute;
  top: 30px;
  left: 35px;
  background: transparent;
  color: rgba(255, 255, 255, 0.9);
  border: none;
  padding: 6px 0;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.25s ease;
  font-family: "Poppins", sans-serif;
  text-decoration: none;
  z-index: 10;
  outline: none;
  box-shadow: none;
}

.frame5-back-btn:hover {
  background: transparent;
  color: var(--accent, #f4ba31);
  border: none;
  transform: translateX(-4px);
  box-shadow: none;
}

.frame5-back-btn:focus,
.frame5-back-btn:active {
  outline: none;
  box-shadow: none;
  background: transparent;
}

.frame5-back-btn:focus-visible {
  outline: 2px solid rgba(255, 255, 255, 0.8);
  outline-offset: 3px;
  border-radius: 4px;
}

@media (max-width: 600px) {
  .frame5-back-btn {
    top: 20px;
    left: 20px;
    font-size: 13px;
  }
}
</style>

<main id="merch-page">

    <!-- FRAME 1: HERO -->
    <section class="hero" id="frame-1">
        <div class="hero-inner">
            <h2 class="reveal-init reveal-fade-in-up reveal-delay-1">Custom Merchandise</h2>
            
            <p class="hero-tagline reveal-init reveal-fade-in-up reveal-delay-2 gw-font">Made for your purpose.</p>
            <p class="hero-sub reveal-init reveal-fade-in-up reveal-delay-2">Turn your idea into something tangible</p>

            <div class="hero-buttons reveal-init reveal-fade-in-up reveal-delay-3">
                <button type="button" onclick="goToStep(2)" id="start-order-btn" class="btn btn-secondary btn-highlight">Explore Items</button>
            </div>
        </div>
    </section>


    <!-- FRAME 2: WHAT WE OFFER -->
    <section class="section problem wizard-step" id="frame-2">
        <div class="container">
            <div class="top-step-back-bar reveal-init reveal-fade-in-up">
                <button type="button" class="top-step-back-btn" onclick="goToStep(1)">
                    <i class="fas fa-arrow-left"></i> Back to Main
                </button>
            </div>
            <div class="section-head reveal-init reveal-fade-in-up">
                <h2>What We Offer</h2>
            </div>
            <div class="problem-grid">
                <div class="problem-card reveal-init reveal-fade-in-up" role="button" tabindex="0" data-product-type="Wearables" data-product-details="T-shirts, Uniforms, and Tote Bags">
                    <div class="icon-circle"><i class="fas fa-tshirt"></i></div>
                    <h3>Wearables</h3>
                    <p>T-shirts • Uniforms • Tote Bags</p>
                </div>
                <div class="problem-card reveal-init reveal-fade-in-up reveal-delay-1" role="button" tabindex="0" data-product-type="Drinkware" data-product-details="Mugs, Tumblers, and Bottles">
                    <div class="icon-circle"><i class="fas fa-mug-hot"></i></div>
                    <h3>Drinkware</h3>
                    <p>Mugs • Tumblers • Bottles</p>
                </div>
                <div class="problem-card reveal-init reveal-fade-in-up reveal-delay-2" role="button" tabindex="0" data-product-type="Giveaways" data-product-details="Keychains, Pins, and Small Items">
                    <div class="icon-circle"><i class="fas fa-icons"></i></div>
                    <h3>Giveaways</h3>
                    <p>Keychains • Pins • Small Items</p>
                </div>
                <div class="problem-card reveal-init reveal-fade-in-up reveal-delay-3" role="button" tabindex="0" data-product-type="Essentials" data-product-details="Notebooks, Umbrellas, Bags, and Daily Items">
                    <div class="icon-circle"><i class="fas fa-briefcase"></i></div>
                    <h3>Essentials</h3>
                    <p>Notebooks • Umbrellas • Daily Items</p>
                </div>
            </div>
            <div id="product-detail" class="product-detail" aria-live="polite">
                <div id="product-image-grid-wrapper" class="product-image-grid-wrapper is-collapsed">
                    <div id="product-image-grid" class="product-image-grid"></div>
                </div>
                <div id="see-more-wrapper" class="see-more-wrapper">
                    <button type="button" id="see-more-btn" class="see-more-btn" aria-expanded="false">
                        <span id="see-more-text">See more</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>

            <div class="step-nav-row reveal-init reveal-fade-in-up">
                <button type="button" class="btn btn-secondary btn-highlight" onclick="goToStep(3)">
                    See Our Previous Work <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- FRAME 3: PREVIOUS WORK / ABSTRACT IMAGES -->
    <section class="section gallery-section wizard-step" id="frame-3">
        <div class="container">
            <div class="top-step-back-bar reveal-init reveal-fade-in-up">
                <button type="button" class="top-step-back-btn" onclick="goToStep(2)">
                    <i class="fas fa-arrow-left"></i> Back to What We Offer
                </button>
            </div>
            <div class="section-head light reveal-init reveal-fade-in-up">
                <h2 style="margin-bottom: 15px;">A Look at What We've Made</h2>
                <div class="impact-content reveal-init reveal-fade-in">
                   <p class="impact-text">A few of our previous works, made for different needs, occasions, and ideas.</p>
                </div>
            </div>
            <div class="reference-collage reveal-init reveal-fade-in-up">
                <!-- ROW 1 (Top - Smallest equal-size items: 4 across) -->
                <div class="collage-row collage-row-sm">
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/b0be3422-6416-40c1-a803-4125137e3629.jpg" alt="Personalized embossed leather keychains" loading="eager">
                    </div>
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/c3d7bc46-07e3-4b5a-b8c3-c8c2dbecbac4.jpg" alt="Custom branded silicone event wristbands" loading="eager">
                    </div>
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/IMG_5272.jpg" alt="Laser-engraved round wood coasters set" loading="eager">
                    </div>
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/fbae01bb-2195-4ef1-8e75-bc2e1a95befb.jpg" alt="Custom printed kitchen textiles in kraft paper sleeves" loading="eager">
                    </div>
                </div>

                <!-- ROW 2 (Middle - Medium equal-size landscape items: 3 across) -->
                <div class="collage-row collage-row-md">
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/IMG_2546.jpg" alt="Laser-engraved wooden coaster and ceramic mug set" loading="eager">
                    </div>
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/c5a0303f-8579-43b8-9e59-d452500a2af5(1).jpg" alt="Personalized eco-friendly burlap tote bags" loading="eager">
                    </div>
                    <div class="collage-item aspect-landscape">
                        <img src="assets/Product-Images/previous_work/IMG_3207.jpg" alt="Custom thermal tumblers in individual gift boxes" loading="eager">
                    </div>
                </div>

                <!-- ROW 3 (Bottom - Largest equal-size portrait showcase items: 3 across) -->
                <div class="collage-row collage-row-lg">
                    <div class="collage-item aspect-portrait">
                        <img src="assets/Product-Images/previous_work/Copy of e895e683-50e0-4f58-938a-2a3224faa930.jpg" alt="Custom 5K finisher medals with printed ribbons" loading="eager">
                    </div>
                    <div class="collage-item aspect-portrait">
                        <img src="assets/Product-Images/previous_work/IMG_1946.jpg" alt="Custom enamel lapel pins in presentation gift boxes" loading="eager">
                    </div>
                    <div class="collage-item aspect-portrait">
                        <img src="assets/Product-Images/previous_work/IMG_1356.jpg" alt="Custom athletic polo shirt with event printing" loading="eager">
                    </div>
                </div>
            </div>

            <div class="step-nav-row reveal-init reveal-fade-in-up">
                <button type="button" class="btn btn-secondary btn-highlight" onclick="goToStep(4)">
                    How It Works <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>
    <!-- FRAME 3: CHOOSE WHAT YOU NEED 
    <section id="choose-need" class="section solution">
        <div class="container">
            <div class="section-head reveal-init reveal-fade-in-up">
                <h2>Choose What You Need</h2>
                <p class="sub-text">What are you looking for today?</p>
            </div>
            <div class="solution-grid">
                <div class="solution-card reveal-init reveal-fade-in-up" onclick="window.location.href='contact.php?type=teams'" style="cursor: pointer;">
                    <div class="solution-icon"><i class="fas fa-users"></i></div>
                    <h3>For Teams & Organizations</h3>
                    <p>Uniforms, shirts, IDs, and team merchandise</p>
                </div>
                <div class="solution-card reveal-init reveal-fade-in-up reveal-delay-1" onclick="window.location.href='contact.php?type=business'" style="cursor: pointer;">
                    <div class="solution-icon"><i class="fas fa-briefcase"></i></div>
                    <h3>For Businesses</h3>
                    <p>Branded merch, packaging, stickers, and promotional items</p>
                </div>
                <div class="solution-card reveal-init reveal-fade-in-up reveal-delay-2" onclick="window.location.href='contact.php?type=events'" style="cursor: pointer;">
                    <div class="solution-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h3>For Events & Giveaways</h3>
                    <p>Custom souvenirs and guest giveaways</p>
                </div>
                <div class="solution-card reveal-init reveal-fade-in-up reveal-delay-3" onclick="window.location.href='contact.php?type=custom'" style="cursor: pointer;">
                    <div class="solution-icon"><i class="fas fa-lightbulb"></i></div>
                    <h3>Something Else</h3>
                    <p>Tell us what you have in mind.</p>
                </div>
            </div>
        </div>
    </section>
-->
    <!-- FRAME 4: HOW IT WORKS -->
    <section class="section steps wizard-step" id="frame-4">
        <div class="container">
            <div class="top-step-back-bar reveal-init reveal-fade-in-up">
                <button type="button" class="top-step-back-btn" onclick="goToStep(3)">
                    <i class="fas fa-arrow-left"></i> Back to Previous Work
                </button>
            </div>
            <div class="section-head reveal-init reveal-fade-in-up">        
                <h2>How It Works</h2>
            </div>
            <div class="timeline-container">
                <div class="timeline-line"></div>
                
                <div class="timeline-step reveal-init reveal-fade-in-up">
                    <div class="timeline-card">
                        <div class="step-icon-circle"><i class="fas fa-comment-dots"></i></div>
                        <div class="step-content">
                            <div class="step-heading-row">
                                <div class="step-badge"><span class="badge-num">1</span></div>
                                <h3>Tell us what you need</h3>
                            </div>
                            <div class="step-divider"></div>
                            <p>Share your product, quantity, design, and deadline.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-step reveal-init reveal-fade-in-up reveal-delay-1">
                    <div class="timeline-card">
                        <div class="step-icon-circle"><i class="fas fa-layer-group"></i></div>
                        <div class="step-content">
                            <div class="step-heading-row">
                                <div class="step-badge"><span class="badge-num">2</span></div>
                                <h3>We prepare options</h3>
                            </div>
                            <div class="step-divider"></div>
                            <p>We'll recommend the best materials and customization method.</p>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-step reveal-init reveal-fade-in-up reveal-delay-2">
                    <div class="timeline-card">
                        <div class="step-icon-circle"><i class="fas fa-check-circle"></i></div>
                        <div class="step-content">
                            <div class="step-heading-row">
                                <div class="step-badge"><span class="badge-num">3</span></div>
                                <h3>Approve & produce</h3>
                            </div>
                            <div class="step-divider"></div>
                            <p>Once everything is confirmed, we handle the rest.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="step-nav-row reveal-init reveal-fade-in-up">
                <button type="button" class="btn btn-secondary btn-highlight" onclick="goToStep(5)">
                    Start Your Custom Order <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- FRAME 5: FINAL SECTION -->
    <section class="section impact wizard-step" id="frame-5">
        <!-- Tiny top-left back button -->
        <button type="button" class="frame5-back-btn" onclick="goToStep(4)">
            <i class="fas fa-arrow-left"></i> Back to How It Works
        </button>

        <div class="container reveal-init reveal-fade-in-up" style="max-width: 900px; width: 100%;">
            <div style="text-align: center;">
                <h2>Not sure what would work for you?</h2>
                <p class="impact-text" style="font-size: 1.15rem; color: rgba(255, 255, 255, 0.85); margin: 0 auto 35px; max-width: 650px; line-height: 1.7;">
                    You don't have to figure it all out yourself. Tell us your budget, quantity, and purpose—we'll help you find the right option.
                </p>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="https://www.facebook.com/profile.php?id=61572947390035" target="_blank" rel="noopener" class="btn btn-secondary btn-highlight">
                        <i class="fab fa-facebook"></i> Visit our fb page
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
    $base_dir = 'assets/Product-Images/';
    $categories = [
        'Wearables' => 'wearables',
        'Drinkware' => 'drinkware',
        'Giveaways' => 'giveaways',
        'Essentials' => 'print&branding'
    ];

    $productImagesData = [];
    foreach ($categories as $key => $folder) {
        $path = $base_dir . $folder;
        $images = [];
        if (is_dir($path)) {
            $files = scandir($path);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && !is_dir($path . '/' . $file)) {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
                        $images[] = $file;
                    }
                }
            }
            natsort($images);
            $images = array_values($images);
        }
        $productImagesData[$key] = $images;
    }
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('#merch-page .problem-card');
    const productImageGrid = document.getElementById('product-image-grid');
    const gridWrapper = document.getElementById('product-image-grid-wrapper');
    const seeMoreBtn = document.getElementById('see-more-btn');
    const seeMoreText = document.getElementById('see-more-text');
    const seeMoreWrapper = document.getElementById('see-more-wrapper');
    
    const productImages = <?php echo json_encode($productImagesData); ?>;

    const categoryFolders = {
        'Wearables': 'wearables',
        'Drinkware': 'drinkware',
        'Giveaways': 'giveaways',
        'Essentials': 'print&branding'
    };

    let isSeeMoreSaved = false;

    function applySeeMoreState(expanded) {
        if (gridWrapper) {
            gridWrapper.classList.toggle('is-expanded', expanded);
            gridWrapper.classList.toggle('is-collapsed', !expanded);
        }
        if (seeMoreBtn) {
            seeMoreBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            if (seeMoreText) {
                seeMoreText.textContent = expanded ? 'See less' : 'See more';
            }
            const icon = seeMoreBtn.querySelector('i');
            if (icon) {
                icon.className = expanded ? 'fas fa-chevron-up' : 'fas fa-chevron-down';
            }
        }
    }

    function renderCategoryImages(productType) {
        const folder = categoryFolders[productType] || productType.toLowerCase().replace(' & ', '&').replace(' ', '');
        const images = productImages[productType] || [];
        productImageGrid.innerHTML = '';

        // Maintain saved expand / collapse state across category changes
        applySeeMoreState(isSeeMoreSaved);

        images.forEach(function(fileName) {
            const figure = document.createElement('figure');
            figure.className = 'product-image-tile';

            const img = document.createElement('img');
            img.src = 'assets/Product-Images/' + folder + '/' + fileName;
            img.alt = productType + ' item';
            img.loading = 'lazy';

            img.addEventListener('error', function() {
                figure.remove();
            });

            figure.appendChild(img);
            productImageGrid.appendChild(figure);
        });

        if (seeMoreWrapper) {
            // If 3 or fewer images, hide see-more button as they all fit in row 1
            seeMoreWrapper.style.display = (images.length <= 3) ? 'none' : 'flex';
        }
    }

    function selectCard(card) {
        productCards.forEach(c => c.classList.remove('is-selected'));
        card.classList.add('is-selected');
        const productType = card.dataset.productType;
        renderCategoryImages(productType);
    }

    productCards.forEach(card => {
        card.addEventListener('click', function() {
            selectCard(card);
        });

        card.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectCard(card);
            }
        });
    });

    if (seeMoreBtn) {
        seeMoreBtn.addEventListener('click', function() {
            isSeeMoreSaved = !isSeeMoreSaved;
            applySeeMoreState(isSeeMoreSaved);

            if (!isSeeMoreSaved) {
                const problemGrid = document.querySelector('.problem-grid');
                if (problemGrid) {
                    const headerOffset = 90; // offset for sticky navbar
                    const elementPosition = problemGrid.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    }

    // Activate the first card (Wearables) by default on load
    if (productCards.length > 0) {
        selectCard(productCards[0]);
    }

    const observerOptions = {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    };

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal-init').forEach(element => {
        revealObserver.observe(element);
    });

    const urlParams = new URLSearchParams(window.location.search);
    const initialStep = parseInt(urlParams.get('step'), 10);
    if (initialStep && initialStep >= 1 && initialStep <= 5) {
        goToStep(initialStep);
    }
});

function goToStep(step) {
    const hero = document.getElementById('frame-1');
    if (hero) {
        hero.style.display = (step === 1) ? 'flex' : 'none';
    }

    document.querySelectorAll('.wizard-step').forEach(section => {
        section.classList.remove('active');
    });

    if (step > 1) {
        const target = document.getElementById('frame-' + step);
        if (target) {
            target.classList.add('active');
            target.querySelectorAll('.reveal-init').forEach(el => el.classList.add('revealed'));
        }
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include 'includes/footer.php'; ?>