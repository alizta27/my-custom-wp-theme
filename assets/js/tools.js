/* LinkedIn Tools JavaScript */

/* QR Code Generator Logic */
(function () {
  let qrCode;
  let logoImage = null;
  let currentTab = "url";

  function initQR() {
    const container = document.getElementById("qr-code-canvas");
    if (!container || typeof QRCodeStyling === "undefined") return;

    qrCode = new QRCodeStyling({
      width: 300,
      height: 300,
      type: "canvas",
      data: getQRData(),
      dotsOptions: {
        color: document.getElementById("qr-color-text").value,
        type: document.getElementById("qr-dot-style").value,
      },
      cornersSquareOptions: {
        type: document.getElementById("qr-dot-style").value,
        color: document.getElementById("qr-color-text").value,
      },
      cornersDotOptions: {
        type: document.getElementById("qr-dot-style").value,
        color: document.getElementById("qr-color-text").value,
      },
      backgroundOptions: { color: "#ffffff" },
      imageOptions: { crossOrigin: "anonymous", margin: 10 },
    });
    qrCode.append(container);
  }

  function getQRData() {
    if (currentTab === "url") {
      return (
        document.getElementById("qr-url-input").value || "https://example.com"
      );
    }
    return document.getElementById("qr-json-input").value || '{"key": "value"}';
  }

  function updateQR() {
    if (!qrCode) return;
    qrCode.update({
      data: getQRData(),
      dotsOptions: {
        color: document.getElementById("qr-color-text").value,
        type: document.getElementById("qr-dot-style").value,
      },
      cornersSquareOptions: {
        type: document.getElementById("qr-dot-style").value,
        color: document.getElementById("qr-color-text").value,
      },
      cornersDotOptions: {
        type: document.getElementById("qr-dot-style").value,
        color: document.getElementById("qr-color-text").value,
      },
      image: logoImage,
    });
  }

  window.switchQRTab = function (type) {
    currentTab = type;
    const tabUrl = document.getElementById("tab-url");
    const tabJson = document.getElementById("tab-json");
    if (tabUrl) tabUrl.classList.toggle("active", type === "url");
    if (tabJson) tabJson.classList.toggle("active", type === "json");

    const urlGroup = document.getElementById("qr-url-group");
    const jsonGroup = document.getElementById("qr-json-group");
    if (urlGroup) urlGroup.style.display = type === "url" ? "block" : "none";
    if (jsonGroup) jsonGroup.style.display = type === "json" ? "block" : "none";
    updateQR();
  };

  window.setQRColor = function (color) {
    document.getElementById("qr-color-text").value = color;
    document.getElementById("qr-color-picker").value = color;
    updateQR();
  };

  window.resetQRForm = function () {
    document.getElementById("qr-url-input").value = "https://example.com";
    document.getElementById("qr-json-input").value = "";
    document.getElementById("qr-color-text").value = "#0A66C2";
    document.getElementById("qr-color-picker").value = "#0A66C2";
    document.getElementById("qr-dot-style").value = "rounded";
    document.getElementById("qr-logo-name").textContent = "⬆ Choose Image";
    logoImage = null;
    switchQRTab("url");
  };

  // Event Listeners
  document.addEventListener("DOMContentLoaded", () => {
    initQR();

    const inputs = [
      "qr-url-input",
      "qr-json-input",
      "qr-color-text",
      "qr-color-picker",
      "qr-dot-style",
    ];
    inputs.forEach((id) => {
      const el = document.getElementById(id);
      if (el)
        el.addEventListener("input", () => {
          if (id === "qr-color-picker") {
            const textEl = document.getElementById("qr-color-text");
            if (textEl) textEl.value = el.value;
          }
          if (id === "qr-color-text") {
            const pickerEl = document.getElementById("qr-color-picker");
            if (pickerEl) pickerEl.value = el.value;
          }
          updateQR();
        });
      if (id === "qr-dot-style" && el) el.addEventListener("change", updateQR);
    });

    const logoUpload = document.getElementById("qr-logo-upload");
    if (logoUpload) {
      logoUpload.addEventListener("change", (e) => {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById("qr-logo-name").textContent = file.name;
        const reader = new FileReader();
        reader.onload = (ev) => {
          logoImage = ev.target.result;
          updateQR();
        };
        reader.readAsDataURL(file);
      });
    }
  });
})();

/* Quote Image Generator Logic */
(function () {
  // Load Google Fonts
  const fonts = ["Inter", "Poppins", "Roboto", "DM Sans", "Montserrat"];
  fonts.forEach((font) => {
    const link = document.createElement("link");
    link.href = `https://fonts.googleapis.com/css2?family=${font.replace(" ", "+")}:wght@400;600;700&display=swap`;
    link.rel = "stylesheet";
    document.head.appendChild(link);
  });

  function updateQuotePreview() {
    const nameInput = document.getElementById("quote-name-input");
    const taglineInput = document.getElementById("quote-tagline-input");
    const textInput = document.getElementById("quote-text-input");
    const fontInput = document.getElementById("quote-font-family");
    const fontColorInput = document.getElementById("quote-font-color-text");
    const bgColorInput = document.getElementById("quote-bg-color-text");
    const wrapperColorInput = document.getElementById(
      "quote-wrapper-color-text",
    );

    if (!nameInput) return;

    const name = nameInput.value || "Your Name";
    const tagline = taglineInput.value || "Your Tagline";
    const quote = textInput.value || "Enter your quote text...";
    const font = fontInput.value;
    const fontColor = fontColorInput.value;
    const cardBg = bgColorInput.value;
    const wrapperBg = wrapperColorInput.value;

    document.getElementById("preview-name").textContent = name;
    document.getElementById("preview-tagline").textContent = tagline;
    document.getElementById("preview-quote").textContent = quote;

    const card = document.getElementById("quote-card-main");
    card.style.fontFamily = `'${font}', sans-serif`;
    card.style.color = fontColor;
    card.style.backgroundColor = cardBg;
    document.getElementById("preview-name").style.color = fontColor;
    document.getElementById("preview-quote").style.color = fontColor;

    document.getElementById("quote-wrapper-preview").style.backgroundColor =
      wrapperBg;
  }

  window.randomizeQuote = function () {
    const names = [
      "Alex Johnson",
      "Sarah Chen",
      "Marcus Williams",
      "Emily Rodriguez",
      "James Park",
    ];
    const taglines = [
      "Product Designer",
      "CEO & Founder",
      "Marketing Strategist",
      "Software Engineer",
      "Content Creator",
    ];
    const quotes = [
      "Success is not final, failure is not fatal.",
      "The only way to do great work is to love what you do.",
      "Innovation distinguishes between a leader and a follower.",
      "Your time is limited, don't waste it living someone else's life.",
      "The best way to predict the future is to create it.",
    ];
    const colors = [
      "#8b5cf6",
      "#ec4899",
      "#3b82f6",
      "#10b981",
      "#f59e0b",
      "#000000",
      "#ff4500",
    ];

    document.getElementById("quote-name-input").value =
      names[Math.floor(Math.random() * names.length)];
    document.getElementById("quote-tagline-input").value =
      taglines[Math.floor(Math.random() * taglines.length)];
    document.getElementById("quote-text-input").value =
      quotes[Math.floor(Math.random() * quotes.length)];
    const color = colors[Math.floor(Math.random() * colors.length)];
    document.getElementById("quote-wrapper-color-text").value = color;
    document.getElementById("quote-wrapper-color-picker").value = color;

    updateQuotePreview();
  };

  document.addEventListener("DOMContentLoaded", () => {
    const inputs = [
      "quote-name-input",
      "quote-tagline-input",
      "quote-text-input",
      "quote-font-family",
      "quote-font-color-text",
      "quote-font-color-picker",
      "quote-bg-color-text",
      "quote-bg-color-picker",
      "quote-wrapper-color-text",
      "quote-wrapper-color-picker",
    ];

    inputs.forEach((id) => {
      const el = document.getElementById(id);
      if (!el) return;

      const handler = () => {
        if (id.endsWith("-picker")) {
          const textId = id.replace("-picker", "-text");
          document.getElementById(textId).value = el.value;
        } else if (id.endsWith("-text")) {
          const pickerId = id.replace("-text", "-picker");
          const picker = document.getElementById(pickerId);
          if (picker) picker.value = el.value;
        }
        updateQuotePreview();
      };

      el.addEventListener("input", handler);
      if (el.tagName === "SELECT") el.addEventListener("change", handler);
    });

    const avatarUpload = document.getElementById("quote-avatar-upload");
    if (avatarUpload) {
      avatarUpload.addEventListener("change", (e) => {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById("quote-avatar-name").textContent = file.name;
        const reader = new FileReader();
        reader.onload = (ev) => {
          document.getElementById("quote-avatar-preview").innerHTML =
            `<img src="${ev.target.result}" alt="Avatar">`;
          updateQuotePreview();
        };
        reader.readAsDataURL(file);
      });
    }

    const downloadBtn = document.getElementById("btn-download-quote");
    if (downloadBtn) {
      downloadBtn.addEventListener("click", () => {
        const target = document.getElementById("quote-wrapper-preview");
        if (typeof html2canvas !== "undefined") {
          html2canvas(target).then((canvas) => {
            const link = document.createElement("a");
            link.download = "linkedin-quote.png";
            link.href = canvas.toDataURL();
            link.click();
          });
        } else {
          console.log("html2canvas not loaded");
        }
      });
    }
  });
})();

/* Global Redirect Logic */
document.addEventListener("DOMContentLoaded", () => {
  const popup          = document.getElementById("gr-email-popup");
  const successPopup   = document.getElementById("gr-success-popup");
  const form           = document.getElementById("gr-email-form");
  const emailInput     = document.getElementById("gr-email-input");
  const errorMsg       = document.getElementById("gr-email-error");
  const submitBtn      = document.getElementById("gr-email-submit");
  const closeBtn       = document.getElementById("gr-popup-close");
  const successOkayBtn = document.getElementById("gr-success-okay");
  const honeypot       = document.getElementById("gr-email-honey");

  function openPopup() {
    if (popup) {
      popup.classList.add("is-visible");
      popup.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
      if (emailInput) emailInput.focus();
    }
  }

  function closePopup() {
    if (popup) {
      popup.classList.remove("is-visible");
      popup.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    }
    if (form) form.reset();
    if (errorMsg) errorMsg.textContent = "";
    if (emailInput) emailInput.classList.remove("input-error");
    if (submitBtn) submitBtn.disabled = false;
  }

  function closeSuccessPopup() {
    if (successPopup) {
      successPopup.classList.remove("is-visible");
      successPopup.setAttribute("aria-hidden", "true");
    }
    closePopup();
  }

  function openSuccessPopup() {
    if (successPopup) {
      successPopup.classList.add("is-visible");
      successPopup.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
    }
    if (popup) {
      popup.classList.remove("is-visible");
      popup.setAttribute("aria-hidden", "true");
    }
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  // Open popup
  window.openEmailPopup = function () {
    openPopup();
  };

  // Close on overlay click
  if (popup) {
    popup.addEventListener("click", (e) => {
      if (e.target === popup) closePopup();
    });
  }

  if (successPopup) {
    successPopup.addEventListener("click", (e) => {
      if (e.target === successPopup) closeSuccessPopup();
    });
  }

  if (closeBtn) closeBtn.addEventListener("click", closePopup);

  if (successOkayBtn) successOkayBtn.addEventListener("click", closeSuccessPopup);

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      if (successPopup && successPopup.classList.contains("is-visible")) {
        closeSuccessPopup();
      } else if (popup && popup.classList.contains("is-visible")) {
        closePopup();
      }
    }
  });

  if (form) {
    form.addEventListener("submit", (e) => {
      e.preventDefault();

      const email = emailInput ? emailInput.value.trim() : "";
      const hp = honeypot ? honeypot.value : "";

      if (hp !== "") {
        openSuccessPopup();
        return;
      }

      if (!isValidEmail(email)) {
        if (errorMsg)
          errorMsg.textContent = "Please enter a valid email address.";
        if (emailInput) emailInput.classList.add("input-error");
        return;
      }

      if (errorMsg) errorMsg.textContent = "";
      if (emailInput) emailInput.classList.remove("input-error");

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Sending…";
      }

      fetch(window.GR_VERIFY_URL || "/", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email }),
        credentials: "same-origin",
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            openSuccessPopup();
          } else {
            if (errorMsg) errorMsg.textContent = data.message || "Verification failed. Please try again.";
            if (emailInput) emailInput.classList.add("input-error");
            if (submitBtn) submitBtn.disabled = false;
          }
        })
        .catch(() => {
          if (errorMsg) errorMsg.textContent = "Something went wrong. Please try again.";
          if (submitBtn) submitBtn.disabled = false;
        });
    });
  }

  if (emailInput) {
    emailInput.addEventListener("input", () => {
      if (errorMsg) errorMsg.textContent = "";
      emailInput.classList.remove("input-error");
    });
  }

  function handleRedirect(e, sourceEl) {
    if (e.__redirectHandled) return;
    e.__redirectHandled = true;

    e.preventDefault();
    e.stopPropagation();
    e.stopImmediatePropagation();

    const toolSection = sourceEl.closest(".tools, [data-tool-id]");
    const toolId = toolSection
      ? toolSection.dataset.toolId || toolSection.id
      : "";

    openEmailPopup();
  }

  document.addEventListener("submit", (e) => {
    handleRedirect(e, e.target);
  });

  document.addEventListener("click", (e) => {
    const btn = e.target.closest(".generate-btn, .toolbar-btn");
    if (!btn) return;
    handleRedirect(e, btn);
  });
});
