(function () {
  document.addEventListener("DOMContentLoaded", function () {
    const header = document.querySelector(".header");
    const mobileMenu = document.getElementById("mobile-menu");
    const mobileToggleButton = document.getElementById("mobile-menu-toggle");

    function createMenuIcon() {
      const icon = document.createElement("span");
      icon.textContent = "☰"; // hamburger menu icon
      icon.style.fontSize = "24px";
      return icon;
    }

    function createCloseIcon() {
      const icon = document.createElement("span");
      icon.textContent = "✕"; // close icon
      icon.style.fontSize = "24px";
      return icon;
    }

    let isMobileMenuOpen = false;

    function toggleMobileMenu(open) {
      isMobileMenuOpen = typeof open === "boolean" ? open : !isMobileMenuOpen;
      if (isMobileMenuOpen) {
        mobileMenu.classList.add("header__mobile-menu--open");
        mobileToggleButton.innerHTML = "";
        mobileToggleButton.appendChild(createCloseIcon());
      } else {
        mobileMenu.classList.remove("header__mobile-menu--open");
        mobileToggleButton.innerHTML = "";
        mobileToggleButton.appendChild(createMenuIcon());
      }
    }

    mobileToggleButton.addEventListener("click", function () {
      toggleMobileMenu();
    });

    // Initialize with menu icon
    mobileToggleButton.appendChild(createMenuIcon());

    // Scroll listener to toggle scrolled class
    window.addEventListener("scroll", function () {
      if (window.scrollY > 10) {
        header.classList.add("header--scrolled");
      } else {
        header.classList.remove("header--scrolled");
      }
    });

    function signin() {
      window.open("https://dashboard.growreach.app", "_blank");
    }

    function getStarted() {
      window.open("https://dashboard.growreach.app/start", "_blank");
    }

    // Get the button element by its ID and add the event listener
    const signinButton = document.getElementById("signinButton");
    const getStartedButton = document.getElementById("getStartedButton");

    signinButton.addEventListener("click", signin);
    getStartedButton.addEventListener("click", getStarted);

    // Mobile Sub-menu Toggle
    document.querySelectorAll(".mobile-nav-toggle").forEach(toggle => {
      toggle.addEventListener("click", () => {
        const subMenu = toggle.nextElementSibling;
        const isVisible = subMenu.style.display === "block";
        subMenu.style.display = isVisible ? "none" : "block";
        toggle.querySelector("i").style.transform = isVisible ? "rotate(0deg)" : "rotate(180deg)";
      });
    });
  });
})();

