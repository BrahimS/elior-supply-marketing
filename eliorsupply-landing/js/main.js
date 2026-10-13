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
     Navigation mobile
     ------------------------------------------------------------------ */
  function initNav() {
    const header = document.querySelector(".site-header");
    const toggle = document.querySelector(".nav-toggle");
    const menu = document.getElementById("nav-menu");
    if (!header || !toggle || !menu) return;

    function setOpen(open) {
      header.dataset.navOpen = String(open);
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute(
        "aria-label",
        open ? "Fermer le menu" : "Ouvrir le menu"
      );
    }

    toggle.addEventListener("click", () => {
      setOpen(header.dataset.navOpen !== "true");
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && header.dataset.navOpen === "true") {
        setOpen(false);
        toggle.focus();
      }
    });

    menu.addEventListener("click", (event) => {
      if (event.target.closest("a")) setOpen(false);
    });

    document.addEventListener("click", (event) => {
      if (
        header.dataset.navOpen === "true" &&
        !event.target.closest(".site-header")
      ) {
        setOpen(false);
      }
    });

    const desktop = window.matchMedia("(min-width: 900px)");
    desktop.addEventListener("change", (event) => {
      if (event.matches) setOpen(false);
    });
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
    initNav();
    initReveal();
  });
})();
