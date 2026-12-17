/**
 * Dotalix — Landing page
 * JavaScript natif : menu mobile, ancres fluides, animations d’apparition,
 * FAQ, lecteur vidéo, validation du formulaire.
 *
 * Les modules sont initialisés de façon défensive : chaque fonction
 * vérifie la présence de ses éléments avant de s’exécuter.
 */
(function () {
  "use strict";

  /* Signale que le JS tourne : les états masqués des éléments .reveal ne
     s’appliquent que sous .js, sinon le contenu resterait invisible en cas
     d’échec du script. */
  document.documentElement.classList.add("js");

  /**
   * Endpoint du formulaire de demande de démonstration.
   * Renseignez une URL acceptant un POST JSON (service de formulaire ou
   * endpoint interne), ou l’attribut `data-endpoint` sur le <form>.
   * NE PAS placer de clé API privée ici — ce fichier est public.
   * Laisser vide tant que le service n’est pas configuré.
   */
  const FORM_ENDPOINT = "";

  const WP_CONFIG = window.dotalixConfig || {};
  const CONTACT_EMAIL = WP_CONFIG.contactEmail || "support@dotalix.fr";
  const ASSETS_URL = WP_CONFIG.assetsUrl || "assets/";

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

  function swapResponsiveImage(img, source) {
    if (source.sizes) {
      img.sizes = source.sizes;
    } else {
      img.removeAttribute("sizes");
    }
    if (source.srcset) {
      img.srcset = source.srcset;
    } else {
      img.removeAttribute("srcset");
    }
    if (source.src) img.src = source.src;
  }

  /* ------------------------------------------------------------------
     Effets de défilement : ombre du header + barre de progression
     ------------------------------------------------------------------ */
  function initScrollEffects() {
    const header = document.querySelector(".site-header");
    const progressBar = document.getElementById("scroll-progress-bar");
    if (!header) return;

    let ticking = false;
    function update() {
      ticking = false;
      header.dataset.scrolled = String(window.scrollY > 12);
      if (progressBar) {
        const max =
          document.documentElement.scrollHeight - window.innerHeight;
        const ratio = max > 0 ? Math.min(1, window.scrollY / max) : 0;
        progressBar.style.transform = `scaleX(${ratio})`;
      }
    }

    update();
    window.addEventListener(
      "scroll",
      () => {
        if (!ticking) {
          ticking = true;
          requestAnimationFrame(update);
        }
      },
      { passive: true }
    );
    window.addEventListener("resize", update, { passive: true });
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
      `<a href="mailto:${CONTACT_EMAIL}">${CONTACT_EMAIL}</a>`;
    const escapeHtml = (text) =>
      String(text).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c]);
    const messages = {
      sending: form.dataset.msgSending || "Envoi en cours…",
      success: escapeHtml(form.dataset.msgSuccess || "Votre demande a bien été envoyée. L’équipe vous recontactera rapidement pour organiser la démonstration."),
      error: escapeHtml(form.dataset.msgError || "L’envoi a échoué. Réessayez, ou contactez-nous à"),
    };

    function setStatus(type, messageHtml) {
      status.hidden = false;
      status.className = `demo-form__status demo-form__status--${type}`;
      status.innerHTML = messageHtml;
    }

    const submitLabel = submitBtn ? submitBtn.textContent : "";
    function setLoading(isLoading) {
      if (!submitBtn) return;
      submitBtn.disabled = isLoading;
      submitBtn.classList.toggle("is-loading", isLoading);
      submitBtn.textContent = isLoading ? messages.sending : submitLabel;
    }

    /* Efface l’état d’erreur dès que le champ redevient valide */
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

      /* Marque les champs invalides pour les technologies d’assistance */
      form.querySelectorAll("input, textarea").forEach((field) => {
        if (field.checkValidity()) field.removeAttribute("aria-invalid");
        else field.setAttribute("aria-invalid", "true");
      });
      if (!form.reportValidity()) return;

      /* Aucun endpoint configuré : ouvre un e-mail pré-rempli plutôt
         qu’un faux envoi. */
      if (!endpoint) {
        const data = new FormData(form);
        const subject = `Demande de démonstration — ${
          data.get("organization") || "Dotalix"
        }`;
        const body = [
          `Nom : ${data.get("name") || ""}`,
          `E-mail : ${data.get("email") || ""}`,
          `Établissement : ${data.get("organization") || ""}`,
          `Fonction : ${data.get("role") || ""}`,
          `Téléphone : ${data.get("phone") || "—"}`,
          "",
          data.get("message") || ""
        ].join("\n");
        window.location.href =
          `mailto:${CONTACT_EMAIL}` +
          `?subject=${encodeURIComponent(subject)}` +
          `&body=${encodeURIComponent(body)}`;
        setStatus(
          "info",
          `Votre messagerie va s’ouvrir avec la demande pré-remplie. ` +
            `Vous pouvez aussi nous écrire à ${contactLink}.`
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
            ...(WP_CONFIG.restNonce ? { "X-WP-Nonce": WP_CONFIG.restNonce } : {}),
          },
          body: JSON.stringify(payload),
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        form.reset();
        setStatus("success", messages.success);
      } catch (error) {
        setStatus(
          "error",
          `${messages.error} ${contactLink}.`
        );
      } finally {
        setLoading(false);
      }
    });
  }

  /* ------------------------------------------------------------------
     Sélecteur interactif des 4 profils sous le Hero
     ------------------------------------------------------------------ */
  function initHeroRoleSwitcher() {
    const heroImg = document.getElementById("hero-browser-img");
    const heroUrl = document.getElementById("hero-browser-url");
    const announcer = document.getElementById("hero-screen-announcer");
    const buttons = Array.from(
      document.querySelectorAll(".role-ribbon__btn[data-hero-src]")
    );
    if (!heroImg || !buttons.length) return;

    buttons.forEach((btn) => {
      btn.setAttribute(
        "aria-pressed",
        String(btn.classList.contains("is-active"))
      );
      btn.addEventListener("click", () => {
        buttons.forEach((b) => {
          const isActive = b === btn;
          b.classList.toggle("is-active", isActive);
          b.setAttribute("aria-pressed", String(isActive));
        });
        heroImg.style.opacity = "0.15";
        heroImg.style.transform = "scale(0.985)";
        setTimeout(() => {
          swapResponsiveImage(heroImg, {
            src: btn.dataset.heroSrc,
            srcset: btn.dataset.heroSrcset,
            sizes: btn.dataset.heroSizes,
          });
          if (btn.dataset.heroAlt) heroImg.alt = btn.dataset.heroAlt;
          if (heroUrl && btn.dataset.heroUrl) {
            heroUrl.textContent = btn.dataset.heroUrl;
          }
          if (announcer && btn.dataset.heroAlt) {
            announcer.textContent = btn.dataset.heroAlt;
          }
          heroImg.style.opacity = "1";
          heroImg.style.transform = "";
        }, 120);
      });
    });
  }

  /* ------------------------------------------------------------------
     Navigation clavier partagée pour les tablists (flèches + Home/End,
     tabindex itinérant). Activation automatique à la navigation.
     ------------------------------------------------------------------ */
  function setupRovingTabs(tabs, onActivate) {
    function activate(tab, focus) {
      tabs.forEach((t) => {
        const isActive = t === tab;
        t.classList.toggle("is-active", isActive);
        t.setAttribute("aria-selected", String(isActive));
        t.tabIndex = isActive ? 0 : -1;
      });
      if (focus) tab.focus();
      onActivate(tab);
    }

    tabs.forEach((tab, idx) => {
      tab.setAttribute(
        "aria-selected",
        String(tab.classList.contains("is-active"))
      );
      tab.tabIndex = tab.classList.contains("is-active") ? 0 : -1;
      tab.addEventListener("click", () => activate(tab, false));
      tab.addEventListener("keydown", (event) => {
        let nextIdx = null;
        if (event.key === "ArrowRight" || event.key === "ArrowDown") {
          nextIdx = (idx + 1) % tabs.length;
        } else if (event.key === "ArrowLeft" || event.key === "ArrowUp") {
          nextIdx = (idx - 1 + tabs.length) % tabs.length;
        } else if (event.key === "Home") {
          nextIdx = 0;
        } else if (event.key === "End") {
          nextIdx = tabs.length - 1;
        }
        if (nextIdx !== null) {
          event.preventDefault();
          activate(tabs[nextIdx], true);
        }
      });
    });

    return activate;
  }

  /* ------------------------------------------------------------------
     Onglets d’écrans réels par profil dans #fonctionnalites
     ------------------------------------------------------------------ */
  function initRoleScreenGalleries() {
    const galleries = document.querySelectorAll("[data-role-gallery]");
    galleries.forEach((section) => {
      const tabs = Array.from(
        section.querySelectorAll(".feature__screen-tab[data-screen-src]")
      );
      const img = section.querySelector("[data-role-img]");
      const urlEl = section.querySelector("[data-role-url]");
      const captionEl = section.querySelector("[data-role-caption]");
      const panel = section.querySelector('[role="tabpanel"]');
      if (!tabs.length || !img) return;

      setupRovingTabs(tabs, (tab) => {
        /* Léger fondu pendant le changement de capture */
        img.style.opacity = "0.2";
        img.style.transform = "scale(0.99)";
        setTimeout(() => {
          swapResponsiveImage(img, {
            src: tab.dataset.screenSrc,
            srcset: tab.dataset.screenSrcset,
            sizes: tab.dataset.screenSizes,
          });
          if (tab.dataset.screenAlt) img.alt = tab.dataset.screenAlt;
          if (urlEl && tab.dataset.screenUrl) {
            urlEl.textContent = tab.dataset.screenUrl;
          }
          if (captionEl && tab.dataset.screenCaption) {
            const prefix = document.createElement("strong");
            prefix.textContent = captionEl.dataset.captionPrefix || "Capture réelle :";
            captionEl.replaceChildren(prefix, " " + tab.dataset.screenCaption);
          }
          if (panel && tab.id) {
            panel.setAttribute("aria-labelledby", tab.id);
          }
          img.style.opacity = "1";
          img.style.transform = "";
        }, 110);
      });

      /* Bouton « Agrandir » : visionneuse plein écran de la capture courante */
      const zoomBtn = section.querySelector("[data-zoom]");
      if (zoomBtn) {
        zoomBtn.addEventListener("click", () => {
          if (openLightbox) {
            openLightbox(img.currentSrc || img.src, img.alt);
          }
        });
      }
    });
  }

  /* ------------------------------------------------------------------
     Parcours animé 12 captures réelles + Lecteur vidéo MP4
     ------------------------------------------------------------------ */
  /* scroll : fraction (0–1) de la hauteur déroulable, calculée dynamiquement.
     dwell : durée d’affichage de la scène en ms (les écrans denses
     restent plus longtemps). */
  const EDITABLE_SCENES = (() => {
    const el = document.getElementById("dotalix-scenes");
    try {
      const data = el ? JSON.parse(el.textContent) : [];
      return Array.isArray(data) && data.length ? data : null;
    } catch (error) {
      return null;
    }
  })();
  const NARRATIVE_SCENES = EDITABLE_SCENES || [
    {
      step: "01 / 12",
      short: "01 · Portail",
      chapterIdx: 0,
      url: "Dotalix — portail multi-profils",
      src: ASSETS_URL + "images/feature-role-portal.webp",
      alt: "Portail multi-profils Dotalix : quatre espaces métiers dédiés",
      scroll: 0,
      dwell: 4200,
      tag: "PORTAIL MULTI-PROFILS",
      text: "Un espace de travail dédié pour chaque métier de l’hôpital."
    },
    {
      step: "02 / 12",
      short: "02 · Dashboard Soins",
      chapterIdx: 0,
      url: "Dotalix — tableau de bord infirmière (cardiologie)",
      src: ASSETS_URL + "images/full-nurse-dashboard.webp",
      alt: "Tableau de bord infirmière : commandes récentes et statistiques du mois",
      scroll: 0.35,
      dwell: 6200,
      tag: "TABLEAU DE BORD INFIRMIER",
      text: "Commandes récentes, statistiques du mois et renouvellement en 1 clic."
    },
    {
      step: "03 / 12",
      short: "03 · Catalogue",
      chapterIdx: 0,
      url: "Dotalix — catalogue produits illustré",
      src: ASSETS_URL + "images/full-nurse-catalog.webp",
      alt: "Catalogue dotation : produits illustrés, filtres par famille et stock",
      scroll: 0.3,
      dwell: 6000,
      tag: "CATALOGUE DOTATION",
      text: "Tout le référentiel hôtelier et médical, filtrable par famille."
    },
    {
      step: "04 / 12",
      short: "04 · Créneaux",
      chapterIdx: 0,
      url: "Dotalix — planification & créneaux horaires",
      src: ASSETS_URL + "images/feature-nurse-checkout.webp",
      alt: "Validation de commande : service, créneau de livraison et priorité",
      scroll: 0,
      dwell: 4600,
      tag: "PLANIFICATION & PRIORISATION",
      text: "Créneaux horaires maîtrisés et priorité (Standard, Urgent, Urgence)."
    },
    {
      step: "05 / 12",
      short: "05 · Suivi & PDF",
      chapterIdx: 0,
      url: "Dotalix — suivi commande & bon PDF / QR",
      src: ASSETS_URL + "images/feature-nurse-timeline.webp",
      alt: "Suivi de commande : timeline horodatée et bon de livraison PDF",
      scroll: 0,
      dwell: 4600,
      tag: "TRAÇABILITÉ DE BOUT EN BOUT",
      text: "Timeline horodatée, ajustement cuisine et bon PDF avec QR code."
    },
    {
      step: "06 / 12",
      short: "06 · File Cuisine",
      chapterIdx: 1,
      url: "Dotalix — file de commandes en cuisine centrale",
      src: ASSETS_URL + "images/full-kitchen-queue.webp",
      alt: "File de commandes cuisine : tri par criticité et actions groupées",
      scroll: 0.3,
      dwell: 6200,
      tag: "PILOTAGE CUISINE TEMPS RÉEL",
      text: "File triée par criticité, actualisation automatique et saisie téléphonique."
    },
    {
      step: "07 / 12",
      short: "07 · Ajustement",
      chapterIdx: 1,
      url: "Dotalix — ajustement côte à côte & facturation",
      src: ASSETS_URL + "images/feature-kitchen-adjust.webp",
      alt: "Ajustement de commande : demande initiale et quantités ajustées",
      scroll: 0,
      dwell: 4800,
      tag: "AJUSTEMENT CÔTE À CÔTE",
      text: "Ajustez les quantités livrées sans altérer la demande initiale."
    },
    {
      step: "08 / 12",
      short: "08 · Checklist",
      chapterIdx: 1,
      url: "Dotalix — checklist numérique préparateur",
      src: ASSETS_URL + "images/feature-kitchen-checklist.webp",
      alt: "Checklist de préparation : pointage article par article",
      scroll: 0,
      dwell: 4800,
      tag: "CHECKLIST ZÉRO PAPIER",
      text: "Pointage ligne à ligne avec remarques de lot et validation."
    },
    {
      step: "09 / 12",
      short: "09 · Marges & Prix",
      chapterIdx: 1,
      url: "Dotalix — gestion produits, marges & prix planifiés",
      src: ASSETS_URL + "images/full-kitchen-pricing.webp",
      alt: "Gestion tarifaire : prix TTC, marges et revalorisation planifiée",
      scroll: 0.25,
      dwell: 6000,
      tag: "GESTION TARIFAIRE & MARGES TTC",
      text: "Calcul des marges, révision en masse et prix planifiés."
    },
    {
      step: "10 / 12",
      short: "10 · Diététique",
      chapterIdx: 2,
      url: "Dotalix — rapports hebdomadaires & facturation",
      src: ASSETS_URL + "images/full-dietitian-analytics.webp",
      alt: "Rapports hebdomadaires : montants à facturer et répartition par service",
      scroll: 0.55,
      dwell: 7000,
      tag: "ANALYTIQUE & FACTURATION",
      text: "Comparaison par service, hors-facturation motivée et export Excel."
    },
    {
      step: "11 / 12",
      short: "11 · Détail Service",
      chapterIdx: 2,
      url: "Dotalix — détail granulaire service cardiologie",
      src: ASSETS_URL + "images/feature-dietitian-ward.webp",
      alt: "Détail par service : dotations livrées et ventilation quotidienne",
      scroll: 0,
      dwell: 4800,
      tag: "CONTRÔLE DE GESTION PAR SERVICE",
      text: "Zoom sur Cardiologie avec ventilation quotidienne et export."
    },
    {
      step: "12 / 12",
      short: "12 · Audit SIH",
      chapterIdx: 3,
      url: "Dotalix — journal des actions & gouvernance",
      src: ASSETS_URL + "images/full-admin-audit.webp",
      alt: "Journal des actions : événements horodatés, recherche et export CSV",
      scroll: 0.45,
      dwell: 6500,
      tag: "GOUVERNANCE & JOURNAL D’AUDIT",
      text: "Actions horodatées (100+ événements) avec recherche et export CSV."
    }
  ];

  function initVideoShowcase() {
    const video = document.getElementById("demo-video");
    const cinema = document.getElementById("video-cinema");
    const playTrigger = document.getElementById("video-play-trigger");
    const currentChapterLabel = document.getElementById(
      "video-current-chapter"
    );
    const topbarMeta = document.getElementById("video-topbar-meta");
    const chapterButtons = Array.from(
      document.querySelectorAll(".video-chapter[data-chapter-start]")
    );
    const modeTabNarrative = document.getElementById("mode-tab-narrative");
    const modeTabVideo = document.getElementById("mode-tab-video");
    const narrativeStudio = document.getElementById("narrative-studio");
    const videoMp4Frame = document.getElementById("video-mp4-frame");
    const narrativeControls = document.getElementById("narrative-controls");
    const narrativePills = document.getElementById("narrative-scene-pills");
    const narrativePlayBtn = document.getElementById("narrative-play-btn");
    const narrativePrevBtn = document.getElementById("narrative-prev-btn");
    const narrativeNextBtn = document.getElementById("narrative-next-btn");
    const capStep = document.getElementById("narrative-cap-step");
    const capTag = document.getElementById("narrative-cap-tag");
    const capText = document.getElementById("narrative-cap-text");

    if (!cinema) return;

    const slots = [
      {
        el: document.getElementById("narrative-slot-0"),
        url: document.getElementById("narrative-url-0"),
        scroll: document.getElementById("narrative-scroll-0"),
        img: document.getElementById("narrative-img-0")
      },
      {
        el: document.getElementById("narrative-slot-1"),
        url: document.getElementById("narrative-url-1"),
        scroll: document.getElementById("narrative-scroll-1"),
        img: document.getElementById("narrative-img-1")
      }
    ];

    const smallScreen = window.matchMedia("(max-width: 899px)");
    let mode = "narrative"; // "narrative" | "video"
    let sceneIdx = 0;
    let activeSlot = 0;
    /* Navigation manuelle par défaut sur petit écran ou mouvement réduit */
    let userPaused = prefersReducedMotion.matches || smallScreen.matches;
    let inViewport = true;
    let loopTimer = null;
    let scrollTimer = null;
    let pillEls = [];

    /* Les pastilles d’écrans ne sont créées qu’une fois : l’état actif est
       ensuite basculé sans reconstruire le DOM (préserve le focus clavier).
       Les flèches gauche/droite déplacent la sélection entre pastilles. */
    function buildScenePills() {
      if (!narrativePills) return;
      pillEls = NARRATIVE_SCENES.map((s, idx) => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "narrative-scene-pill";
        btn.textContent = s.short;
        btn.setAttribute("aria-pressed", "false");
        btn.addEventListener("click", () => {
          goToNarrativeScene(idx);
          scheduleNext();
        });
        btn.addEventListener("keydown", (event) => {
          let next = null;
          if (event.key === "ArrowRight") {
            next = (idx + 1) % pillEls.length;
          } else if (event.key === "ArrowLeft") {
            next = (idx - 1 + pillEls.length) % pillEls.length;
          } else if (event.key === "Home") {
            next = 0;
          } else if (event.key === "End") {
            next = pillEls.length - 1;
          }
          if (next !== null) {
            event.preventDefault();
            pillEls[next].focus();
            pillEls[next].click();
          }
        });
        narrativePills.appendChild(btn);
        return btn;
      });
    }

    function updateScenePills() {
      pillEls.forEach((pill, idx) => {
        const isActive = idx === sceneIdx;
        pill.classList.toggle("is-active", isActive);
        pill.setAttribute("aria-pressed", String(isActive));
        if (isActive) {
          pill.setAttribute("aria-current", "true");
        } else {
          pill.removeAttribute("aria-current");
        }
      });
    }

    function highlightChapterForScene(s) {
      chapterButtons.forEach((btn, idx) => {
        const isCurrent = idx === s.chapterIdx;
        btn.classList.toggle("is-active", isCurrent);
        if (isCurrent) {
          btn.setAttribute("aria-current", "step");
        } else {
          btn.removeAttribute("aria-current");
        }
        const bar = btn.querySelector(".video-chapter__progress-bar");
        if (bar) {
          bar.style.transform = idx <= s.chapterIdx ? "scaleX(1)" : "scaleX(0)";
        }
      });
      if (currentChapterLabel) {
        currentChapterLabel.textContent = `${s.step} · ${s.tag}`;
      }
    }

    function applySlot(slot, scene) {
      if (!slot.el) return;
      slot.url.textContent = scene.url;
      slot.img.src = scene.src;
      slot.img.alt = scene.alt || "";
      slot.scroll.style.transition = "none";
      slot.scroll.style.transform = "translate3d(0, 0px, 0)";
    }

    /* Défilement calculé à partir des dimensions réelles de l’image
       (fraction `scroll` de la hauteur déroulable). */
    function sceneScrollY(slot, scene) {
      const viewport =
        slot.el && slot.el.querySelector(".narrative-slot__viewport");
      if (!viewport || !slot.img || !slot.img.clientHeight) return 0;
      const distance = viewport.clientHeight - slot.img.clientHeight;
      return Math.min(0, distance * (scene.scroll || 0));
    }

    function clearScroll() {
      clearTimeout(scrollTimer);
      scrollTimer = null;
    }

    /* Fige le défilement en cours à sa position réelle (pause complète). */
    function freezeScroll(slot) {
      if (!slot || !slot.scroll) return;
      const current = window.getComputedStyle(slot.scroll).transform;
      slot.scroll.style.transition = "none";
      if (current && current !== "none") {
        slot.scroll.style.transform = current;
      }
    }

    function scheduleScroll(slot, scene) {
      clearScroll();
      if (!scene.scroll || prefersReducedMotion.matches || !slot.img) return;
      const start = () => {
        slot.scroll.style.transition =
          "transform 1800ms cubic-bezier(0.22, 1, 0.36, 1)";
        slot.scroll.style.transform = `translate3d(0, ${sceneScrollY(
          slot,
          scene
        )}px, 0)`;
      };
      if (slot.img.complete && slot.img.clientHeight) {
        scrollTimer = setTimeout(start, 900);
      } else {
        slot.img.addEventListener(
          "load",
          () => {
            scrollTimer = setTimeout(start, 400);
          },
          { once: true }
        );
      }
    }

    /* Précharge la capture d’une scène pour éviter un affichage à blanc
       lors de la transition vers un écran pas encore téléchargé. */
    function prefetchScene(idx) {
      const s =
        NARRATIVE_SCENES[
          (idx + NARRATIVE_SCENES.length) % NARRATIVE_SCENES.length
        ];
      if (s && s.src) {
        const preload = new Image();
        preload.src = s.src;
      }
    }

    function goToNarrativeScene(nextIdx, initial = false) {
      sceneIdx = (nextIdx + NARRATIVE_SCENES.length) % NARRATIVE_SCENES.length;
      const scene = NARRATIVE_SCENES[sceneIdx];
      if (capStep) capStep.textContent = scene.step;
      if (capTag) capTag.textContent = scene.tag;
      if (capText) capText.textContent = scene.text;
      updateScenePills();
      highlightChapterForScene(scene);
      prefetchScene(sceneIdx + 1);

      if (!slots[0].el || !slots[1].el) return;

      if (initial) {
        activeSlot = 0;
        applySlot(slots[0], scene);
        slots[0].el.style.transform = "translate3d(0%, 0, 0) scale(1)";
        slots[0].el.style.opacity = "1";
        slots[1].el.style.transform = "translate3d(118%, 0, 0) scale(0.86)";
        slots[1].el.style.opacity = "0";
        scheduleScroll(slots[0], scene);
        return;
      }

      const outSlot = slots[activeSlot];
      const inSlot = slots[1 - activeSlot];
      activeSlot = 1 - activeSlot;

      inSlot.el.style.transition = "none";
      inSlot.el.style.transform = "translate3d(118%, 0, 0) scale(0.86)";
      inSlot.el.style.opacity = "0";
      applySlot(inSlot, scene);

      void inSlot.el.offsetWidth;
      outSlot.el.style.transition =
        "transform 680ms cubic-bezier(0.22, 1, 0.36, 1), opacity 440ms ease";
      inSlot.el.style.transition =
        "transform 680ms cubic-bezier(0.22, 1, 0.36, 1), opacity 440ms ease";

      outSlot.el.style.transform = "translate3d(-118%, 0, 0) scale(0.86)";
      outSlot.el.style.opacity = "0";
      inSlot.el.style.transform = "translate3d(0%, 0, 0) scale(1)";
      inSlot.el.style.opacity = "1";

      scheduleScroll(inSlot, scene);
    }

    function stopAuto() {
      clearTimeout(loopTimer);
      loopTimer = null;
      clearScroll();
    }

    /* Avance automatique : la durée dépend de la densité de chaque écran
       et s’arrête quand la section sort du viewport ou l’onglet est masqué. */
    function scheduleNext() {
      stopAuto();
      if (
        mode !== "narrative" ||
        userPaused ||
        !inViewport ||
        document.hidden
      ) {
        return;
      }
      const dwell = NARRATIVE_SCENES[sceneIdx].dwell || 4800;
      loopTimer = setTimeout(() => {
        goToNarrativeScene(sceneIdx + 1);
        scheduleNext();
      }, dwell);
    }

    function updatePlayBtn() {
      if (narrativePlayBtn) {
        narrativePlayBtn.textContent = userPaused ? "Lecture" : "Pause";
      }
    }

    function setPaused(paused) {
      userPaused = paused;
      updatePlayBtn();
      if (paused) {
        stopAuto();
        freezeScroll(slots[activeSlot]);
      } else {
        scheduleScroll(slots[activeSlot], NARRATIVE_SCENES[sceneIdx]);
        scheduleNext();
      }
    }

    function switchMode(nextMode) {
      mode = nextMode;
      const isNarrative = mode === "narrative";
      [
        [modeTabNarrative, isNarrative],
        [modeTabVideo, !isNarrative]
      ].forEach(([tab, selected]) => {
        if (!tab) return;
        tab.classList.toggle("is-active", selected);
        tab.setAttribute("aria-selected", String(selected));
        tab.tabIndex = selected ? 0 : -1;
      });
      if (narrativeStudio) narrativeStudio.hidden = !isNarrative;
      if (narrativeControls) narrativeControls.hidden = !isNarrative;
      if (narrativePills) narrativePills.hidden = !isNarrative;
      if (videoMp4Frame) videoMp4Frame.hidden = isNarrative;
      if (topbarMeta) {
        topbarMeta.textContent = isNarrative
          ? "Aperçu animé · Captures réelles (démo)"
          : "1 min 38 · Sous-titré FR";
      }
      if (isNarrative) {
        if (video) video.pause();
        setPlayingState(false);
        /* Réinitialise le slot actif : sinon le rendu « initial »
           réaffiche le mauvais panneau après un passage par la vidéo. */
        activeSlot = 0;
        goToNarrativeScene(sceneIdx, true);
        scheduleNext();
      } else {
        stopAuto();
        freezeScroll(slots[activeSlot]);
      }
    }

    if (modeTabNarrative && modeTabVideo) {
      setupRovingTabs([modeTabNarrative, modeTabVideo], (tab) => {
        switchMode(tab === modeTabNarrative ? "narrative" : "video");
      });
    }
    if (narrativePlayBtn) {
      narrativePlayBtn.addEventListener("click", () => {
        setPaused(!userPaused);
      });
    }
    if (narrativePrevBtn) {
      narrativePrevBtn.addEventListener("click", () => {
        goToNarrativeScene(sceneIdx - 1);
        scheduleNext();
      });
    }
    if (narrativeNextBtn) {
      narrativeNextBtn.addEventListener("click", () => {
        goToNarrativeScene(sceneIdx + 1);
        scheduleNext();
      });
    }

    /* Met en pause la boucle quand la section n’est plus visible
       ou que l’onglet passe en arrière-plan. */
    if ("IntersectionObserver" in window) {
      const visibility = new IntersectionObserver(
        (entries) => {
          inViewport = entries[0].isIntersecting;
          if (inViewport) {
            scheduleNext();
          } else {
            stopAuto();
          }
        },
        { threshold: 0.2 }
      );
      visibility.observe(cinema);
    }

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        stopAuto();
      } else {
        scheduleNext();
      }
    });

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
        if (bar && video) {
          const start = parseFloat(btn.dataset.chapterStart || "0");
          const isPast =
            video.currentTime >= parseFloat(btn.dataset.chapterEnd || "0");
          const width = isCurrent
            ? Math.max(8, Math.min(100, progressPct))
            : isPast && video.currentTime > start
            ? 100
            : 0;
          bar.style.transform = `scaleX(${width / 100})`;
        }
      });

      if (activeBtn && currentChapterLabel) {
        currentChapterLabel.textContent =
          activeBtn.dataset.chapterLabel ||
          "Parcours complet — 4 profils métiers";
      }
    }

    function syncChaptersWithTime() {
      if (!video || mode !== "video") return;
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

    /* Lecture sans rejet non géré (autoplay refusé, pause immédiate…). */
    function tryPlay() {
      if (!video) return;
      const playPromise = video.play();
      if (playPromise && typeof playPromise.catch === "function") {
        playPromise.catch(() => {});
      }
    }

    function seekAndPlay(seconds) {
      if (!video) return;
      const target = Math.max(0, seconds);
      const applySeek = () => {
        try {
          video.currentTime = target;
        } catch (_err) {
          /* Ignore si metadata non prête */
        }
        tryPlay();
      };

      if (video.readyState >= 1) {
        applySeek();
      } else {
        video.addEventListener("loadedmetadata", applySeek, { once: true });
        video.load();
      }
    }

    if (playTrigger && video) {
      playTrigger.addEventListener("click", () => {
        setPlayingState(true);
        tryPlay();
      });
    }

    chapterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        if (mode === "narrative" && btn.dataset.narrativeScene !== undefined) {
          goToNarrativeScene(Number(btn.dataset.narrativeScene));
          scheduleNext();
          return;
        }
        const start = parseFloat(btn.dataset.chapterStart || "0");
        setActiveChapter(btn, 10);
        setPlayingState(true);
        seekAndPlay(start);
      });
    });

    /* Bouton « Agrandir » de l’aperçu animé : capture de la scène courante */
    const narrativeZoom = document.querySelector("[data-zoom-narrative]");
    if (narrativeZoom) {
      narrativeZoom.addEventListener("click", () => {
        const img = slots[activeSlot] && slots[activeSlot].img;
        if (openLightbox && img) {
          openLightbox(img.src, img.alt);
        }
      });
    }

    if (video) {
      video.addEventListener("play", () => setPlayingState(true));
      video.addEventListener("ended", () => setPlayingState(false));
      video.addEventListener("timeupdate", syncChaptersWithTime);
    }

    buildScenePills();
    updatePlayBtn();
    goToNarrativeScene(0, true);
    scheduleNext();
  }

  /* ------------------------------------------------------------------
     Visionneuse plein écran des captures (dialog natif)
     ------------------------------------------------------------------ */
  let openLightbox = null;

  function initLightbox() {
    const dialog = document.getElementById("lightbox");
    const img = document.getElementById("lightbox-img");
    const caption = document.getElementById("lightbox-caption");
    const closeBtn = document.getElementById("lightbox-close");
    if (!dialog || !img || typeof dialog.showModal !== "function") return;

    openLightbox = (src, alt) => {
      img.src = src;
      img.alt = alt || "";
      if (caption) caption.textContent = alt || "";
      dialog.showModal();
    };

    if (closeBtn) {
      closeBtn.addEventListener("click", () => dialog.close());
    }

    /* Clic sur l’arrière-plan = fermeture (Échap est natif au dialog) */
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) dialog.close();
    });
  }

  /* ------------------------------------------------------------------
     Animations d’apparition au défilement
     ------------------------------------------------------------------ */
  function initReveal() {
    const elements = document.querySelectorAll(".reveal");
    if (
      !elements.length ||
      prefersReducedMotion.matches ||
      !("IntersectionObserver" in window)
    ) {
      elements.forEach((el) => el.classList.add("is-visible"));
      return;
    }

    /* Décale l'apparition des éléments .reveal partageant un même parent
       (effet cascade) — plafonné pour rester imperceptible. */
    const revealIndex = new Map();
    elements.forEach((el) => {
      const idx = revealIndex.get(el.parentElement) || 0;
      revealIndex.set(el.parentElement, idx + 1);
      if (idx > 0) {
        el.style.transitionDelay = `${Math.min(idx * 75, 300)}ms`;
      }
    });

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
    initScrollEffects();
    initNav();
    initHeroRoleSwitcher();
    initLightbox();
    initRoleScreenGalleries();
    initForm();
    initVideoShowcase();
    initReveal();
  });
})();
