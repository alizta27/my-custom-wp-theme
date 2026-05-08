document.addEventListener("DOMContentLoaded", () => {
  // Accordion Logic
  const accordionHeaders = document.querySelectorAll(".accordion-header");

  const toggleAccordion = (header, forceOpen = false) => {
    const content = header.nextElementSibling;
    const isActive = header.classList.contains("active");

    if (isActive && !forceOpen) {
      header.classList.remove("active");
      content.style.maxHeight = null;
      content.style.opacity = null;
    } else {
      header.classList.add("active");
      content.style.maxHeight = content.scrollHeight + 100 + "px";
      content.style.opacity = 1;
    }
  };

  accordionHeaders.forEach((header) => {
    // 1. Open all by default on load
    toggleAccordion(header, true);

    // 2. Allow independent toggling without closing others
    header.addEventListener("click", () => {
      toggleAccordion(header);
    });
  });
});

// Mobile Menu Toggle
const navbar = document.querySelector(".navbar");
const menuToggle = document.querySelector(".menu-toggle");

if (menuToggle) {
  menuToggle.addEventListener("click", () => {
    navbar.classList.toggle("menu-open");
  });
}
// Mobile Sub-menu Toggle
document.querySelectorAll(".mobile-nav-toggle").forEach(toggle => {
  toggle.addEventListener("click", () => {
    const subMenu = toggle.nextElementSibling;
    const isVisible = subMenu.style.display === "block";
    subMenu.style.display = isVisible ? "none" : "block";
    toggle.querySelector("i").style.transform = isVisible ? "rotate(0deg)" : "rotate(180deg)";
  });
});
