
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
</style>

<main id="merch-page">

    <!-- FRAME 1: HERO -->
    <section class="hero">
        <div class="hero-inner">
            <h2 class="reveal-init reveal-fade-in-up reveal-delay-1">Custom <span class="gw-font" style="font-size: 1.55em;">Merchandise</span></h2>
            
            <p class="hero-sub reveal-init reveal-fade-in-up reveal-delay-2 tnrm">Made for Your Purpose</p>

            <div class="hero-buttons reveal-init reveal-fade-in-up reveal-delay-3">
                <a href="index.php#inquiry-section" id="start-order-btn" class="btn btn-secondary btn-highlight">Start Your Custom Order</a>
            </div>
        </div>
    </section>


    <!-- FRAME 2: WHAT WE OFFER -->
    <section class="section problem">
        <div class="container">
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
    <section class="section steps">
        <div class="container">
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
        </div>
    </section>



    <!-- FRAME 6: NOT SURE 
    <section class="section impact" style="text-align: center; padding: 120px 20px;">
        <div class="container reveal-init reveal-fade-in-up">
            <h2 class="tnrm" style="font-size: 2.5rem; margin-bottom: 20px;">Not sure what would work for you?</h2>
            <p class="impact-text" style="font-size: 1.1rem; margin-bottom: 35px;">
                You don't have to figure it all out yourself. Tell us your budget, quantity, and purpose—we'll help you find the right option.
            </p>
            <a href="https://www.facebook.com/profile.php?id=61572947390035" target="_blank" rel="noopener" class="btn btn-secondary btn-highlight">
                <i class="fab fa-facebook"></i> Visit our fb page
            </a>
        </div>
    </section>
-->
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

    function renderCategoryImages(productType) {
        const folder = categoryFolders[productType] || productType.toLowerCase().replace(' & ', '&').replace(' ', '');
        const images = productImages[productType] || [];
        productImageGrid.innerHTML = '';

        // Reset to collapsed state
        if (gridWrapper) {
            gridWrapper.classList.remove('is-expanded');
            gridWrapper.classList.add('is-collapsed');
        }
        if (seeMoreBtn) {
            seeMoreBtn.setAttribute('aria-expanded', 'false');
            if (seeMoreText) seeMoreText.textContent = 'See more';
            const icon = seeMoreBtn.querySelector('i');
            if (icon) icon.className = 'fas fa-chevron-down';
        }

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
            const isExpanded = gridWrapper.classList.toggle('is-expanded');
            gridWrapper.classList.toggle('is-collapsed', !isExpanded);
            seeMoreBtn.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
            if (seeMoreText) {
                seeMoreText.textContent = isExpanded ? 'See less' : 'See more';
            }
            const icon = seeMoreBtn.querySelector('i');
            if (icon) {
                icon.className = isExpanded ? 'fas fa-chevron-up' : 'fas fa-chevron-down';
            }

            if (!isExpanded) {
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
});
</script>

<?php include 'includes/footer.php'; ?>