// Mobile Menu Toggle
document.addEventListener("DOMContentLoaded", () => {
  const mobileMenuBtn = document.getElementById("mobile-menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  }

  // Smooth Scrolling (si des ancres internes sont ajoutées plus tard)
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        window.scrollTo({
          top: target.offsetTop - 80,
          behavior: "smooth",
        });
      }
    });
  });

  // Header background on scroll
  const header = document.querySelector("header");
  if (header) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 100) {
        header.classList.add("bg-background");
        header.classList.remove("bg-background/95");
      } else {
        header.classList.remove("bg-background");
        header.classList.add("bg-background/95");
      }
    });
  }

  // Alternate section backgrounds (auto-alt) and fade-in animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("animate-fade-in");
      }
    });
  }, observerOptions);

  // Add alternating .alt to every other .auto-alt section
  const autoAltSections = Array.from(
    document.querySelectorAll("section.auto-alt")
  );
  autoAltSections.forEach((sec, idx) => {
    if (idx % 2 === 1) sec.classList.add("alt");
  });

  document.querySelectorAll(".card, section").forEach((el) => {
    observer.observe(el);
  });

  // Hover effect on cards
  document
    .querySelectorAll(".card, .value-card, .step-card, .project-card")
    .forEach((card) => {
      card.addEventListener("mouseenter", () => {
        card.style.transform = "translateY(-5px)";
      });
      card.addEventListener("mouseleave", () => {
        card.style.transform = "translateY(0)";
      });
    });

  // Small parallax on hero background when available
  const hero = document.querySelector(".hero-section");
  if (hero) {
    window.addEventListener("scroll", () => {
      const offset = window.scrollY * 0.2;
      hero.style.backgroundPosition = `center ${-offset}px`;
    });
  }
});
