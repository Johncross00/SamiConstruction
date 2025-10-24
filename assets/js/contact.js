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

  // Phone formatting
  const phoneInput = document.getElementById("phone");
  if (phoneInput) {
    phoneInput.addEventListener("input", function (e) {
      // Autorise tous les chiffres, aucune mise en forme ni ajout de préfixe
      // On ne garde que les chiffres et caractères autorisés dans le champ
      e.target.value = e.target.value.replace(/[^0-9\s\+\-]/g, "");
    });
  }

  // Form validation & submission
  const form = document.getElementById("contactForm");
  if (!form) return;

  form.addEventListener("submit", async function (e) {
    e.preventDefault();
    let isValid = true;

    // Reset errors
    form
      .querySelectorAll(".error")
      .forEach((el) => el.classList.remove("error"));

    // Validate required fields
    ["name", "email", "phone", "message"].forEach((name) => {
      const field = form.querySelector(`[name="${name}"]`);
      if (!field || !field.value.trim()) {
        field.classList.add("error");
        isValid = false;
      }
    });

    if (!isValid) {
      alert("Veuillez remplir tous les champs obligatoires.");
      const firstError = form.querySelector(".error");
      if (firstError)
        firstError.scrollIntoView({ behavior: "smooth", block: "center" });
      return;
    }

    try {
      const formData = new FormData(form);
      const response = await fetch(form.action, {
        method: "POST",
        body: formData,
      });

      const text = await response.text();
      let data;
      try {
        data = JSON.parse(text);
      } catch {
        console.error("Réponse non-JSON :", text);
        throw new Error("Réponse du serveur invalide.");
      }

      // Notification
      const notif = document.createElement("div");
      notif.className = `notification ${data.status}`;
      notif.textContent = data.message;
      document.body.appendChild(notif);
      setTimeout(() => notif.remove(), 4000);

      if (data.status === "success") form.reset();
    } catch (err) {
      console.error("Erreur :", err);
      alert(
        "Une erreur est survenue côté client ou serveur. Vérifie la console."
      );
    }
  });

  // Clear error on input
  form.querySelectorAll("input, textarea").forEach((input) => {
    input.addEventListener("input", () => input.classList.remove("error"));
  });
});
