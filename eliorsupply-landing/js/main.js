/**
 * EliorSupply — Landing page
 * JavaScript natif : menu mobile, ancres fluides, animations d'apparition,
 * FAQ, lecteur vidéo, validation du formulaire.
 *
 * Les modules sont initialisés de façon défensive : chaque fonction
 * vérifie la présence de ses éléments avant de s'exécuter.
 */
(function () {
  "use strict";

  /* ------------------------------------------------------------------
     Helpers
     ------------------------------------------------------------------ */
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
  );

  function onReady(fn) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", fn, { once: true });
    } else {
      fn();
    }
  }

  /* ------------------------------------------------------------------
     Animations d'apparition au défilement
     ------------------------------------------------------------------ */
  function initReveal() {
    const elements = document.querySelectorAll(".reveal");
    if (!elements.length || prefersReducedMotion.matches) {
      elements.forEach((el) => el.classList.add("is-visible"));
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15, rootMargin: "0px 0px -8% 0px" }
    );

    elements.forEach((el) => observer.observe(el));
  }

  /* ------------------------------------------------------------------
     Init
     ------------------------------------------------------------------ */
  onReady(() => {
    initReveal();
  });
})();
