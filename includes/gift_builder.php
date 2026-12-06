<?php
require_once __DIR__ . '/merchandise_catalog.php';

$gbBaseDir = $baseDir ?? '';
$merchCategories = getCustomMerchandiseCategories();
$merchCatalog = getCustomMerchandiseCatalog($gbBaseDir);
$readyMadeBundles = getReadyMadeGiftBundles($gbBaseDir);

$categoryCounts = ['All' => count($merchCatalog)];
foreach ($merchCategories as $catName => $_meta) {
    $categoryCounts[$catName] = 0;
}
foreach ($merchCatalog as $catalogItem) {
    $cat = $catalogItem['category'];
    if (!isset($categoryCounts[$cat])) {
        $categoryCounts[$cat] = 0;
    }
    $categoryCounts[$cat]++;
}
?>
<section class="gift-builder-section" id="gift-builder" aria-labelledby="gift-builder-title" hidden>
    <div class="gift-builder-shell">
        <div class="gift-builder-header">
            <div class="gb-header-top">
                <button type="button" class="gb-back-intro-btn" id="backToIntroBtn" aria-label="Back to Gift Bundles" title="Back to Gift Bundles">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <h2 id="gift-builder-title" tabindex="-1">Build your own gift</h2>
                <span class="gb-header-spacer" aria-hidden="true"></span>
            </div>

            <div class="gift-builder-progress" role="navigation" aria-label="Gift ordering progress">
                <div class="gb-progress-track" aria-hidden="true">
                    <div class="gb-progress-fill" id="giftProgressFill"></div>
                </div>
                <button type="button" class="gb-progress-step is-current" data-progress-step="1" aria-current="step">
                    <span class="gb-progress-node">
                        <span class="gb-node-num">1</span>
                        <i class="fa-solid fa-check gb-node-check" aria-hidden="true"></i>
                    </span>
                    <span class="gb-progress-text">
                        <small>Step 01</small>
                        <strong id="giftStepOneNavLabel">Your Details &amp; Budget</strong>
                    </span>
                </button>
                <button type="button" class="gb-progress-step is-upcoming" data-progress-step="2" disabled>
                    <span class="gb-progress-node">
                        <span class="gb-node-num">2</span>
                        <i class="fa-solid fa-check gb-node-check" aria-hidden="true"></i>
                    </span>
                    <span class="gb-progress-text">
                        <small>Step 02</small>
                        <strong id="giftStepTwoNavLabel">Build Your Gift</strong>
                    </span>
                </button>
                <button type="button" class="gb-progress-step is-upcoming" data-progress-step="3" disabled>
                    <span class="gb-progress-node">
                        <span class="gb-node-num">3</span>
                        <i class="fa-solid fa-check gb-node-check" aria-hidden="true"></i>
                    </span>
                    <span class="gb-progress-text">
                        <small>Step 03</small>
                        <strong>Make It Personal</strong>
                    </span>
                </button>
                <button type="button" class="gb-progress-step is-upcoming" data-progress-step="4" disabled>
                    <span class="gb-progress-node">
                        <span class="gb-node-num">4</span>
                        <i class="fa-solid fa-check gb-node-check" aria-hidden="true"></i>
                    </span>
                    <span class="gb-progress-text">
                        <small>Step 04</small>
                        <strong>Review &amp; Send</strong>
                    </span>
                </button>
            </div>

            <div class="gb-mobile-step-summary" id="giftMobileStepSummary" aria-live="polite">
                Step 1 of 4 — Your Details &amp; Budget
            </div>
        </div>

        <form id="giftBuilderForm" class="gift-builder-card" novalidate>
            <div class="gift-builder-content">

                <!-- STEP 1: YOUR DETAILS & BUDGET (CUSTOM) / CONTACT DETAILS (READY-MADE) -->
                <section class="gift-builder-step" data-gift-step="1">
                    <div class="gb-step-head">
                        <h3 id="giftStepOneTitle">What's your ideal gift budget?</h3>
                        <p class="gift-builder-help" id="giftStepOneHelp">Set a spending range that feels right, and we'll help you find the perfect gifts within it.</p>
                    </div>

                    <div class="gb-flat-section">
                        <div class="gb-flat-section-head">
                            <h4>Your Contact Information</h4>
                        </div>
                        <div class="gift-builder-fields" id="giftStepOneContactFields">
                            <div class="gift-field" data-field-wrap="giftName">
                                <label for="giftName">Name <span class="gb-required">*</span></label>
                                <input id="giftName" name="giftName" type="text" autocomplete="name" placeholder="e.g. Juan Dela Cruz" required>
                                <span class="gb-field-error" id="giftNameError" role="alert"></span>
                            </div>
                            <div class="gift-field" data-field-wrap="giftEmail">
                                <label for="giftEmail">Email <span class="gb-required">*</span></label>
                                <input id="giftEmail" name="giftEmail" type="email" autocomplete="email" placeholder="you@example.com" required>
                                <span class="gb-field-error" id="giftEmailError" role="alert"></span>
                            </div>
                            <div class="gift-field" id="giftMobileWrap" data-field-wrap="giftMobile" hidden>
                                <label for="giftMobile">Mobile Number <span class="gb-required">*</span></label>
                                <input id="giftMobile" name="giftMobile" type="tel" autocomplete="tel" placeholder="e.g. 09XX XXX XXXX">
                                <span class="gb-field-error" id="giftMobileError" role="alert"></span>
                            </div>
                        </div>
                    </div>

                    <div class="gb-flat-section" id="giftBudgetSection">
                        <div class="gb-flat-section-head">
                            <h4>Select Your Budget Range <span class="gb-required">*</span></h4>
                        </div>
                        <div class="gift-budget-options" role="radiogroup" aria-label="Gift budget range">
                            <button type="button" class="gift-budget-option" role="radio" aria-checked="false" aria-pressed="false" data-budget="Below ₱300" data-collection="Little Joys">
                                <span class="gb-budget-top">
                                    <span class="gb-budget-icon" aria-hidden="true"><i class="fa-solid fa-heart"></i></span>
                                    <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </span>
                                <span class="gb-budget-range">Below ₱300</span>
                                <span class="gb-budget-collection">Little Joys</span>
                            </button>

                            <button type="button" class="gift-budget-option" role="radio" aria-checked="false" aria-pressed="false" data-budget="₱300–₱499" data-collection="Thoughtful Finds">
                                <span class="gb-budget-top">
                                    <span class="gb-budget-icon" aria-hidden="true"><i class="fa-solid fa-gift"></i></span>
                                    <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </span>
                                <span class="gb-budget-range">₱300–₱499</span>
                                <span class="gb-budget-collection">Thoughtful Finds</span>
                            </button>

                            <button type="button" class="gift-budget-option" role="radio" aria-checked="false" aria-pressed="false" data-budget="₱500–₱799" data-collection="Meaningful Moments">
                                <span class="gb-budget-top">
                                    <span class="gb-budget-icon" aria-hidden="true"><i class="fa-solid fa-star"></i></span>
                                    <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </span>
                                <span class="gb-budget-range">₱500–₱799</span>
                                <span class="gb-budget-collection">Meaningful Moments</span>
                            </button>

                            <button type="button" class="gift-budget-option" role="radio" aria-checked="false" aria-pressed="false" data-budget="₱800–₱1,499" data-collection="Deluxe Collection">
                                <span class="gb-budget-top">
                                    <span class="gb-budget-icon" aria-hidden="true"><i class="fa-solid fa-gem"></i></span>
                                    <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </span>
                                <span class="gb-budget-range">₱800–₱1,499</span>
                                <span class="gb-budget-collection">Deluxe Collection</span>
                            </button>

                            <button type="button" class="gift-budget-option" role="radio" aria-checked="false" aria-pressed="false" data-budget="₱1,500 and up" data-collection="The Grand Gesture">
                                <span class="gb-budget-top">
                                    <span class="gb-budget-icon" aria-hidden="true"><i class="fa-solid fa-crown"></i></span>
                                    <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </span>
                                <span class="gb-budget-range">₱1,500 and up</span>
                                <span class="gb-budget-collection">The Grand Gesture</span>
                            </button>
                        </div>
                        <p class="gift-builder-error" id="giftStepOneError" role="alert"></p>
                    </div>
                </section>

                <!-- STEP 2: BUILD YOUR GIFT / SHOP READY-MADE GIFTS -->
                <section class="gift-builder-step" data-gift-step="2" hidden>
                    <div class="gb-step-head">
                        <h3 id="giftStepTwoTitle">Pick what goes inside.</h3>
                        <p class="gift-builder-help" id="giftStepTwoHelp">Mix and match products, quantities, and gift combinations.</p>
                    </div>

                    <div id="giftCustomCatalogWrap">
                        <div class="gb-info-banner" id="giftBudgetGuideBanner">
                            <i class="fa-solid fa-compass" aria-hidden="true"></i>
                            <span>Your selected budget (<strong id="giftBudgetGuideLabel">Spending guide</strong>) is a guide — all merchandise items remain available to mix and match.</span>
                        </div>

                        <div class="gb-catalog-toolbar">
                            <div class="gift-category-filters" role="group" aria-label="Filter by merchandise category">
                                <button type="button" class="gift-category-filter is-active" data-category-filter="All" aria-pressed="true">
                                    All <span class="gb-filter-count"><?php echo (int)$categoryCounts['All']; ?></span>
                                </button>
                                <?php foreach ($merchCategories as $catName => $catMeta): ?>
                                    <button type="button" class="gift-category-filter" data-category-filter="<?php echo htmlspecialchars($catName); ?>" aria-pressed="false">
                                        <i class="fa-solid <?php echo htmlspecialchars($catMeta['icon']); ?>" aria-hidden="true"></i>
                                        <span><?php echo htmlspecialchars($catName); ?></span>
                                        <span class="gb-filter-count"><?php echo (int)($categoryCounts[$catName] ?? 0); ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <div class="gb-search-box">
                                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                                <input type="search" id="giftProductSearch" placeholder="Search mugs, totes, pens..." aria-label="Search custom merchandise items">
                            </div>
                        </div>
                    </div>

                    <div class="gb-selected-tray" id="giftSelectedTray" aria-live="polite">
                        <div class="gb-selected-tray-head">
                            <span id="giftSelectedSummaryText">No items selected yet — choose one or more products below.</span>
                        </div>
                        <div class="gb-selected-chips" id="giftSelectedChips"></div>
                    </div>

                    <div class="gift-item-grid" id="giftProductGrid">
                        <?php foreach ($merchCatalog as $item): ?>
                            <article class="gift-product-card"
                                     data-item-id="<?php echo htmlspecialchars($item['id']); ?>"
                                     data-item="<?php echo htmlspecialchars($item['name']); ?>"
                                     data-category="<?php echo htmlspecialchars($item['category']); ?>"
                                     data-image="<?php echo htmlspecialchars($item['image']); ?>"
                                     data-price="<?php echo $item['price'] !== null ? htmlspecialchars((string)$item['price']) : ''; ?>"
                                     data-selected="false">
                                <button type="button" class="gift-product-trigger" aria-pressed="false" aria-label="Select <?php echo htmlspecialchars($item['name']); ?>">
                                    <div class="gift-product-thumb">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" loading="lazy">
                                        <span class="gb-product-cat-pill"><?php echo htmlspecialchars($item['category']); ?></span>
                                        <span class="gb-check-badge" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    </div>
                                    <div class="gift-product-meta">
                                        <span class="gb-product-cat-text"><?php echo htmlspecialchars($item['category']); ?></span>
                                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                    </div>
                                </button>
                                <div class="gift-product-controls">
                                    <button type="button" class="gb-add-btn" data-toggle-product>
                                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                        <span>Add to Gift</span>
                                    </button>
                                    <div class="gb-qty-stepper" hidden>
                                        <button type="button" class="gb-qty-btn" data-qty-action="dec" aria-label="Decrease quantity of <?php echo htmlspecialchars($item['name']); ?>">
                                            <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                        </button>
                                        <input type="number" class="gb-qty-input" min="1" max="999" value="1" aria-label="Quantity of <?php echo htmlspecialchars($item['name']); ?>">
                                        <button type="button" class="gb-qty-btn" data-qty-action="inc" aria-label="Increase quantity of <?php echo htmlspecialchars($item['name']); ?>">
                                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div id="giftReadyCatalogWrap" hidden>
                        <div class="gift-item-grid rm-item-grid" id="giftReadyProductGrid">
                            <?php foreach ($readyMadeBundles as $bundle): ?>
                                <article class="gift-product-card rm-product-card"
                                         data-ready-item="true"
                                         data-item-id="<?php echo htmlspecialchars($bundle['id']); ?>"
                                         data-item="<?php echo htmlspecialchars($bundle['name']); ?>"
                                         data-category="<?php echo htmlspecialchars($bundle['category']); ?>"
                                         data-image="<?php echo htmlspecialchars($bundle['image']); ?>"
                                         data-price="<?php echo $bundle['price'] !== null ? htmlspecialchars((string)$bundle['price']) : ''; ?>"
                                         data-selected="false">
                                    <button type="button" class="gift-product-trigger" aria-pressed="false" aria-label="Select <?php echo htmlspecialchars($bundle['name']); ?>">
                                        <div class="gift-product-thumb rm-portrait-thumb">
                                            <?php if (!empty($bundle['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($bundle['image']); ?>" alt="<?php echo htmlspecialchars($bundle['name']); ?>" loading="eager">
                                            <?php else: ?>
                                                <div class="gb-ready-placeholder">
                                                    <i class="fa-solid fa-gift" aria-hidden="true"></i>
                                                    <span>Photo coming soon</span>
                                                </div>
                                            <?php endif; ?>
                                            <span class="gb-check-badge" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                        </div>
                                        <div class="gift-product-meta rm-product-meta">
                                            <span class="gb-product-price">₱<?php echo number_format((float)$bundle['price'], 2); ?></span>
                                            <h4><?php echo htmlspecialchars($bundle['name']); ?></h4>
                                        </div>
                                    </button>
                                    <div class="gift-product-controls">
                                        <button type="button" class="gb-add-btn" data-toggle-product>
                                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                            <span>Add to Gift</span>
                                        </button>
                                        <div class="gb-qty-stepper" hidden>
                                            <button type="button" class="gb-qty-btn" data-qty-action="dec" aria-label="Decrease quantity of <?php echo htmlspecialchars($bundle['name']); ?>">
                                                <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                            </button>
                                            <input type="number" class="gb-qty-input" min="1" max="999" value="1" aria-label="Quantity of <?php echo htmlspecialchars($bundle['name']); ?>">
                                            <button type="button" class="gb-qty-btn" data-qty-action="inc" aria-label="Increase quantity of <?php echo htmlspecialchars($bundle['name']); ?>">
                                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="gb-empty-filter" id="giftCatalogEmpty" hidden>
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <p>No merchandise items match your search.</p>
                        <button type="button" class="gb-text-btn" id="giftResetFilterBtn">Show all items</button>
                    </div>

                    <p class="gift-builder-error" id="giftStepTwoError" role="alert"></p>
                </section>

                <!-- STEP 3: MAKE IT PERSONAL -->
                <section class="gift-builder-step" data-gift-step="3" hidden>
                    <div class="gb-step-head">
                        <h3>Let us make it gift-worthy!</h3>
                        <p class="gift-builder-help">Personalize, wrap, and prepare your gift for someone special.</p>
                    </div>

                    <div class="gb-personal-stack">
                        <!-- A. ADD PERSONALIZATION -->
                        <div class="gb-panel">
                            <div class="gb-panel-head">
                                <h4>Add Personalization</h4>
                                <p>Include recipient names, heartfelt messages, or custom branding details.</p>
                            </div>
                            <div class="gift-builder-fields">
                                <div class="gift-field">
                                    <label for="giftPersonalNames">Names to Include <span class="gb-optional">(Optional)</span></label>
                                    <input id="giftPersonalNames" type="text" placeholder="e.g. Anna Cruz, or recipient names for engraving">
                                </div>
                                <div class="gift-field">
                                    <label for="giftPersonalDesign">Custom Design / Branding <span class="gb-optional">(Optional)</span></label>
                                    <input id="giftPersonalDesign" type="text" placeholder="e.g. Company logo, monogram, or theme colors">
                                </div>
                            </div>
                            <div class="gift-field gb-field-full">
                                <label for="giftPersonalMessage">Personal Message <span class="gb-optional">(Optional)</span></label>
                                <textarea id="giftPersonalMessage" rows="3" placeholder="Write a message to be printed on your gift items or greeting card..."></textarea>
                            </div>
                        </div>

                        <!-- B. CHOOSE PACKAGING -->
                        <div class="gb-panel">
                            <div class="gb-panel-head">
                                <h4>Choose Packaging</h4>
                                <p>Select the packaging presentation for your gift bundle.</p>
                            </div>
                            <div class="gb-packaging-grid" role="radiogroup" aria-label="Choose gift packaging">
                                <button type="button" class="gb-option-card" role="radio" aria-checked="false" aria-pressed="false" data-packaging="Hard Box">
                                    <span class="gb-option-top">
                                        <span class="gb-option-icon" aria-hidden="true"><i class="fa-solid fa-box"></i></span>
                                        <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    </span>
                                    <strong>Hard Box</strong>
                                    <small>Structured rigid keepsake box</small>
                                </button>

                                <button type="button" class="gb-option-card" role="radio" aria-checked="false" aria-pressed="false" data-packaging="Corrugated Box">
                                    <span class="gb-option-top">
                                        <span class="gb-option-icon" aria-hidden="true"><i class="fa-solid fa-boxes-packing"></i></span>
                                        <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    </span>
                                    <strong>Corrugated Box</strong>
                                    <small>Sturdy protective mailer box</small>
                                </button>

                                <button type="button" class="gb-option-card" role="radio" aria-checked="false" aria-pressed="false" data-packaging="Pouch">
                                    <span class="gb-option-top">
                                        <span class="gb-option-icon" aria-hidden="true"><i class="fa-solid fa-bag-shopping"></i></span>
                                        <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    </span>
                                    <strong>Pouch</strong>
                                    <small>Reusable soft gift pouch</small>
                                </button>

                                <button type="button" class="gb-option-card gb-no-packaging" role="radio" aria-checked="false" aria-pressed="false" data-packaging="No Packaging">
                                    <span class="gb-option-top">
                                        <span class="gb-option-icon" aria-hidden="true"><i class="fa-solid fa-ban"></i></span>
                                        <span class="gb-radio-dot" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                    </span>
                                    <strong>No Packaging</strong>
                                    <small>Items only, no gift packaging</small>
                                </button>
                            </div>
                        </div>

                        <!-- C. ADDITIONAL GIFT OPTIONS -->
                        <div class="gb-panel">
                            <div class="gb-panel-head">
                                <h4>Additional Gift Options</h4>
                                <p>Add finishing touches to make unboxing memorable.</p>
                            </div>
                            <div class="gb-addons-grid">
                                <label class="gb-addon-card" for="giftOptGreetingCard">
                                    <input type="checkbox" id="giftOptGreetingCard" class="gb-sr-checkbox">
                                    <span class="gb-addon-icon" aria-hidden="true"><i class="fa-solid fa-envelope-open-text"></i></span>
                                    <span class="gb-addon-copy">
                                        <strong>Include a greeting card</strong>
                                        <small>Custom printed card with your personal note</small>
                                    </span>
                                    <span class="gb-addon-toggle" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </label>

                                <label class="gb-addon-card" for="giftOptRibbon">
                                    <input type="checkbox" id="giftOptRibbon" class="gb-sr-checkbox">
                                    <span class="gb-addon-icon" aria-hidden="true"><i class="fa-solid fa-ribbon"></i></span>
                                    <span class="gb-addon-copy">
                                        <strong>Include a ribbon</strong>
                                        <small>Classic satin ribbon wrap around your gift</small>
                                    </span>
                                    <span class="gb-addon-toggle" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
                                </label>
                            </div>
                        </div>

                        <!-- D. REFERENCE ATTACHMENTS -->
                        <div class="gb-panel">
                            <div class="gb-panel-head">
                                <h4>Reference Attachments <span class="gb-optional">(Optional)</span></h4>
                                <p>Upload inspiration pegs, company logos, or design references (PNG, JPG, JPEG, PDF — up to 10MB each).</p>
                            </div>
                            <div class="gb-dropzone" id="giftAttachmentDropzone">
                                <input id="giftAttachments" class="gift-file-input" type="file" accept=".png,.jpg,.jpeg,.pdf" multiple>
                                <label class="gb-dropzone-label" for="giftAttachments">
                                    <span class="gb-dropzone-icon" aria-hidden="true"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                    <strong>Click to upload or drag &amp; drop files here</strong>
                                    <span>Supports PNG, JPG, JPEG, and PDF files</span>
                                </label>
                            </div>
                            <p class="gift-builder-error" id="giftAttachmentError" role="alert"></p>
                            <div class="gb-attachment-list" id="giftAttachmentList" aria-live="polite"></div>
                        </div>

                        <!-- E. SPECIAL INSTRUCTIONS -->
                        <div class="gb-panel">
                            <div class="gb-panel-head">
                                <h4>Special Instructions <span class="gb-optional">(Optional)</span></h4>
                                <p>Share color palettes, delivery address notes, or any extra requests.</p>
                            </div>
                            <div class="gift-field gb-field-full">
                                <label for="giftInstructions" class="gb-sr-only">Special Instructions</label>
                                <textarea id="giftInstructions" rows="4" placeholder="Share colors, delivery instructions, preferred layout, or anything else that will help us make it special."></textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- STEP 4: FINAL REVIEW & SEND -->
                <section class="gift-builder-step" data-gift-step="4" hidden>
                    <div class="gb-step-head">
                        <h3>Check your gift request</h3>
                        <p class="gift-builder-help">Ready to make someone's day with your selection, and let us take care of the details.</p>
                    </div>

                    <div class="gb-review-stack">
                        <!-- 1. CUSTOMER INFORMATION (Full Width) -->
                        <div class="gb-review-card">
                            <div class="gb-review-card-head">
                                <h4>Customer Information</h4>
                                <button type="button" class="gb-review-link" data-jump-step="1" id="giftEditCustomerBtn">Edit</button>
                            </div>
                            <div class="gb-review-info-grid" id="giftReviewCustomerReadonly">
                                <div class="gb-info-item">
                                    <span class="gb-info-label">NAME</span>
                                    <strong class="gb-info-value" id="giftReviewName">—</strong>
                                </div>
                                <div class="gb-info-item">
                                    <span class="gb-info-label">EMAIL</span>
                                    <strong class="gb-info-value" id="giftReviewEmail">—</strong>
                                </div>
                                <div class="gb-info-item" id="giftReviewMobileWrap" hidden>
                                    <span class="gb-info-label">MOBILE NUMBER</span>
                                    <strong class="gb-info-value" id="giftReviewMobile">—</strong>
                                </div>
                            </div>

                            <!-- Fallback for Ready-Made flow if contact info wasn't entered yet -->
                            <div class="gb-ready-contact-inline" id="giftReviewCustomerInputs" hidden>
                                <p class="gb-inline-note">Enter your contact details so our team can send your quote and confirmation.</p>
                                <div class="gift-builder-fields">
                                    <div class="gift-field">
                                        <label for="giftReviewNameInput">Name <span class="gb-required">*</span></label>
                                        <input id="giftReviewNameInput" type="text" placeholder="e.g. Juan Dela Cruz">
                                    </div>
                                    <div class="gift-field">
                                        <label for="giftReviewEmailInput">Email <span class="gb-required">*</span></label>
                                        <input id="giftReviewEmailInput" type="email" placeholder="you@example.com">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. MIDDLE ROW: SELECTED PRODUCTS & BUDGET SUMMARY (2 Columns Side-by-Side) -->
                        <div class="gb-review-middle-row">
                            <!-- Left: Selected Products -->
                            <div class="gb-review-card gb-review-products-card">
                                <div class="gb-review-card-head">
                                    <h4>Selected Products</h4>
                                    <button type="button" class="gb-review-link" id="giftEditItemsBtn">Edit Items</button>
                                </div>
                                <div class="gb-review-product-list" id="giftReviewProductList"></div>
                                <button type="button" class="gb-see-more-btn" id="giftSeeMoreProductsBtn" hidden>
                                    <span id="giftSeeMoreText">See more</span>
                                    <i class="fa-solid fa-chevron-down" id="giftSeeMoreIcon" aria-hidden="true"></i>
                                </button>
                            </div>

                            <!-- Right: Budget & Summary -->
                            <div class="gb-review-card gb-review-summary-card">
                                <div class="gb-review-card-head">
                                    <h4>Budget &amp; Summary</h4>
                                </div>

                                <div class="gb-summary-list">
                                    <div class="gb-summary-item" id="giftSummaryBudgetRow">
                                        <span class="gb-summary-label" id="giftSummaryBudgetLabel">Selected Budget</span>
                                        <div class="gb-summary-budget-group">
                                            <strong class="gb-summary-budget-tier" id="giftReviewBudget">Custom Inquiry</strong>
                                            <span class="gb-summary-collection-name" id="giftReviewCollection"></span>
                                        </div>
                                    </div>

                                    <div class="gb-summary-divider"></div>

                                    <div class="gb-summary-item">
                                        <span class="gb-summary-label" id="giftSummaryItemCountLabel">Items per Set</span>
                                        <strong class="gb-summary-item-val" id="giftReviewItemCount">0 items</strong>
                                    </div>

                                    <div class="gb-summary-item gb-summary-qty-item" id="giftSummaryQtyRow">
                                        <label for="giftQuantity" class="gb-summary-label">Number of Gift Sets</label>
                                        <div class="gb-stepper-pill">
                                            <button type="button" class="gb-stepper-btn" id="giftSetQtyDec" aria-label="Decrease quantity">
                                                <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                            </button>
                                            <input id="giftQuantity" type="number" min="1" max="9999" step="1" value="1" required aria-label="Number of gift sets">
                                            <button type="button" class="gb-stepper-btn" id="giftSetQtyInc" aria-label="Increase quantity">
                                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="gb-summary-item">
                                        <span class="gb-summary-label">Product Subtotal</span>
                                        <strong class="gb-summary-item-val" id="giftReviewSubtotal">Custom Quote</strong>
                                    </div>

                                    <div class="gb-summary-item">
                                        <span class="gb-summary-label">Packaging &amp; Add-ons</span>
                                        <strong class="gb-summary-item-val" id="giftReviewPackagingCost">Included in quote</strong>
                                    </div>

                                    <div class="gb-summary-divider is-total-divider"></div>

                                    <div class="gb-summary-item gb-summary-total-item">
                                        <span class="gb-summary-total-label">Estimated Total</span>
                                        <strong class="gb-summary-total-val" id="giftReviewEstimatedTotal">Quote on Request</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. GIFT CUSTOMIZATION (Full Width) -->
                        <div class="gb-review-card">
                            <div class="gb-review-card-head">
                                <h4>Gift Customization</h4>
                                <button type="button" class="gb-review-link" data-jump-step="3">Edit Personalization</button>
                            </div>

                            <div class="gb-review-custom-top-grid">
                                <div class="gb-info-item">
                                    <span class="gb-info-label">NAMES TO INCLUDE</span>
                                    <strong class="gb-info-value" id="giftReviewPersonalNames">None provided</strong>
                                </div>
                                <div class="gb-info-item">
                                    <span class="gb-info-label">CUSTOM DESIGN / BRANDING</span>
                                    <strong class="gb-info-value" id="giftReviewPersonalDesign">None provided</strong>
                                </div>
                                <div class="gb-info-item">
                                    <span class="gb-info-label">ADDITIONAL GIFT OPTIONS</span>
                                    <strong class="gb-info-value" id="giftReviewAddons">None selected</strong>
                                </div>
                            </div>

                            <div class="gb-review-custom-grid gb-review-mid-grid">
                                <div class="gb-info-item">
                                    <span class="gb-info-label">SELECTED PACKAGING</span>
                                    <strong class="gb-info-value" id="giftReviewPackaging">Not specified</strong>
                                </div>
                                <div class="gb-info-item">
                                    <span class="gb-info-label">UPLOADED REFERENCE FILES</span>
                                    <div class="gb-info-value gb-files-value" id="giftReviewAttachments">No reference files uploaded.</div>
                                </div>
                            </div>

                            <div class="gb-summary-divider"></div>

                            <div class="gb-review-custom-grid gb-review-lower-grid">
                                <div class="gb-info-item" data-review-text-field="personalMessage">
                                    <span class="gb-info-label">PERSONAL MESSAGE</span>
                                    <p class="gb-info-value gb-review-text-clamped" id="giftReviewPersonalMessage">None provided</p>
                                    <div class="gb-review-text-actions" data-text-actions>
                                        <button type="button" class="gb-outline-navy-btn" data-text-toggle hidden>See more</button>
                                        <button type="button" class="gb-outline-navy-btn" data-text-edit>Add Text</button>
                                    </div>
                                    <div class="gb-review-inline-editor" data-text-editor hidden>
                                        <textarea rows="3" placeholder="Write a message to be printed on your gift items or greeting card..." aria-label="Personal message"></textarea>
                                        <div class="gb-inline-editor-actions">
                                            <button type="button" class="gb-outline-navy-btn" data-editor-cancel>Cancel</button>
                                            <button type="button" class="gb-solid-navy-btn" data-editor-save>Save</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="gb-info-item" data-review-text-field="instructions">
                                    <span class="gb-info-label">SPECIAL INSTRUCTIONS</span>
                                    <p class="gb-info-value gb-review-text-clamped" id="giftReviewInstructions">None provided</p>
                                    <div class="gb-review-text-actions" data-text-actions>
                                        <button type="button" class="gb-outline-navy-btn" data-text-toggle hidden>See more</button>
                                        <button type="button" class="gb-outline-navy-btn" data-text-edit>Add Text</button>
                                    </div>
                                    <div class="gb-review-inline-editor" data-text-editor hidden>
                                        <textarea rows="3" placeholder="Share colors, delivery instructions, preferred layout, or anything else that will help us make it special." aria-label="Special instructions"></textarea>
                                        <div class="gb-inline-editor-actions">
                                            <button type="button" class="gb-outline-navy-btn" data-editor-cancel>Cancel</button>
                                            <button type="button" class="gb-solid-navy-btn" data-editor-save>Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. NAVY BOTTOM BANNER: READY TO MAKE SOMEONE'S DAY? (Full Width) -->
                        <div class="gb-review-banner">
                            <div class="gb-banner-copy">
                                <h4>Ready to make someone's day?</h4>
                                <p>Send us your selections and let us take care of the details.</p>
                            </div>
                            <div class="gb-banner-action">
                                <button type="submit" class="gb-banner-submit-btn" id="giftSubmitBtn">
                                    <span>SEND MY GIFT REQUEST</span>
                                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="gb-submit-feedback" id="giftSubmitStatus" role="status" aria-live="polite" hidden></div>
                    </div>
                </section>

            </div>

            <footer class="gift-builder-actions">
                <button type="button" class="gift-back-button" data-previous-step hidden>
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back
                </button>
                <button type="button" class="gift-next-button" data-next-step="2">
                    Continue <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
                <button type="button" class="gift-next-button" data-next-step="3" hidden>
                    Continue <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
                <button type="button" class="gift-next-button" data-next-step="4" hidden>
                    Review Request <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </footer>
        </form>
    </div>
</section>
