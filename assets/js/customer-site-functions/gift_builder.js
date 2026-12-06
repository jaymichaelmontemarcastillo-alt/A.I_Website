document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("giftBuilderForm");
  const intro = document.getElementById("bundle-intro");
  const heroSection = document.getElementById("bundle-hero");
  const entrySection = document.getElementById("bundle-entry-options");
  const entryHeading = document.getElementById("bundle-entry-heading");
  const builder = document.getElementById("gift-builder");
  const startButton = document.getElementById("startGiftBuilder");
  const entryModeButtons = Array.from(document.querySelectorAll("[data-start-mode]"));
  const backToIntroBtn = document.getElementById("backToIntroBtn");
  const builderTitle = document.getElementById("gift-builder-title");

  const stepOneNavLabel = document.getElementById("giftStepOneNavLabel");
  const stepTwoNavLabel = document.getElementById("giftStepTwoNavLabel");
  const stepOneTitle = document.getElementById("giftStepOneTitle");
  const stepOneHelp = document.getElementById("giftStepOneHelp");
  const stepOneContactFields = document.getElementById("giftStepOneContactFields");
  const mobileWrap = document.getElementById("giftMobileWrap");
  const mobileInput = document.getElementById("giftMobile");
  const budgetSection = document.getElementById("giftBudgetSection");

  const stepTwoTitle = document.getElementById("giftStepTwoTitle");
  const stepTwoHelp = document.getElementById("giftStepTwoHelp");
  const customCatalogWrap = document.getElementById("giftCustomCatalogWrap");
  const customProductGrid = document.getElementById("giftProductGrid");
  const readyCatalogWrap = document.getElementById("giftReadyCatalogWrap");

  const steps = Array.from(document.querySelectorAll("[data-gift-step]"));
  const progressSteps = Array.from(document.querySelectorAll("[data-progress-step]"));
  const progressFill = document.getElementById("giftProgressFill");
  const mobileStepSummary = document.getElementById("giftMobileStepSummary");

  const previousButton = document.querySelector("[data-previous-step]");
  const nextButtons = Array.from(document.querySelectorAll("[data-next-step]"));
  const submitButton = document.getElementById("giftSubmitBtn");
  const submitStatus = document.getElementById("giftSubmitStatus");

  const nameInput = document.getElementById("giftName");
  const emailInput = document.getElementById("giftEmail");

  const reviewCustomerReadonly = document.getElementById("giftReviewCustomerReadonly");
  const reviewMobileWrap = document.getElementById("giftReviewMobileWrap");
  const reviewCustomerInputs = document.getElementById("giftReviewCustomerInputs");
  const reviewNameInput = document.getElementById("giftReviewNameInput");
  const reviewEmailInput = document.getElementById("giftReviewEmailInput");
  const editCustomerBtn = document.getElementById("giftEditCustomerBtn");
  const editItemsBtn = document.getElementById("giftEditItemsBtn");

  const budgetButtons = Array.from(document.querySelectorAll(".gift-budget-option"));
  const categoryFilterButtons = Array.from(document.querySelectorAll("[data-category-filter]"));
  const productSearchInput = document.getElementById("giftProductSearch");
  const productCards = Array.from(document.querySelectorAll(".gift-product-card"));
  const customProductCards = productCards.filter((card) => card.dataset.readyItem !== "true");
  const readyProductCards = productCards.filter((card) => card.dataset.readyItem === "true");
  const catalogEmptyEl = document.getElementById("giftCatalogEmpty");
  const resetFilterBtn = document.getElementById("giftResetFilterBtn");
  const selectedSummaryText = document.getElementById("giftSelectedSummaryText");
  const selectedChipsContainer = document.getElementById("giftSelectedChips");

  const personalNamesInput = document.getElementById("giftPersonalNames");
  const personalDesignInput = document.getElementById("giftPersonalDesign");
  const personalMessageInput = document.getElementById("giftPersonalMessage");
  const packagingButtons = Array.from(document.querySelectorAll("[data-packaging]"));
  const greetingCardCheckbox = document.getElementById("giftOptGreetingCard");
  const ribbonCheckbox = document.getElementById("giftOptRibbon");
  const instructionsInput = document.getElementById("giftInstructions");

  const dropzone = document.getElementById("giftAttachmentDropzone");
  const fileInput = document.getElementById("giftAttachments");
  const attachmentErrorEl = document.getElementById("giftAttachmentError");
  const attachmentListEl = document.getElementById("giftAttachmentList");

  const setQtyInput = document.getElementById("giftQuantity");
  const setQtyDecBtn = document.getElementById("giftSetQtyDec");
  const setQtyIncBtn = document.getElementById("giftSetQtyInc");

  if (!form || !intro || !builder || !startButton) return;

  const ALLOWED_EXTENSIONS = ["png", "jpg", "jpeg", "pdf"];
  const ALLOWED_MIME_TYPES = ["image/png", "image/jpeg", "application/pdf"];
  const MAX_FILE_SIZE_BYTES = 10 * 1024 * 1024; // 10MB per file
  const STEP_TITLES = {
    custom: {
      1: "Step 1 of 4 — Your Details & Budget",
      2: "Step 2 of 4 — Build Your Gift",
      3: "Step 3 of 4 — Make It Personal",
      4: "Step 4 of 4 — Review & Send",
    },
    "ready-made": {
      1: "Step 1 of 4 — Your Details",
      2: "Step 2 of 4 — Ready-Made Gifts",
      3: "Step 3 of 4 — Make It Personal",
      4: "Step 4 of 4 — Review & Send",
    },
  };

  const STORAGE_KEY = "ai_gift_builder_progress_v1";
  const IDB_DB_NAME = "ai_gift_builder_attachments_v1";
  const IDB_STORE_NAME = "attachments";

  let activeScreen = "hero"; // "hero" | "entry" | "builder"
  let flowMode = "custom"; // "custom" | "ready-made"
  let currentView = 1; // 1 | 2 | 3 | 4
  let highestReachedStep = 1;
  let highestReachedByMode = { custom: 1, "ready-made": 1 };
  let activeCategory = "All";
  let searchQuery = "";
  let isRestoringState = false;
  let hasSubmittedSuccessfully = false;
  let idbWriteQueue = Promise.resolve();

  let selectedBudget = { range: "", collection: "" };
  let selectedPackaging = "";
  const selectedCustomItems = new Map();
  const selectedReadyItems = new Map();
  const uploadedFiles = [];

  const getActiveSelectedMap = () =>
    flowMode === "ready-made" ? selectedReadyItems : selectedCustomItems;

  const formatPeso = (amount) =>
    "₱" +
    Number(amount || 0).toLocaleString("en-PH", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });

  const openAttachmentsDB = () =>
    new Promise((resolve, reject) => {
      if (typeof indexedDB === "undefined") {
        reject(new Error("IndexedDB unavailable"));
        return;
      }
      const req = indexedDB.open(IDB_DB_NAME, 1);
      req.onupgradeneeded = () => {
        const db = req.result;
        if (!db.objectStoreNames.contains(IDB_STORE_NAME)) {
          db.createObjectStore(IDB_STORE_NAME, { keyPath: "id" });
        }
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error);
    });

  const saveAttachmentsToDB = () => {
    if (isRestoringState || hasSubmittedSuccessfully) return;
    const snapshot = uploadedFiles.map((item) => ({
      id: item.id,
      name: item.name,
      size: item.size,
      type: item.type,
      isImage: item.isImage,
      file: item.file,
    }));

    idbWriteQueue = idbWriteQueue
      .then(async () => {
        const db = await openAttachmentsDB();
        await new Promise((resolve, reject) => {
          const tx = db.transaction(IDB_STORE_NAME, "readwrite");
          const store = tx.objectStore(IDB_STORE_NAME);
          store.clear();
          snapshot.forEach((record) => store.put(record));
          tx.oncomplete = resolve;
          tx.onerror = () => reject(tx.error);
        });
        db.close();
      })
      .catch(() => {});
  };

  const clearAttachmentsFromDB = () => {
    idbWriteQueue = idbWriteQueue
      .then(async () => {
        const db = await openAttachmentsDB();
        await new Promise((resolve, reject) => {
          const tx = db.transaction(IDB_STORE_NAME, "readwrite");
          tx.objectStore(IDB_STORE_NAME).clear();
          tx.oncomplete = resolve;
          tx.onerror = () => reject(tx.error);
        });
        db.close();
      })
      .catch(() => {});
  };

  const loadAttachmentsFromDB = async () => {
    try {
      const db = await openAttachmentsDB();
      const records = await new Promise((resolve, reject) => {
        const tx = db.transaction(IDB_STORE_NAME, "readonly");
        const req = tx.objectStore(IDB_STORE_NAME).getAll();
        req.onsuccess = () => resolve(req.result || []);
        req.onerror = () => reject(req.error);
      });
      db.close();

      if (!records.length) return;
      let restoredAny = false;
      records.forEach((rec) => {
        if (!rec || !rec.file) return;
        const duplicate = uploadedFiles.some(
          (existing) => existing.name === rec.name && existing.size === rec.size
        );
        if (duplicate) return;
        const previewUrl = rec.isImage ? URL.createObjectURL(rec.file) : null;
        uploadedFiles.push({
          id: rec.id || `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
          file: rec.file,
          name: rec.name,
          size: rec.size,
          type: rec.type || rec.file.type || "",
          isImage: Boolean(rec.isImage),
          previewUrl,
        });
        restoredAny = true;
      });

      if (restoredAny) {
        renderAttachmentPreviews();
      }
    } catch {
      // Ignore storage errors cleanly
    }
  };

  const saveProgress = () => {
    if (isRestoringState || hasSubmittedSuccessfully) return;
    try {
      const payload = {
        screen: activeScreen,
        flowMode,
        currentView,
        highestReachedStep,
        activeCategory,
        searchQuery,
        name: nameInput ? nameInput.value : "",
        email: emailInput ? emailInput.value : "",
        mobile: mobileInput ? mobileInput.value : "",
        selectedBudget,
        selectedItems: Array.from(selectedCustomItems.values()).map((item) => ({
          id: item.id,
          quantity: item.quantity,
        })),
        selectedReadyItems: Array.from(selectedReadyItems.values()).map((item) => ({
          id: item.id,
          quantity: item.quantity,
        })),
        highestReachedByMode,
        personalNames: personalNamesInput ? personalNamesInput.value : "",
        personalDesign: personalDesignInput ? personalDesignInput.value : "",
        personalMessage: personalMessageInput ? personalMessageInput.value : "",
        selectedPackaging,
        optGreetingCard: Boolean(greetingCardCheckbox && greetingCardCheckbox.checked),
        optRibbon: Boolean(ribbonCheckbox && ribbonCheckbox.checked),
        instructions: instructionsInput ? instructionsInput.value : "",
        setQuantity: setQtyInput ? Math.max(1, parseInt(setQtyInput.value, 10) || 1) : 1,
        updatedAt: Date.now(),
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
    } catch {
      // Ignore quota or storage restriction errors
    }
  };

  const clearProgress = () => {
    try {
      localStorage.removeItem(STORAGE_KEY);
    } catch {
      // Ignore
    }
    clearAttachmentsFromDB();
  };

  const escapeHtml = (value) =>
    String(value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");

  const formatFileSize = (bytes) => {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
  };

  const animateSection = (el) => {
    if (!el) return;
    el.classList.remove("is-entering");
    void el.offsetWidth;
    el.classList.add("is-entering");
  };

  const applyFlowModeUI = (mode) => {
    const isReady = mode === "ready-made";

    if (builderTitle) {
      builderTitle.textContent = isReady ? "Shop ready-made gifts" : "Build your own gift";
    }
    if (stepOneNavLabel) {
      stepOneNavLabel.textContent = isReady ? "Your Details" : "Your Details & Budget";
    }
    if (stepTwoNavLabel) {
      stepTwoNavLabel.textContent = isReady ? "Ready-Made Gifts" : "Build Your Gift";
    }
    if (stepOneTitle) {
      stepOneTitle.textContent = isReady
        ? "Tell us where to send your order"
        : "What's your ideal gift budget?";
    }
    if (stepOneHelp) {
      stepOneHelp.textContent = isReady
        ? "Share your name, email, and mobile number so we can prepare your ready-made gift request."
        : "Set a spending range that feels right, and we'll help you find the perfect gifts within it.";
    }
    if (mobileWrap) mobileWrap.hidden = !isReady;
    if (mobileInput) mobileInput.required = isReady;
    if (stepOneContactFields) stepOneContactFields.classList.toggle("is-three-col", isReady);
    if (budgetSection) budgetSection.hidden = isReady;

    if (stepTwoTitle) {
      stepTwoTitle.textContent = isReady
        ? "Choose your ready-made gifts."
        : "Pick what goes inside.";
    }
    if (stepTwoHelp) {
      stepTwoHelp.textContent = isReady
        ? "Select from our curated gift sets below and adjust the quantity for each set."
        : "Mix and match products, quantities, and gift combinations.";
    }
    if (customCatalogWrap) customCatalogWrap.hidden = isReady;
    if (customProductGrid) customProductGrid.hidden = isReady;
    if (readyCatalogWrap) readyCatalogWrap.hidden = !isReady;
    if (catalogEmptyEl && isReady) catalogEmptyEl.hidden = true;

    if (reviewMobileWrap) reviewMobileWrap.hidden = !isReady;
    if (reviewCustomerReadonly) reviewCustomerReadonly.classList.toggle("is-three-col", isReady);
    const summaryQtyRow = document.getElementById("giftSummaryQtyRow");
    if (summaryQtyRow) summaryQtyRow.hidden = isReady;
  };

  const openBuilder = (mode, targetView) => {
    activeScreen = "builder";
    flowMode = mode;
    intro.hidden = true;
    builder.hidden = false;

    applyFlowModeUI(mode);
    highestReachedStep = highestReachedByMode[mode] || 1;
    syncSelectedTray();
    setView(targetView, true);
    window.scrollTo({ top: 0, behavior: "smooth" });
    builderTitle.focus({ preventScroll: true });
    saveProgress();
  };

  const showEntryOptions = () => {
    activeScreen = "entry";
    builder.hidden = true;
    intro.hidden = false;
    if (heroSection) heroSection.hidden = true;
    if (entrySection) {
      entrySection.hidden = false;
      animateSection(entrySection);
    }
    window.scrollTo({ top: 0, behavior: "smooth" });
    if (entryHeading) {
      entryHeading.setAttribute("tabindex", "-1");
      entryHeading.focus({ preventScroll: true });
    }
    saveProgress();
  };

  if (startButton) {
    startButton.addEventListener("click", showEntryOptions);
  }

  entryModeButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      if (btn.disabled) {
        e.preventDefault();
        return;
      }
      const mode = btn.dataset.startMode === "ready-made" ? "ready-made" : "custom";
      openBuilder(mode, 1);
    });
  });

  if (backToIntroBtn) {
    backToIntroBtn.addEventListener("click", showEntryOptions);
  }

  const updateProgressUI = (view) => {
    const numericStep = Number(view) || 1;
    if (numericStep > highestReachedStep) {
      highestReachedStep = numericStep;
    }
    highestReachedByMode[flowMode] = Math.max(highestReachedByMode[flowMode] || 1, highestReachedStep);

    const fillPercentages = { 1: "0%", 2: "33.33%", 3: "66.66%", 4: "100%" };
    if (progressFill) {
      progressFill.style.width = fillPercentages[numericStep] || "0%";
    }

    progressSteps.forEach((indicator) => {
      const stepNum = Number(indicator.dataset.progressStep);
      const isCurrent = stepNum === numericStep;
      const isComplete = stepNum < numericStep;

      indicator.classList.toggle("is-current", isCurrent);
      indicator.classList.toggle("is-complete", isComplete);
      indicator.classList.toggle("is-upcoming", !isCurrent && !isComplete);

      if (isCurrent) {
        indicator.setAttribute("aria-current", "step");
      } else {
        indicator.removeAttribute("aria-current");
      }

      const canJump = isComplete || stepNum <= highestReachedStep;
      indicator.disabled = !canJump || isCurrent;
    });

    if (mobileStepSummary) {
      const titles = STEP_TITLES[flowMode] || STEP_TITLES.custom;
      mobileStepSummary.textContent = titles[numericStep] || titles[1];
    }
  };

  const setView = (view, shouldAnimate = true) => {
    const stepNum = Math.max(1, Math.min(4, Number(view) || 1));
    currentView = stepNum;

    steps.forEach((section) => {
      const isActive = Number(section.dataset.giftStep) === stepNum;
      section.hidden = !isActive;
      section.classList.toggle("is-entering", false);
      if (isActive && shouldAnimate) animateSection(section);
    });

    updateProgressUI(stepNum);

    // Bottom navigation controls
    const actionsFooter = document.querySelector(".gift-builder-actions");
    if (actionsFooter) actionsFooter.hidden = false;

    previousButton.hidden = stepNum === 1;
    nextButtons.forEach((btn) => {
      btn.hidden = Number(btn.dataset.nextStep) !== stepNum + 1;
    });

    if (stepNum === 2) {
      if (flowMode === "custom") {
        updateBudgetGuideBanner();
        applyCatalogFilters();
      } else if (catalogEmptyEl) {
        catalogEmptyEl.hidden = true;
      }
      syncSelectedTray();
    }

    if (stepNum === 4) {
      updateReview();
      if (submitStatus) {
        submitStatus.hidden = true;
        submitStatus.textContent = "";
        submitStatus.classList.remove("is-success", "is-error");
      }
      if (submitButton) {
        submitButton.disabled = false;
        submitButton.innerHTML =
          'SEND MY GIFT REQUEST <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>';
      }
    }

    if (shouldAnimate && !builder.hidden) {
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    saveProgress();
  };

  progressSteps.forEach((btn) => {
    btn.addEventListener("click", () => {
      if (btn.disabled) return;
      setView(Number(btn.dataset.progressStep));
    });
  });

  // ===== STEP 1 VALIDATION & BUDGET SELECTION =====
  const setFieldError = (inputEl, errorEl, message) => {
    const wrap = inputEl.closest(".gift-field");
    if (wrap) wrap.classList.toggle("is-invalid", Boolean(message));
    if (errorEl) errorEl.textContent = message || "";
  };

  const validateEmailFormat = (val) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
  const validateMobileFormat = (val) => val.replace(/\D/g, "").length >= 7;

  const validateStepOne = () => {
    let valid = true;
    const nameErrorEl = document.getElementById("giftNameError");
    const emailErrorEl = document.getElementById("giftEmailError");
    const mobileErrorEl = document.getElementById("giftMobileError");
    const stepOneErrorEl = document.getElementById("giftStepOneError");

    const nameVal = nameInput.value.trim();
    const emailVal = emailInput.value.trim();
    const mobileVal = mobileInput ? mobileInput.value.trim() : "";

    if (!nameVal) {
      setFieldError(nameInput, nameErrorEl, "Please enter your name.");
      valid = false;
    } else {
      setFieldError(nameInput, nameErrorEl, "");
    }

    if (!emailVal) {
      setFieldError(emailInput, emailErrorEl, "Please enter your email address.");
      valid = false;
    } else if (!validateEmailFormat(emailVal)) {
      setFieldError(emailInput, emailErrorEl, "Please enter a valid email address.");
      valid = false;
    } else {
      setFieldError(emailInput, emailErrorEl, "");
    }

    if (flowMode === "ready-made" && mobileInput) {
      if (!mobileVal) {
        setFieldError(mobileInput, mobileErrorEl, "Please enter your mobile number.");
        valid = false;
      } else if (!validateMobileFormat(mobileVal)) {
        setFieldError(mobileInput, mobileErrorEl, "Please enter a valid mobile number.");
        valid = false;
      } else {
        setFieldError(mobileInput, mobileErrorEl, "");
      }
      if (stepOneErrorEl) stepOneErrorEl.textContent = "";
    } else {
      if (mobileInput) setFieldError(mobileInput, mobileErrorEl, "");
      if (!selectedBudget.range) {
        stepOneErrorEl.textContent = "Please choose one of the five budget ranges to continue.";
        valid = false;
      } else {
        stepOneErrorEl.textContent = "";
      }
    }

    if (!valid) {
      const firstInvalid = form.querySelector(".gift-field.is-invalid input") || stepOneErrorEl;
      if (firstInvalid && typeof firstInvalid.focus === "function") {
        firstInvalid.focus({ preventScroll: false });
      }
    }

    return valid;
  };

  nameInput.addEventListener("input", () => {
    if (nameInput.value.trim()) setFieldError(nameInput, document.getElementById("giftNameError"), "");
    saveProgress();
  });

  emailInput.addEventListener("input", () => {
    const val = emailInput.value.trim();
    if (val && validateEmailFormat(val)) {
      setFieldError(emailInput, document.getElementById("giftEmailError"), "");
    }
    saveProgress();
  });

  if (mobileInput) {
    mobileInput.addEventListener("input", () => {
      const val = mobileInput.value.trim();
      if (val && validateMobileFormat(val)) {
        setFieldError(mobileInput, document.getElementById("giftMobileError"), "");
      }
      saveProgress();
    });
  }

  budgetButtons.forEach((button) => {
    button.addEventListener("click", () => {
      selectedBudget = {
        range: button.dataset.budget || "",
        collection: button.dataset.collection || "",
      };
      budgetButtons.forEach((option) => {
        const isChosen = option === button;
        option.setAttribute("aria-pressed", String(isChosen));
        option.setAttribute("aria-checked", String(isChosen));
      });
      document.getElementById("giftStepOneError").textContent = "";
      saveProgress();
    });
  });

  const updateBudgetGuideBanner = () => {
    const label = document.getElementById("giftBudgetGuideLabel");
    if (!label) return;
    if (selectedBudget.range) {
      label.textContent = `${selectedBudget.range} · ${selectedBudget.collection}`;
    } else {
      label.textContent = "Flexible spending guide";
    }
  };

  // ===== STEP 2: PRODUCT SELECTION, FILTERING & QUANTITIES =====
  const applyCatalogFilters = () => {
    let visibleCount = 0;
    const normalizedQuery = searchQuery.trim().toLowerCase();

    customProductCards.forEach((card) => {
      const cat = card.dataset.category || "";
      const name = (card.dataset.item || "").toLowerCase();
      const catLower = cat.toLowerCase();

      const matchesCat = activeCategory === "All" || cat === activeCategory;
      const matchesSearch =
        !normalizedQuery || name.includes(normalizedQuery) || catLower.includes(normalizedQuery);
      const visible = matchesCat && matchesSearch;

      card.hidden = !visible;
      if (visible) visibleCount++;
    });

    if (catalogEmptyEl) {
      catalogEmptyEl.hidden = flowMode === "ready-made" || visibleCount > 0;
    }
  };

  categoryFilterButtons.forEach((filterBtn) => {
    filterBtn.addEventListener("click", () => {
      activeCategory = filterBtn.dataset.categoryFilter || "All";
      categoryFilterButtons.forEach((btn) => {
        const isActive = btn === filterBtn;
        btn.classList.toggle("is-active", isActive);
        btn.setAttribute("aria-pressed", String(isActive));
      });
      applyCatalogFilters();
      saveProgress();
    });
  });

  if (productSearchInput) {
    productSearchInput.addEventListener("input", () => {
      searchQuery = productSearchInput.value;
      applyCatalogFilters();
      saveProgress();
    });
  }

  if (resetFilterBtn) {
    resetFilterBtn.addEventListener("click", () => {
      searchQuery = "";
      activeCategory = "All";
      if (productSearchInput) productSearchInput.value = "";
      categoryFilterButtons.forEach((btn) => {
        const isAll = btn.dataset.categoryFilter === "All";
        btn.classList.toggle("is-active", isAll);
        btn.setAttribute("aria-pressed", String(isAll));
      });
      applyCatalogFilters();
      saveProgress();
    });
  }

  const syncSelectedTray = () => {
    if (!selectedSummaryText || !selectedChipsContainer) return;

    const activeMap = getActiveSelectedMap();
    const isReady = flowMode === "ready-made";
    const totalItems = activeMap.size;
    let totalPieces = 0;
    let totalAmount = 0;
    activeMap.forEach((item) => {
      totalPieces += item.quantity;
      if (item.price !== null) totalAmount += item.price * item.quantity;
    });

    if (totalItems === 0) {
      selectedSummaryText.textContent = isReady
        ? "No ready-made gift sets selected yet — choose one or more sets below."
        : "No items selected yet — choose one or more products below.";
      selectedChipsContainer.innerHTML = "";
      return;
    }

    selectedSummaryText.textContent = isReady
      ? `${totalItems} gift set${totalItems > 1 ? "s" : ""} selected · ${totalPieces} total box${totalPieces > 1 ? "es" : ""} · Subtotal ${formatPeso(totalAmount)}`
      : `${totalItems} item${totalItems > 1 ? "s" : ""} selected · ${totalPieces} pc${totalPieces > 1 ? "s" : ""} per gift set`;

    selectedChipsContainer.innerHTML = Array.from(activeMap.values())
      .map(
        (item) => `
        <span class="gb-selected-chip">
          <span>${item.quantity}&times; ${escapeHtml(item.name)}</span>
          <button type="button" data-remove-chip="${escapeHtml(item.id)}" aria-label="Remove ${escapeHtml(item.name)}">&times;</button>
        </span>`
      )
      .join("");

    const activeCards = isReady ? readyProductCards : customProductCards;
    selectedChipsContainer.querySelectorAll("[data-remove-chip]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const card = activeCards.find((c) => c.dataset.itemId === btn.dataset.removeChip);
        if (card) deselectProductCard(card);
      });
    });
  };

  const selectProductCard = (card, qty = 1) => {
    const id = card.dataset.itemId;
    const isReadyCard = card.dataset.readyItem === "true";
    const cardMap = isReadyCard ? selectedReadyItems : selectedCustomItems;
    const rawPrice = card.dataset.price ? Number(card.dataset.price) : null;
    const clampedQty = Math.max(1, Math.min(999, Number(qty) || 1));

    cardMap.set(id, {
      id,
      name: card.dataset.item,
      category: card.dataset.category,
      image: card.dataset.image,
      price: Number.isFinite(rawPrice) && rawPrice > 0 ? rawPrice : null,
      quantity: clampedQty,
    });

    card.dataset.selected = "true";
    const trigger = card.querySelector(".gift-product-trigger");
    const addBtn = card.querySelector(".gb-add-btn");
    const stepper = card.querySelector(".gb-qty-stepper");
    const qtyInput = card.querySelector(".gb-qty-input");

    if (trigger) trigger.setAttribute("aria-pressed", "true");
    if (addBtn) addBtn.hidden = true;
    if (stepper) stepper.hidden = false;
    if (qtyInput) qtyInput.value = String(clampedQty);

    const stepTwoErr = document.getElementById("giftStepTwoError");
    if (stepTwoErr) stepTwoErr.textContent = "";
    syncSelectedTray();
    saveProgress();
  };

  const deselectProductCard = (card) => {
    const id = card.dataset.itemId;
    const isReadyCard = card.dataset.readyItem === "true";
    const cardMap = isReadyCard ? selectedReadyItems : selectedCustomItems;
    cardMap.delete(id);
    card.dataset.selected = "false";

    const trigger = card.querySelector(".gift-product-trigger");
    const addBtn = card.querySelector(".gb-add-btn");
    const stepper = card.querySelector(".gb-qty-stepper");

    if (trigger) trigger.setAttribute("aria-pressed", "false");
    if (addBtn) addBtn.hidden = false;
    if (stepper) stepper.hidden = true;

    syncSelectedTray();
    saveProgress();
  };

  productCards.forEach((card) => {
    const trigger = card.querySelector(".gift-product-trigger");
    const addBtn = card.querySelector("[data-toggle-product]");
    const decBtn = card.querySelector('[data-qty-action="dec"]');
    const incBtn = card.querySelector('[data-qty-action="inc"]');
    const qtyInput = card.querySelector(".gb-qty-input");
    const cardMap = card.dataset.readyItem === "true" ? selectedReadyItems : selectedCustomItems;

    const toggleCard = () => {
      if (card.dataset.selected === "true") {
        deselectProductCard(card);
      } else {
        selectProductCard(card, 1);
      }
    };

    if (trigger) trigger.addEventListener("click", toggleCard);
    if (addBtn) addBtn.addEventListener("click", () => selectProductCard(card, 1));

    if (decBtn) {
      decBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        const existing = cardMap.get(card.dataset.itemId);
        if (!existing) return;
        if (existing.quantity <= 1) {
          deselectProductCard(card);
        } else {
          selectProductCard(card, existing.quantity - 1);
        }
      });
    }

    if (incBtn) {
      incBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        const existing = cardMap.get(card.dataset.itemId);
        const nextQty = existing ? existing.quantity + 1 : 1;
        selectProductCard(card, nextQty);
      });
    }

    if (qtyInput) {
      qtyInput.addEventListener("click", (e) => e.stopPropagation());
      qtyInput.addEventListener("change", () => {
        const parsed = parseInt(qtyInput.value, 10);
        if (!Number.isFinite(parsed) || parsed < 1) {
          deselectProductCard(card);
        } else {
          selectProductCard(card, parsed);
        }
      });
    }
  });

  // ===== STEP 3: PACKAGING, ADD-ONS & REFERENCE ATTACHMENTS =====
  [personalNamesInput, personalDesignInput, personalMessageInput, instructionsInput].forEach((el) => {
    if (!el) return;
    el.addEventListener("input", saveProgress);
  });

  packagingButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const value = btn.dataset.packaging || "";
      if (selectedPackaging === value) {
        selectedPackaging = "";
      } else {
        selectedPackaging = value;
      }

      packagingButtons.forEach((option) => {
        const active = option.dataset.packaging === selectedPackaging;
        option.setAttribute("aria-pressed", String(active));
        option.setAttribute("aria-checked", String(active));
      });
      saveProgress();
    });
  });

  const bindAddonCard = (checkbox) => {
    if (!checkbox) return;
    const card = checkbox.closest(".gb-addon-card");
    const sync = () => {
      if (card) card.classList.toggle("is-selected", checkbox.checked);
    };
    checkbox.addEventListener("change", () => {
      sync();
      saveProgress();
    });
    sync();
  };

  bindAddonCard(greetingCardCheckbox);
  bindAddonCard(ribbonCheckbox);

  const renderAttachmentPreviews = () => {
    if (!attachmentListEl) return;
    attachmentListEl.innerHTML = "";

    uploadedFiles.forEach((item) => {
      const card = document.createElement("div");
      card.className = "gb-attachment-item";

      const thumb = document.createElement("div");
      thumb.className = "gb-attachment-thumb";
      if (item.isImage && item.previewUrl) {
        const img = document.createElement("img");
        img.src = item.previewUrl;
        img.alt = item.name;
        thumb.appendChild(img);
      } else {
        thumb.innerHTML = '<i class="fa-solid fa-file-pdf" aria-hidden="true"></i>';
      }

      const meta = document.createElement("div");
      meta.className = "gb-attachment-meta";
      const strong = document.createElement("strong");
      strong.textContent = item.name;
      const small = document.createElement("small");
      small.textContent = formatFileSize(item.size);
      meta.appendChild(strong);
      meta.appendChild(small);

      const removeBtn = document.createElement("button");
      removeBtn.type = "button";
      removeBtn.className = "gb-attachment-remove";
      removeBtn.setAttribute("aria-label", `Remove ${item.name}`);
      removeBtn.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
      removeBtn.addEventListener("click", () => {
        removeAttachment(item.id);
      });

      card.appendChild(thumb);
      card.appendChild(meta);
      card.appendChild(removeBtn);
      attachmentListEl.appendChild(card);
    });

    if (currentView === 4) {
      renderReviewAttachments();
    }
  };

  const removeAttachment = (fileId) => {
    const index = uploadedFiles.findIndex((f) => f.id === fileId);
    if (index === -1) return;
    const [removed] = uploadedFiles.splice(index, 1);
    if (removed && removed.previewUrl) {
      URL.revokeObjectURL(removed.previewUrl);
    }
    renderAttachmentPreviews();
    saveAttachmentsToDB();
  };

  const addFiles = (fileList) => {
    if (!attachmentErrorEl) return;
    attachmentErrorEl.textContent = "";
    const errors = [];

    Array.from(fileList || []).forEach((file) => {
      const ext = (file.name.split(".").pop() || "").toLowerCase();
      const validType =
        ALLOWED_EXTENSIONS.includes(ext) &&
        (!file.type || ALLOWED_MIME_TYPES.includes(file.type));

      if (!validType) {
        errors.push(`"${file.name}" is not supported. Use PNG, JPG, JPEG, or PDF.`);
        return;
      }

      if (file.size > MAX_FILE_SIZE_BYTES) {
        errors.push(`"${file.name}" exceeds the 10MB file size limit.`);
        return;
      }

      const duplicate = uploadedFiles.some(
        (existing) => existing.name === file.name && existing.size === file.size
      );
      if (duplicate) return;

      const isImage = ext !== "pdf";
      const previewUrl = isImage ? URL.createObjectURL(file) : null;
      uploadedFiles.push({
        id: `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
        file,
        name: file.name,
        size: file.size,
        type: file.type,
        isImage,
        previewUrl,
      });
    });

    if (errors.length) {
      attachmentErrorEl.textContent = errors[0];
    }

    renderAttachmentPreviews();
    saveAttachmentsToDB();
  };

  if (fileInput) {
    fileInput.addEventListener("change", (event) => {
      addFiles(event.currentTarget.files);
      event.currentTarget.value = "";
    });
  }

  if (dropzone) {
    ["dragenter", "dragover"].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.add("is-dragover");
      });
    });

    ["dragleave", "drop"].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove("is-dragover");
      });
    });

    dropzone.addEventListener("drop", (e) => {
      if (e.dataTransfer && e.dataTransfer.files) {
        addFiles(e.dataTransfer.files);
      }
    });
  }

  // ===== STEP 4: REVIEW & SUBMIT =====
  const renderReviewAttachments = () => {
    const container = document.getElementById("giftReviewAttachments");
    if (!container) return;
    container.innerHTML = "";

    if (uploadedFiles.length === 0) {
      const p = document.createElement("p");
      p.className = "gb-review-no-files";
      p.textContent = "No reference files uploaded.";
      container.appendChild(p);
      return;
    }

    uploadedFiles.forEach((item) => {
      const card = document.createElement("div");
      card.className = "gb-attachment-item";

      const thumb = document.createElement("div");
      thumb.className = "gb-attachment-thumb";
      if (item.isImage && item.previewUrl) {
        const img = document.createElement("img");
        img.src = item.previewUrl;
        img.alt = item.name;
        thumb.appendChild(img);
      } else {
        thumb.innerHTML = '<i class="fa-solid fa-file-pdf" aria-hidden="true"></i>';
      }

      const meta = document.createElement("div");
      meta.className = "gb-attachment-meta";
      const strong = document.createElement("strong");
      strong.textContent = item.name;
      const small = document.createElement("small");
      small.textContent = formatFileSize(item.size);
      meta.appendChild(strong);
      meta.appendChild(small);

      const removeBtn = document.createElement("button");
      removeBtn.type = "button";
      removeBtn.className = "gb-attachment-remove";
      removeBtn.setAttribute("aria-label", `Remove ${item.name}`);
      removeBtn.innerHTML = '<i class="fa-solid fa-xmark" aria-hidden="true"></i>';
      removeBtn.addEventListener("click", () => removeAttachment(item.id));

      card.appendChild(thumb);
      card.appendChild(meta);
      card.appendChild(removeBtn);
      container.appendChild(card);
    });
  };

  const updateBudgetAndTotals = () => {
    const setQty = Math.max(1, parseInt(setQtyInput.value, 10) || 1);
    const budgetLabelEl = document.getElementById("giftSummaryBudgetLabel");
    const budgetEl = document.getElementById("giftReviewBudget");
    const collectionEl = document.getElementById("giftReviewCollection");
    const itemCountLabelEl = document.getElementById("giftSummaryItemCountLabel");
    const itemCountEl = document.getElementById("giftReviewItemCount");
    const subtotalEl = document.getElementById("giftReviewSubtotal");
    const packagingCostEl = document.getElementById("giftReviewPackagingCost");
    const totalEl = document.getElementById("giftReviewEstimatedTotal");

    const activeMap = getActiveSelectedMap();
    let distinctCount = activeMap.size;
    let totalPiecesPerSet = 0;
    let pricedSubtotal = 0;

    activeMap.forEach((item) => {
      totalPiecesPerSet += item.quantity;
      if (item.price !== null) {
        pricedSubtotal += item.price * item.quantity;
      }
    });

    if (flowMode === "ready-made") {
      if (budgetLabelEl) budgetLabelEl.textContent = "Order Type";
      budgetEl.textContent = "Ready-Made Gift Sets";
      collectionEl.textContent = "Curated Ready-Made Collection";
      if (itemCountLabelEl) itemCountLabelEl.textContent = "Selected Gift Sets";
      itemCountEl.textContent = `${distinctCount} Set${distinctCount === 1 ? "" : "s"} (${totalPiecesPerSet} box${totalPiecesPerSet === 1 ? "" : "es"})`;
      subtotalEl.textContent = formatPeso(pricedSubtotal);
      packagingCostEl.textContent = selectedPackaging || "Included in quote";
      totalEl.textContent = formatPeso(pricedSubtotal);
      return;
    }

    if (budgetLabelEl) budgetLabelEl.textContent = "Selected Budget";
    if (selectedBudget.range) {
      budgetEl.textContent = selectedBudget.range;
      collectionEl.textContent = selectedBudget.collection;
    } else {
      budgetEl.textContent = "Flexible / Open Budget";
      collectionEl.textContent = "Custom Inquiry";
    }

    if (itemCountLabelEl) itemCountLabelEl.textContent = "Items per Set";
    itemCountEl.textContent = `${distinctCount} Item${distinctCount === 1 ? "" : "s"} (${totalPiecesPerSet} pc${totalPiecesPerSet === 1 ? "" : "s"})`;
    subtotalEl.textContent = "Custom Quote";
    packagingCostEl.textContent = "Included in quote";
    totalEl.textContent = `Quote for ${setQty} set${setQty > 1 ? "s" : ""}`;
  };

  const updateReview = () => {
    const isReady = flowMode === "ready-made";

    if (reviewCustomerReadonly && reviewCustomerInputs) {
      reviewCustomerReadonly.hidden = false;
      reviewCustomerInputs.hidden = true;
    }

    const reviewNameEl = document.getElementById("giftReviewName");
    const reviewEmailEl = document.getElementById("giftReviewEmail");
    const reviewMobileEl = document.getElementById("giftReviewMobile");
    if (reviewNameEl) reviewNameEl.textContent = nameInput.value.trim() || "—";
    if (reviewEmailEl) reviewEmailEl.textContent = emailInput.value.trim() || "—";
    if (reviewMobileEl) {
      reviewMobileEl.textContent = mobileInput && mobileInput.value.trim() ? mobileInput.value.trim() : "—";
    }
    if (reviewMobileWrap) reviewMobileWrap.hidden = !isReady;
    if (reviewCustomerReadonly) reviewCustomerReadonly.classList.toggle("is-three-col", isReady);

    // Selected products list (image-based cards, max 3 with toggle)
    const productListEl = document.getElementById("giftReviewProductList");
    const seeMoreBtn = document.getElementById("giftSeeMoreProductsBtn");
    const seeMoreText = document.getElementById("giftSeeMoreText");
    const seeMoreIcon = document.getElementById("giftSeeMoreIcon");
    productListEl.innerHTML = "";

    const createProductRow = (item) => {
      const row = document.createElement("div");
      row.className = "gb-review-product-row";

      const imgWrap = document.createElement("div");
      imgWrap.className = `gb-review-product-img${isReady ? " is-cover" : ""}`;
      if (item.image) {
        const img = document.createElement("img");
        img.src = item.image;
        img.alt = item.name;
        imgWrap.appendChild(img);
      } else {
        imgWrap.innerHTML = '<i class="fa-solid fa-gift" aria-hidden="true"></i>';
      }

      const info = document.createElement("div");
      info.className = "gb-review-product-info";
      const unitPriceNote =
        item.price !== null ? `<span>${formatPeso(item.price)} each</span>` : "";
      info.innerHTML = `
        <strong>${escapeHtml(item.name)}</strong>
        <div class="gb-review-product-meta">
          <span>${escapeHtml(item.category || "Gift Bundle")}</span>
          ${unitPriceNote}
          <span class="gb-review-qty-pill">Qty: ${item.quantity}</span>
        </div>
      `;

      const priceCol = document.createElement("div");
      priceCol.className = "gb-review-product-price";
      priceCol.textContent =
        item.price !== null ? formatPeso(item.price * item.quantity) : "Custom Quote";

      row.appendChild(imgWrap);
      row.appendChild(info);
      row.appendChild(priceCol);
      return row;
    };

    const items = Array.from(getActiveSelectedMap().values());
    if (items.length === 0) {
      const emptyNotice = document.createElement("p");
      emptyNotice.className = "gb-review-empty";
      emptyNotice.textContent = isReady ? "No ready-made gift sets selected." : "No items selected.";
      productListEl.appendChild(emptyNotice);
      if (seeMoreBtn) seeMoreBtn.hidden = true;
    } else {
      const visibleItems = items.slice(0, 3);
      visibleItems.forEach((item) => {
        productListEl.appendChild(createProductRow(item));
      });

      const extraItems = items.slice(3);
      if (extraItems.length > 0) {
        const extraContainer = document.createElement("div");
        extraContainer.className = "gb-review-extra-items";
        extraContainer.id = "giftReviewExtraItems";
        extraContainer.hidden = true;
        extraItems.forEach((item) => {
          extraContainer.appendChild(createProductRow(item));
        });
        productListEl.appendChild(extraContainer);

        if (seeMoreBtn) {
          seeMoreBtn.hidden = false;
          seeMoreBtn.setAttribute("data-expanded", "false");
          if (seeMoreText) {
            seeMoreText.textContent = `See more (+${extraItems.length} item${extraItems.length > 1 ? "s" : ""})`;
          }
          if (seeMoreIcon) {
            seeMoreIcon.className = "fa-solid fa-chevron-down";
          }
        }
      } else {
        if (seeMoreBtn) seeMoreBtn.hidden = true;
      }
    }

    // Customization summary
    const addons = [];
    if (greetingCardCheckbox && greetingCardCheckbox.checked) addons.push("Greeting card");
    if (ribbonCheckbox && ribbonCheckbox.checked) addons.push("Ribbon");

    document.getElementById("giftReviewPersonalNames").textContent =
      personalNamesInput.value.trim() || "None provided";
    document.getElementById("giftReviewPersonalDesign").textContent =
      personalDesignInput.value.trim() || "None provided";
    document.getElementById("giftReviewPackaging").textContent =
      selectedPackaging || "Not specified";
    document.getElementById("giftReviewAddons").textContent =
      addons.length ? addons.join(", ") : "None selected";

    reviewTextControllers.forEach((ctrl) => {
      ctrl.resetExpanded();
      ctrl.closeEditor();
      ctrl.render();
    });

    renderReviewAttachments();
    updateBudgetAndTotals();
  };

  // Parameterized 2-line clamp, toggle, and inline editor for Personal Message & Special Instructions
  const reviewTextControllers = [
    { key: "personalMessage", input: personalMessageInput },
    { key: "instructions", input: instructionsInput },
  ]
    .map(({ key, input }) => {
      const root = document.querySelector(`[data-review-text-field="${key}"]`);
      if (!root || !input) return null;

      const textEl = root.querySelector(".gb-review-text-clamped");
      const actionsEl = root.querySelector("[data-text-actions]");
      const toggleBtn = root.querySelector("[data-text-toggle]");
      const editBtn = root.querySelector("[data-text-edit]");
      const editorEl = root.querySelector("[data-text-editor]");
      const editorTextarea = editorEl ? editorEl.querySelector("textarea") : null;
      const saveBtn = editorEl ? editorEl.querySelector("[data-editor-save]") : null;
      const cancelBtn = editorEl ? editorEl.querySelector("[data-editor-cancel]") : null;

      const state = { expanded: false, editing: false };

      const closeEditor = () => {
        state.editing = false;
        if (editorEl) editorEl.hidden = true;
        if (textEl) textEl.hidden = false;
        if (actionsEl) actionsEl.hidden = false;
      };

      const render = () => {
        const value = input.value.trim();

        if (state.editing) return;
        if (editorEl) editorEl.hidden = true;
        if (textEl) textEl.hidden = false;
        if (actionsEl) actionsEl.hidden = false;
        if (!textEl || !toggleBtn || !editBtn) return;

        if (!value) {
          state.expanded = false;
          textEl.classList.remove("is-collapsed");
          textEl.textContent = "None provided";
          toggleBtn.hidden = true;
          editBtn.hidden = false;
          editBtn.textContent = "Add Text";
          return;
        }

        textEl.textContent = value;
        textEl.classList.add("is-collapsed");
        const exceedsTwoLines = textEl.scrollHeight > textEl.clientHeight + 2;

        if (!exceedsTwoLines) {
          state.expanded = false;
          textEl.classList.remove("is-collapsed");
          toggleBtn.hidden = true;
          editBtn.hidden = false;
          editBtn.textContent = "Edit";
          return;
        }

        toggleBtn.hidden = false;
        if (state.expanded) {
          textEl.classList.remove("is-collapsed");
          toggleBtn.textContent = "See less";
          editBtn.hidden = false;
          editBtn.textContent = "Edit";
        } else {
          textEl.classList.add("is-collapsed");
          toggleBtn.textContent = "See more";
          editBtn.hidden = true;
        }
      };

      if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
          state.expanded = !state.expanded;
          render();
        });
      }

      if (editBtn && editorEl && editorTextarea) {
        editBtn.addEventListener("click", () => {
          state.editing = true;
          if (textEl) textEl.hidden = true;
          if (actionsEl) actionsEl.hidden = true;
          editorEl.hidden = false;
          editorTextarea.value = input.value;
          editorTextarea.focus();
        });
      }

      if (cancelBtn) {
        cancelBtn.addEventListener("click", () => {
          closeEditor();
          render();
        });
      }

      if (saveBtn && editorTextarea) {
        saveBtn.addEventListener("click", () => {
          input.value = editorTextarea.value;
          closeEditor();
          render();
          saveProgress();
        });
      }

      return {
        render,
        closeEditor,
        resetExpanded: () => {
          state.expanded = false;
        },
      };
    })
    .filter(Boolean);

  window.addEventListener("resize", () => {
    if (Number(currentView) === 4 && !builder.hidden) {
      reviewTextControllers.forEach((ctrl) => ctrl.render());
    }
  });

  // Sync inline Step 4 contact inputs (when entering directly via Ready-Made Gifts)
  [
    [reviewNameInput, nameInput],
    [reviewEmailInput, emailInput],
  ].forEach(([src, target]) => {
    if (!src || !target) return;
    src.addEventListener("input", () => {
      target.value = src.value;
      saveProgress();
    });
  });

  if (setQtyDecBtn && setQtyIncBtn && setQtyInput) {
    setQtyDecBtn.addEventListener("click", () => {
      const current = parseInt(setQtyInput.value, 10) || 1;
      setQtyInput.value = String(Math.max(1, current - 1));
      updateBudgetAndTotals();
      saveProgress();
    });
    setQtyIncBtn.addEventListener("click", () => {
      const current = parseInt(setQtyInput.value, 10) || 1;
      setQtyInput.value = String(Math.min(9999, current + 1));
      updateBudgetAndTotals();
      saveProgress();
    });
    setQtyInput.addEventListener("input", () => {
      updateBudgetAndTotals();
      saveProgress();
    });
  }

  document.querySelectorAll("[data-jump-step]").forEach((btn) => {
    btn.addEventListener("click", () => {
      setView(Number(btn.dataset.jumpStep));
    });
  });

  if (editItemsBtn) {
    editItemsBtn.addEventListener("click", () => setView(2));
  }

  if (editCustomerBtn) {
    editCustomerBtn.addEventListener("click", () => setView(1));
  }

  const seeMoreProductsBtn = document.getElementById("giftSeeMoreProductsBtn");
  if (seeMoreProductsBtn) {
    seeMoreProductsBtn.addEventListener("click", () => {
      const extraContainer = document.getElementById("giftReviewExtraItems");
      if (!extraContainer) return;
      const isExpanded = seeMoreProductsBtn.getAttribute("data-expanded") === "true";
      const seeMoreText = document.getElementById("giftSeeMoreText");
      const seeMoreIcon = document.getElementById("giftSeeMoreIcon");

      if (isExpanded) {
        extraContainer.hidden = true;
        seeMoreProductsBtn.setAttribute("data-expanded", "false");
        const extraCount = Math.max(0, getActiveSelectedMap().size - 3);
        if (seeMoreText) {
          seeMoreText.textContent = `See more (+${extraCount} item${extraCount > 1 ? "s" : ""})`;
        }
        if (seeMoreIcon) {
          seeMoreIcon.className = "fa-solid fa-chevron-down";
        }
      } else {
        extraContainer.hidden = false;
        seeMoreProductsBtn.setAttribute("data-expanded", "true");
        if (seeMoreText) {
          seeMoreText.textContent = "See less";
        }
        if (seeMoreIcon) {
          seeMoreIcon.className = "fa-solid fa-chevron-up";
        }
      }
    });
  }

  // ===== WIZARD NAVIGATION =====
  nextButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const stepNum = Number(currentView);
      if (stepNum === 1 && !validateStepOne()) {
        return;
      }
      if (stepNum === 2 && getActiveSelectedMap().size === 0) {
        document.getElementById("giftStepTwoError").textContent =
          flowMode === "ready-made"
            ? "Please select at least one ready-made gift set to continue."
            : "Please select at least one merchandise item to continue.";
        return;
      }
      setView(Number(button.dataset.nextStep));
    });
  });

  previousButton.addEventListener("click", () => {
    const stepNum = Number(currentView);
    if (stepNum > 1) {
      setView(stepNum - 1);
    }
  });

  // ===== FINAL SUBMISSION =====
  const showSubmitFeedback = (message, isSuccess) => {
    if (!submitStatus) return;
    submitStatus.hidden = false;
    submitStatus.classList.toggle("is-success", isSuccess);
    submitStatus.classList.toggle("is-error", !isSuccess);
    submitStatus.innerHTML = isSuccess
      ? `<i class="fa-solid fa-circle-check" aria-hidden="true"></i> ${escapeHtml(message)}`
      : `<i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> ${escapeHtml(message)}`;
  };

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const isReady = flowMode === "ready-made";
    const activeMap = getActiveSelectedMap();
    const fullName = nameInput.value.trim();
    const email = emailInput.value.trim();
    const mobile = mobileInput ? mobileInput.value.trim() : "";

    let readyTotalBoxes = 0;
    let readySubtotal = 0;
    activeMap.forEach((item) => {
      readyTotalBoxes += item.quantity;
      if (item.price !== null) readySubtotal += item.price * item.quantity;
    });

    const quantity = isReady
      ? Math.max(1, readyTotalBoxes)
      : Math.max(1, parseInt(setQtyInput.value, 10) || 1);

    if (!fullName) {
      showSubmitFeedback("Please enter your name before sending your gift request.", false);
      return;
    }

    if (!email || !validateEmailFormat(email)) {
      showSubmitFeedback("Please enter a valid email address before sending your request.", false);
      return;
    }

    if (isReady && (!mobile || !validateMobileFormat(mobile))) {
      showSubmitFeedback("Please enter a valid mobile number before sending your request.", false);
      return;
    }

    if (activeMap.size === 0) {
      showSubmitFeedback(
        isReady
          ? "Please select at least one ready-made gift set."
          : "Please select at least one merchandise item.",
        false
      );
      return;
    }

    const nameParts = fullName.split(/\s+/);
    const addons = [];
    if (greetingCardCheckbox && greetingCardCheckbox.checked) addons.push("Include a greeting card");
    if (ribbonCheckbox && ribbonCheckbox.checked) addons.push("Include a ribbon");

    const productsLines = Array.from(activeMap.values()).map((item) =>
      item.price !== null
        ? `- ${item.quantity}x ${item.name} (${item.category} — ${formatPeso(item.price)} each)`
        : `- ${item.quantity}x ${item.name} (${item.category})`
    );

    const budgetSummary = isReady
      ? `Estimated Total: ${formatPeso(readySubtotal)}`
      : selectedBudget.range
        ? `${selectedBudget.range} (${selectedBudget.collection})`
        : "Flexible / Not specified";

    const inquiryDetails = [
      `Order Type: ${isReady ? "Shop Ready-Made Gifts" : "Build Your Own Gift"}`,
      `Budget Range: ${budgetSummary}`,
      `Number of Gift Sets: ${quantity}`,
      "",
      "Selected Products:",
      ...productsLines,
      "",
      "Personalization:",
      `- Names: ${personalNamesInput.value.trim() || "None provided"}`,
      `- Custom Design / Branding: ${personalDesignInput.value.trim() || "None provided"}`,
      `- Gift Message: ${personalMessageInput.value.trim() || "None provided"}`,
      "",
      `Packaging: ${selectedPackaging || "Not specified"}`,
      `Additional Gift Options: ${addons.length ? addons.join(", ") : "None selected"}`,
      `Special Instructions: ${instructionsInput.value.trim() || "None provided"}`,
      `Reference Attachments: ${
        uploadedFiles.length
          ? uploadedFiles.map((f) => `${f.name} (${formatFileSize(f.size)})`).join(", ")
          : "None attached"
      }`,
    ].join("\n");

    const request = new FormData();
    request.append("firstName", nameParts[0] || fullName);
    request.append("lastName", nameParts.slice(1).join(" "));
    request.append("workEmail", email);
    request.append("contactNumber", mobile || "Not provided");
    request.append("quantityNeeded", `${quantity} gift set${quantity > 1 ? "s" : ""}`);
    request.append("neededBy", "Flexible");
    request.append("tellUsMore", inquiryDetails);

    // Structured fields for high-fidelity confirmation email template
    request.append("budgetRange", budgetSummary);
    request.append(
      "productsData",
      JSON.stringify(
        Array.from(activeMap.values()).map((item) => ({
          name: item.name,
          category: item.category || (isReady ? "Ready-Made Gift Set" : "Merchandise"),
          quantity: item.quantity,
          image: item.image || "",
        }))
      )
    );
    request.append("personalNames", personalNamesInput ? personalNamesInput.value.trim() : "");
    request.append("personalDesign", personalDesignInput ? personalDesignInput.value.trim() : "");
    request.append("personalMessage", personalMessageInput ? personalMessageInput.value.trim() : "");
    request.append("packaging", selectedPackaging || "");
    request.append("addons", addons.join(", "));
    request.append("specialInstructions", instructionsInput ? instructionsInput.value.trim() : "");

    uploadedFiles.forEach((item) => {
      request.append("attachReference[]", item.file, item.name);
    });

    submitButton.disabled = true;
    submitButton.innerHTML =
      '<i class="fa-solid fa-circle-notch fa-spin" aria-hidden="true"></i> Sending gift request...';
    if (submitStatus) submitStatus.hidden = true;

    try {
      const response = await fetch("api/customer_site/send_inquiry.php", {
        method: "POST",
        body: request,
      });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(
          result.message || "We couldn't send your gift request. Please try again."
        );
      }

      hasSubmittedSuccessfully = true;
      clearProgress();

      showSubmitFeedback(
        "Your gift request was sent! A confirmation copy has been sent to your email, and our team will reach out within 1–2 business days.",
        true
      );
      submitButton.innerHTML =
        '<i class="fa-solid fa-check" aria-hidden="true"></i> Request Sent';
    } catch (error) {
      showSubmitFeedback(
        error.message || "We couldn't send your gift request. Please try again.",
        false
      );
      submitButton.disabled = false;
      submitButton.innerHTML =
        'SEND MY GIFT REQUEST <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>';
    }
  });

  const restoreProgress = () => {
    let saved = null;
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (raw) saved = JSON.parse(raw);
    } catch {
      saved = null;
    }

    if (!saved || typeof saved !== "object") {
      setView(1, false);
      loadAttachmentsFromDB();
      return;
    }

    isRestoringState = true;
    try {
      const readyMadeBtn = document.querySelector('[data-start-mode="ready-made"]');
      const readyMadeDisabled = Boolean(!readyMadeBtn || readyMadeBtn.disabled);

      if (nameInput && typeof saved.name === "string") nameInput.value = saved.name;
      if (emailInput && typeof saved.email === "string") emailInput.value = saved.email;
      if (mobileInput && typeof saved.mobile === "string") mobileInput.value = saved.mobile;

      if (saved.selectedBudget && typeof saved.selectedBudget === "object") {
        selectedBudget = {
          range: String(saved.selectedBudget.range || ""),
          collection: String(saved.selectedBudget.collection || ""),
        };
        budgetButtons.forEach((option) => {
          const isChosen = Boolean(selectedBudget.range) && option.dataset.budget === selectedBudget.range;
          option.setAttribute("aria-pressed", String(isChosen));
          option.setAttribute("aria-checked", String(isChosen));
        });
      }

      if (typeof saved.activeCategory === "string" && saved.activeCategory) {
        activeCategory = saved.activeCategory;
        categoryFilterButtons.forEach((btn) => {
          const isActive = (btn.dataset.categoryFilter || "All") === activeCategory;
          btn.classList.toggle("is-active", isActive);
          btn.setAttribute("aria-pressed", String(isActive));
        });
      }

      if (typeof saved.searchQuery === "string") {
        searchQuery = saved.searchQuery;
        if (productSearchInput) productSearchInput.value = searchQuery;
      }
      applyCatalogFilters();

      if (Array.isArray(saved.selectedItems)) {
        saved.selectedItems.forEach((entry) => {
          if (!entry || !entry.id) return;
          const card = customProductCards.find((c) => c.dataset.itemId === String(entry.id));
          if (card) selectProductCard(card, entry.quantity);
        });
      }

      if (Array.isArray(saved.selectedReadyItems)) {
        saved.selectedReadyItems.forEach((entry) => {
          if (!entry || !entry.id) return;
          const card = readyProductCards.find((c) => c.dataset.itemId === String(entry.id));
          if (card) selectProductCard(card, entry.quantity);
        });
      }

      if (personalNamesInput && typeof saved.personalNames === "string") {
        personalNamesInput.value = saved.personalNames;
      }
      if (personalDesignInput && typeof saved.personalDesign === "string") {
        personalDesignInput.value = saved.personalDesign;
      }
      if (personalMessageInput && typeof saved.personalMessage === "string") {
        personalMessageInput.value = saved.personalMessage;
      }
      if (instructionsInput && typeof saved.instructions === "string") {
        instructionsInput.value = saved.instructions;
      }

      if (typeof saved.selectedPackaging === "string") {
        const matchedOption = packagingButtons.find(
          (option) =>
            Boolean(saved.selectedPackaging) &&
            option.dataset.packaging === saved.selectedPackaging
        );
        selectedPackaging = matchedOption ? saved.selectedPackaging : "";
        packagingButtons.forEach((option) => {
          const active = option === matchedOption;
          option.setAttribute("aria-pressed", String(active));
          option.setAttribute("aria-checked", String(active));
        });
      }

      if (greetingCardCheckbox) {
        greetingCardCheckbox.checked = Boolean(saved.optGreetingCard);
        const card = greetingCardCheckbox.closest(".gb-addon-card");
        if (card) card.classList.toggle("is-selected", greetingCardCheckbox.checked);
      }
      if (ribbonCheckbox) {
        ribbonCheckbox.checked = Boolean(saved.optRibbon);
        const card = ribbonCheckbox.closest(".gb-addon-card");
        if (card) card.classList.toggle("is-selected", ribbonCheckbox.checked);
      }

      if (setQtyInput && saved.setQuantity) {
        setQtyInput.value = String(Math.max(1, parseInt(saved.setQuantity, 10) || 1));
      }

      flowMode = !readyMadeDisabled && saved.flowMode === "ready-made" ? "ready-made" : "custom";
      if (saved.highestReachedByMode && typeof saved.highestReachedByMode === "object") {
        highestReachedByMode = {
          custom: Math.max(1, Math.min(4, Number(saved.highestReachedByMode.custom) || 1)),
          "ready-made": Math.max(1, Math.min(4, Number(saved.highestReachedByMode["ready-made"]) || 1)),
        };
      } else {
        const savedHighest = Number(saved.highestReachedStep);
        highestReachedByMode[flowMode] = Number.isFinite(savedHighest)
          ? Math.max(1, Math.min(4, savedHighest))
          : 1;
      }
      highestReachedStep = highestReachedByMode[flowMode] || 1;

      let targetView = Number(saved.currentView);
      if (!Number.isFinite(targetView) || targetView < 1 || targetView > 4) {
        targetView = 1;
      }

      applyFlowModeUI(flowMode);

      if (saved.screen === "builder") {
        activeScreen = "builder";
        intro.hidden = true;
        builder.hidden = false;
        setView(targetView, false);
      } else if (saved.screen === "entry") {
        activeScreen = "entry";
        builder.hidden = true;
        intro.hidden = false;
        if (heroSection) heroSection.hidden = true;
        if (entrySection) entrySection.hidden = false;
        setView(targetView, false);
      } else {
        activeScreen = "hero";
        builder.hidden = true;
        intro.hidden = false;
        if (heroSection) heroSection.hidden = false;
        if (entrySection) entrySection.hidden = true;
        setView(1, false);
      }
    } finally {
      isRestoringState = false;
    }

    loadAttachmentsFromDB();
  };

  window.addEventListener("pagehide", saveProgress);
  window.addEventListener("beforeunload", saveProgress);

  restoreProgress();
});
