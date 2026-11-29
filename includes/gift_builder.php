<section class="gift-builder-section" id="gift-builder" aria-labelledby="gift-builder-title" hidden>
    <header class="gift-builder-header">
        <span class="gift-builder-eyebrow">A thoughtful gift, made yours</span>
        <h2 id="gift-builder-title" tabindex="-1">Build your own gift</h2>
        <div class="gift-builder-progress" aria-label="Gift builder progress">
            <span class="is-current" data-progress-step="1">1. Your details</span>
            <span data-progress-step="2">2. Choose items</span>
            <span data-progress-step="3">3. Instructions</span>
            <span data-progress-step="4">4. Review</span>
        </div>
    </header>

    <form id="giftBuilderForm" novalidate>
        <div class="gift-builder-content">
            <section class="gift-builder-step" data-gift-step="1">
                <p class="gift-builder-kicker">Step 1 of 3</p>
                <h3>Let's start with the basics</h3>
                <div class="gift-builder-fields">
                    <label class="gift-field">
                        <span>Name</span>
                        <input id="giftName" type="text" autocomplete="name" placeholder="Your name" required>
                    </label>
                    <label class="gift-field">
                        <span>Email</span>
                        <input id="giftEmail" type="email" autocomplete="email" placeholder="you@example.com" required>
                    </label>
                </div>
                <div class="gift-budget-block">
                    <h1>Little Joys</h1>
                    <p>Choose a budget range to guide your gift request.</p>
                    <div class="gift-budget-options" role="group" aria-label="Gift budget">
                        <button type="button" class="gift-budget-option" data-budget="Below 300" aria-pressed="false">Below 300</button>
                        <button type="button" class="gift-budget-option" data-budget="300–500" aria-pressed="false">300–500</button>
                        <button type="button" class="gift-budget-option" data-budget="500–1,000" aria-pressed="false">500–1,000</button>
                        <button type="button" class="gift-budget-option" data-budget="Above 1,000" aria-pressed="false">Above 1,000</button>
                    </div>
                </div>
                <p class="gift-builder-error" id="giftStepOneError" role="alert"></p>
            </section>

            <section class="gift-builder-step" data-gift-step="2" hidden>
                <p class="gift-builder-kicker">Step 2 of 3</p>
                <h3>Pick the pieces you'd love to include</h3>
                <p class="gift-builder-help">Choose one or more items. Your budget is a guide; it won't filter the options.</p>
                <div class="gift-category-filters" role="group" aria-label="Filter by item category">
                    <button type="button" class="gift-category-filter is-active" data-category-filter="All" aria-pressed="true">All</button>
                    <button type="button" class="gift-category-filter" data-category-filter="Wearable" aria-pressed="false">Wearable</button>
                    <button type="button" class="gift-category-filter" data-category-filter="Essential" aria-pressed="false">Essential</button>
                    <button type="button" class="gift-category-filter" data-category-filter="Everyday" aria-pressed="false">Everyday</button>
                </div>
                <div class="gift-item-grid">
                    <button type="button" class="gift-item-choice" data-item="Canvas tote" data-category="Wearable" aria-pressed="false"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><span>Canvas tote</span><small>Wearable</small></button>
                    <button type="button" class="gift-item-choice" data-item="Classic cap" data-category="Wearable" aria-pressed="false"><i class="fa-solid fa-hat-cowboy" aria-hidden="true"></i><span>Classic cap</span><small>Wearable</small></button>
                    <button type="button" class="gift-item-choice" data-item="Custom T-shirt" data-category="Wearable" aria-pressed="false"><i class="fa-solid fa-shirt" aria-hidden="true"></i><span>Custom T-shirt</span><small>Wearable</small></button>
                    <button type="button" class="gift-item-choice" data-item="Travel tumbler" data-category="Essential" aria-pressed="false"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i><span>Travel tumbler</span><small>Essential</small></button>
                    <button type="button" class="gift-item-choice" data-item="Ceramic mug" data-category="Essential" aria-pressed="false"><i class="fa-solid fa-mug-saucer" aria-hidden="true"></i><span>Ceramic mug</span><small>Essential</small></button>
                    <button type="button" class="gift-item-choice" data-item="Notebook and pen" data-category="Essential" aria-pressed="false"><i class="fa-solid fa-book" aria-hidden="true"></i><span>Notebook and pen</span><small>Essential</small></button>
                    <button type="button" class="gift-item-choice" data-item="Keepsake pouch" data-category="Everyday" aria-pressed="false"><i class="fa-solid fa-wallet" aria-hidden="true"></i><span>Keepsake pouch</span><small>Everyday</small></button>
                    <button type="button" class="gift-item-choice" data-item="Desk accessory" data-category="Everyday" aria-pressed="false"><i class="fa-solid fa-pen-ruler" aria-hidden="true"></i><span>Desk accessory</span><small>Everyday</small></button>
                </div>
                <p class="gift-builder-error" id="giftStepTwoError" role="alert"></p>
            </section>

            <section class="gift-builder-step" data-gift-step="3" hidden>
                <p class="gift-builder-kicker">Step 3 of 3</p>
                <h3>Anything else we should know?</h3>
                <label class="gift-field">
                    <span>Special Instructions</span>
                    <textarea id="giftInstructions" rows="5" placeholder="Share colors, personalization ideas, or anything else that will help us make it special."></textarea>
                </label>
            </section>

            <section class="gift-builder-step" data-gift-step="4" hidden>
                <p class="gift-builder-kicker">Final review</p>
                <h3>Check your gift request</h3>
                <p class="gift-builder-help">Ready to make someone's day with your selection, and let us take care of the details.</p>
                <div class="gift-review-summary">
                    <div><span>Name</span><strong id="giftReviewName"></strong></div>
                    <div><span>Email</span><strong id="giftReviewEmail"></strong></div>
                    <div><span>Budget</span><strong id="giftReviewBudget"></strong></div>
                    <div><span>Selected items</span><strong id="giftReviewItems"></strong></div>
                </div>
                <label class="gift-field gift-quantity-field">
                    <span>Quantity</span>
                    <input id="giftQuantity" type="number" min="1" step="1" value="1" required>
                </label>
                <label class="gift-field gift-review-instructions">
                    <span>Special Instructions</span>
                    <textarea id="giftReviewInstructions" rows="4" placeholder="Add any details you’d like us to know."></textarea>
                </label>
                <div class="gift-field gift-review-attachments">
                    <span>Attach a reference (optional)</span>
                    <label class="gift-file-label" for="giftAttachments"><i class="fa-solid fa-paperclip" aria-hidden="true"></i><span id="giftFileNames">Add images or a PDF</span></label>
                    <input id="giftAttachments" class="gift-file-input" type="file" accept=".png,.jpg,.jpeg,.pdf" multiple>
                </div>
                <p class="gift-builder-error gift-submit-status" id="giftSubmitStatus" role="status" aria-live="polite"></p>
            </section>
        </div>

        <footer class="gift-builder-actions">
            <button type="button" class="gift-back-button" data-previous-step hidden>Back</button>
            <button type="button" class="gift-next-button" data-next-step="2">Continue <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            <button type="button" class="gift-next-button" data-next-step="3" hidden>Continue <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            <button type="button" class="gift-next-button" data-next-step="4" hidden>Review request <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            <button type="submit" class="gift-next-button gift-submit-button" hidden>Send my gift request <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>
        </footer>
    </form>
</section>
