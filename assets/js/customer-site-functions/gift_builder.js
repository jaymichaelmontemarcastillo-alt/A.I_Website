document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("giftBuilderForm");
  const intro = document.getElementById("bundle-intro");
  const builder = document.getElementById("gift-builder");
  const startButton = document.getElementById("startGiftBuilder");
  const steps = Array.from(document.querySelectorAll("[data-gift-step]"));
  const progressSteps = Array.from(document.querySelectorAll("[data-progress-step]"));
  const previousButton = document.querySelector("[data-previous-step]");
  const nextButtons = Array.from(document.querySelectorAll("[data-next-step]"));
  const submitButton = document.querySelector(".gift-submit-button");
  const budgetButtons = Array.from(document.querySelectorAll("[data-budget]"));
  const itemButtons = Array.from(document.querySelectorAll(".gift-item-choice"));
  const selectedItems = new Set();
  let selectedBudget = "";
  let currentStep = 1;

  if (!form || !intro || !builder || !startButton) return;

  const animateStep = (stepSection) => {
    stepSection.classList.remove("is-entering");
    void stepSection.offsetWidth;
    stepSection.classList.add("is-entering");
  };

  startButton.addEventListener("click", () => {
    intro.hidden = true;
    builder.hidden = false;
    const activeStep = builder.querySelector(".gift-builder-step:not([hidden])");
    if (activeStep) animateStep(activeStep);
    builder.scrollIntoView({ behavior: "smooth" });
    document.getElementById("gift-builder-title").focus({ preventScroll: true });
  });

  const setStep = (step, shouldAnimate = true) => {
    if (currentStep === 4 && step === 3) {
      document.getElementById("giftInstructions").value =
        document.getElementById("giftReviewInstructions").value;
    }

    currentStep = step;
    steps.forEach((section) => {
      const isActive = Number(section.dataset.giftStep) === step;
      section.hidden = !isActive;
      section.classList.toggle("is-entering", false);
      if (isActive && shouldAnimate) animateStep(section);
    });
    progressSteps.forEach((indicator) => {
      const stepNumber = Number(indicator.dataset.progressStep);
      indicator.classList.toggle("is-current", stepNumber === step);
      indicator.classList.toggle("is-complete", stepNumber < step);
    });
    previousButton.hidden = step === 1;
    nextButtons.forEach((button) => {
      button.hidden = Number(button.dataset.nextStep) !== step + 1;
    });
    submitButton.hidden = step !== 4;

    if (step === 4) {
      updateReview();
      document.getElementById("giftSubmitStatus").textContent = "";
      document.getElementById("giftSubmitStatus").classList.remove("is-success");
      submitButton.disabled = false;
      submitButton.innerHTML = 'Send my gift request <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>';
    }
  };

  const updateReview = () => {
    const fullName = document.getElementById("giftName").value.trim();
    const itemNames = Array.from(selectedItems);
    document.getElementById("giftReviewName").textContent = fullName;
    document.getElementById("giftReviewEmail").textContent =
      document.getElementById("giftEmail").value.trim();
    document.getElementById("giftReviewBudget").textContent = selectedBudget;
    document.getElementById("giftReviewItems").textContent = itemNames.join(", ");
    document.getElementById("giftReviewInstructions").value =
      document.getElementById("giftInstructions").value;
  };

  budgetButtons.forEach((button) => {
    button.addEventListener("click", () => {
      selectedBudget = button.dataset.budget;
      budgetButtons.forEach((option) => {
        option.setAttribute("aria-pressed", String(option === button));
      });
      document.getElementById("giftStepOneError").textContent = "";
    });
  });

  document.querySelectorAll("[data-category-filter]").forEach((filterButton) => {
    filterButton.addEventListener("click", () => {
      const category = filterButton.dataset.categoryFilter;
      document.querySelectorAll("[data-category-filter]").forEach((button) => {
        const active = button === filterButton;
        button.classList.toggle("is-active", active);
        button.setAttribute("aria-pressed", String(active));
      });
      itemButtons.forEach((item) => {
        item.hidden = category !== "All" && item.dataset.category !== category;
      });
    });
  });

  itemButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const itemName = button.dataset.item;
      if (selectedItems.has(itemName)) {
        selectedItems.delete(itemName);
        button.setAttribute("aria-pressed", "false");
      } else {
        selectedItems.add(itemName);
        button.setAttribute("aria-pressed", "true");
      }
      document.getElementById("giftStepTwoError").textContent = "";
    });
  });

  nextButtons.forEach((button) => {
    button.addEventListener("click", () => {
      if (currentStep === 1) {
        const name = document.getElementById("giftName");
        const email = document.getElementById("giftEmail");
        if (!name.reportValidity() || !email.reportValidity()) return;
        if (!selectedBudget) {
          document.getElementById("giftStepOneError").textContent =
            "Choose a budget range to continue.";
          return;
        }
      }
      if (currentStep === 2 && selectedItems.size === 0) {
        document.getElementById("giftStepTwoError").textContent =
          "Select at least one item to continue.";
        return;
      }
      setStep(Number(button.dataset.nextStep));
    });
  });

  previousButton.addEventListener("click", () => setStep(currentStep - 1));

  document.getElementById("giftAttachments").addEventListener("change", (event) => {
    const files = Array.from(event.currentTarget.files);
    document.getElementById("giftFileNames").textContent = files.length
      ? files.map((file) => file.name).join(", ")
      : "Add images or a PDF";
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    const name = document.getElementById("giftName").value.trim();
    const nameParts = name.split(/\s+/);
    const quantity = document.getElementById("giftQuantity").value;
    const status = document.getElementById("giftSubmitStatus");

    if (!form.reportValidity()) return;
    if (!Number.isInteger(Number(quantity)) || Number(quantity) < 1) {
      status.textContent = "Enter a quantity of at least one.";
      return;
    }

    const instructions = document.getElementById("giftReviewInstructions").value.trim();
    const itemSummary = Array.from(selectedItems).join(", ");
    const inquiryDetails = [
      `Gift budget: ${selectedBudget}`,
      `Selected items: ${itemSummary}`,
      `Special instructions: ${instructions || "None provided"}`,
    ].join("\n");
    const request = new FormData();
    request.append("firstName", nameParts[0] || "");
    request.append("lastName", nameParts.slice(1).join(" "));
    request.append("workEmail", document.getElementById("giftEmail").value.trim());
    request.append("contactNumber", "");
    request.append("quantityNeeded", quantity);
    request.append("neededBy", "");
    request.append("tellUsMore", inquiryDetails);
    Array.from(document.getElementById("giftAttachments").files).forEach((file) => {
      request.append("attachReference[]", file);
    });

    submitButton.disabled = true;
    submitButton.textContent = "Sending request...";
    status.textContent = "";
    status.classList.remove("is-success");

    try {
      const response = await fetch("api/customer_site/send_inquiry.php", {
        method: "POST",
        body: request,
      });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.message || "We couldn’t send your request. Please try again.");
      }
      status.textContent =
        "Your gift request was sent. We’ll be in touch within 1–2 business days.";
      status.classList.add("is-success");
      submitButton.textContent = "Request sent";
    } catch (error) {
      status.textContent = error.message || "We couldn’t send your request. Please try again.";
      submitButton.disabled = false;
      submitButton.innerHTML =
        'Send my gift request <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>';
    }
  });

  setStep(1, false);
});
