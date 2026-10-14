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

  /**
   * Endpoint du formulaire de demande de démonstration.
   * Renseignez une URL acceptant un POST JSON (service de formulaire ou
   * endpoint interne), ou l'attribut `data-endpoint` sur le <form>.
   * NE PAS placer de clé API privée ici — ce fichier est public.
   * Laisser vide tant que le service n'est pas configuré.
   */
  const FORM_ENDPOINT = "";

  const CONTACT_EMAIL = "support@eliorsupply.fr";
  const CONTACT_PHONE_DISPLAY = "01 23 45 67 89";
  const CONTACT_PHONE_TEL = "+33123456789";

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
     Formulaire de demande de démonstration
     ------------------------------------------------------------------ */
  function initForm() {
    const form = document.getElementById("demo-form");
    const status = document.getElementById("demo-form-status");
    if (!form || !status) return;

    const submitBtn = form.querySelector("[data-submit]");
    const endpoint = (form.dataset.endpoint || FORM_ENDPOINT).trim();
    const contactLink =
      `<a href="mailto:${CONTACT_EMAIL}">${CONTACT_EMAIL}</a>` +
      ` ou au <a href="tel:${CONTACT_PHONE_TEL}">${CONTACT_PHONE_DISPLAY}</a>`;

    function setStatus(type, messageHtml) {
      status.hidden = false;
      status.className = `demo-form__status demo-form__status--${type}`;
      status.innerHTML = messageHtml;
    }

    function setLoading(isLoading) {
      if (!submitBtn) return;
      submitBtn.disabled = isLoading;
      submitBtn.classList.toggle("is-loading", isLoading);
      submitBtn.textContent = isLoading
        ? "Envoi en cours…"
        : "Envoyer la demande";
    }

    /* Efface l'état d'erreur dès que le champ redevient valide */
    form.addEventListener("input", (event) => {
      const field = event.target;
      if (
        field instanceof HTMLElement &&
        field.getAttribute("aria-invalid") === "true" &&
        field.checkValidity()
      ) {
        field.removeAttribute("aria-invalid");
      }
    });

    form.addEventListener("submit", async (event) => {
      event.preventDefault();

      /* Marque les champs invalides pour les technologies d'assistance */
      form.querySelectorAll("input, textarea").forEach((field) => {
        field.toggleAttribute("aria-invalid", !field.checkValidity());
      });
      if (!form.reportValidity()) return;

      /* Aucun endpoint configuré : pas de faux envoi. */
      if (!endpoint) {
        setStatus(
          "info",
          `Le formulaire en ligne n'est pas encore activé. ` +
            `Contactez-nous directement à ${contactLink}.`
        );
        return;
      }

      setLoading(true);
      try {
        const payload = Object.fromEntries(new FormData(form).entries());
        const response = await fetch(endpoint, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
          },
          body: JSON.stringify(payload),
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        form.reset();
        setStatus(
          "success",
          "Votre demande a bien été envoyée. L'équipe vous recontactera " +
            "rapidement pour organiser la démonstration."
        );
      } catch (error) {
        setStatus(
          "error",
          `L'envoi a échoué. Réessayez, ou contactez-nous à ${contactLink}.`
        );
      } finally {
        setLoading(false);
      }
    });
  }

  /* ------------------------------------------------------------------
     Lecteur vidéo interactif & chapitres par profil métier
     ------------------------------------------------------------------ */
  function initVideoShowcase() {
    const video = document.getElementById("demo-video");
    const cinema = document.getElementById("video-cinema");
    const playTrigger = document.getElementById("video-play-trigger");
    const currentChapterLabel = document.getElementById(
      "video-current-chapter"
    );
    const chapterButtons = Array.from(
      document.querySelectorAll(".video-chapter[data-chapter-start]")
    );
    if (!video || !cinema) return;

    function setPlayingState(playing) {
      cinema.dataset.playing = String(playing);
    }

    function setActiveChapter(activeBtn, progressPct) {
      chapterButtons.forEach((btn) => {
        const isCurrent = btn === activeBtn;
        btn.classList.toggle("is-active", isCurrent);
        if (isCurrent) {
          btn.setAttribute("aria-current", "step");
        } else {
          btn.removeAttribute("aria-current");
        }
        const bar = btn.querySelector(".video-chapter__progress-bar");
        if (bar) {
          const start = parseFloat(btn.dataset.chapterStart || "0");
          const isPast = video.currentTime >= parseFloat(btn.dataset.chapterEnd || "0");
          const width = isCurrent
            ? Math.max(8, Math.min(100, progressPct))
            : isPast && video.currentTime > start
            ? 100
            : 0;
          bar.style.width = `${width}%`;
        }
      });

      if (activeBtn && currentChapterLabel) {
        currentChapterLabel.textContent =
          activeBtn.dataset.chapterLabel ||
          "Parcours complet — 4 profils métiers";
      }
    }

    function syncChaptersWithTime() {
      const t = video.currentTime;
      let matched = chapterButtons[0];
      let pct = 0;

      for (const btn of chapterButtons) {
        const start = parseFloat(btn.dataset.chapterStart || "0");
        const end = parseFloat(btn.dataset.chapterEnd || "98");
        if (t >= start && t < end) {
          matched = btn;
          pct = ((t - start) / Math.max(1, end - start)) * 100;
          break;
        }
        if (t >= end) {
          matched = btn;
          pct = 100;
        }
      }

      setActiveChapter(matched, pct);
    }

    function seekAndPlay(seconds) {
      const target = Math.max(0, seconds);
      const applySeek = () => {
        try {
          video.currentTime = target;
        } catch (_err) {
          /* Ignore si metadata non prête */
        }
        const playPromise = video.play();
        if (playPromise && typeof playPromise.catch === "function") {
          playPromise.catch(() => {});
        }
      };

      if (video.readyState >= 1) {
        applySeek();
      } else {
        video.addEventListener("loadedmetadata", applySeek, { once: true });
        video.load();
      }
    }

    if (playTrigger) {
      playTrigger.addEventListener("click", () => {
        setPlayingState(true);
        const playPromise = video.play();
        if (playPromise && typeof playPromise.catch === "function") {
          playPromise.catch(() => {});
        }
      });
    }

    chapterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const start = parseFloat(btn.dataset.chapterStart || "0");
        setActiveChapter(btn, 10);
        setPlayingState(true);
        seekAndPlay(start);
      });
    });

    /* Bouton raccourci depuis le Hero */
    document.querySelectorAll("[data-video-jump]").forEach((trigger) => {
      trigger.addEventListener("click", () => {
        const start = parseFloat(
          trigger.getAttribute("data-video-jump") || "0"
        );
        setTimeout(() => {
          setPlayingState(true);
          seekAndPlay(start);
        }, 350);
      });
    });

    video.addEventListener("play", () => setPlayingState(true));
    video.addEventListener("ended", () => setPlayingState(false));
    video.addEventListener("timeupdate", syncChaptersWithTime);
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
    initForm();
    initVideoShowcase();
    initReveal();
  });
})();
