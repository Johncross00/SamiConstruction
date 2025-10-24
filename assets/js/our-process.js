document.addEventListener("DOMContentLoaded", function () {
  // Mobile menu
  const mobileBtn = document.getElementById("mobile-menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  }

  // Header scroll
  const header = document.querySelector(".site-header");
  if (header) {
    window.addEventListener("scroll", () => {
      header.classList.toggle("scrolled", window.scrollY > 100);
    });
  }

  // Smooth scroll to contact
  const ctaButtons = document.querySelectorAll(".cta-buttons a");
  ctaButtons.forEach((btn) => {
    if (btn.getAttribute("href").includes("contact.php")) {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        document.querySelector("#main")?.scrollIntoView({ behavior: "smooth" });
        // Or redirect if preferred:
        window.location.href = this.href;
      });
    }
  });
});
