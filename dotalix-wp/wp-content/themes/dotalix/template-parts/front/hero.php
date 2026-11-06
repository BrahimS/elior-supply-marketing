<?php
/**
 * Front page section: hero.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         HERO — Centré immersif + vitrine tableau de bord débordante
         ============================================================ -->
    <section class="hero" id="top" aria-labelledby="hero-title">
      <div class="container hero__center">
        <div class="hero__copy reveal">
          <h1 id="hero-title">
            Vos dotations hospitalières,<br>
            <span class="hero__title-accent">de la commande à la facturation.</span>
          </h1>

          <p class="lead hero__lead">
            Reliez les équipes soignantes, la cuisine centrale et la diététique
            dans un même outil : commandes, préparation, suivi et exports de
            facturation.
          </p>

          <div class="hero__actions">
            <a class="btn btn--accent btn--lg" href="#demo">
              Demander une démonstration
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="13" height="13"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
            <a class="btn btn--ghost-light btn--lg" href="#demonstration">
              <svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true">
                <rect x="3" y="3" width="6" height="6" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.5" />
                <rect x="11" y="3" width="6" height="6" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.5" />
                <rect x="3" y="11" width="6" height="6" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.5" />
                <rect x="11" y="11" width="6" height="6" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.5" />
              </svg>
              Explorer les écrans réels
            </a>
          </div>
        </div>

        <div class="hero__showcase reveal">
          <div class="hero__glow" aria-hidden="true"></div>

          <div class="browser-frame browser-frame--hero">
            <div class="browser-frame__bar" aria-hidden="true">
              <span class="browser-frame__dot browser-frame__dot--red"></span>
              <span class="browser-frame__dot browser-frame__dot--amber"></span>
              <span class="browser-frame__dot browser-frame__dot--green"></span>
              <span class="browser-frame__url" id="hero-browser-url">Dotalix — tableau de bord infirmière (cardiologie)</span>
            </div>
            <img
              class="hero-frame-img"
              id="hero-browser-img"
              src="<?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
              alt="Tableau de bord Dotalix : commandes récentes, actions rapides et statistiques du mois"
              width="1600"
              height="1000"
              fetchpriority="high"
              decoding="async"
            >
            <span class="visually-hidden" id="hero-screen-announcer" role="status"></span>
          </div>

          <!-- Cartes widgets flottantes inspirées des maquettes -->
          <div class="floating-widget floating-widget--top" aria-hidden="true">
            <div class="floating-widget__row">
              <span class="floating-widget__dot floating-widget__dot--gold"></span>
              <div class="floating-widget__lines">
                <span class="floating-widget__title">Bonjour, Marie ! · Cardiologie</span>
                <span class="floating-widget__sub">9 commandes · 224 articles · 4 créneaux/j</span>
              </div>
            </div>
            <div class="floating-widget__pills">
              <span class="mini-pill mini-pill--teal">Soins</span>
              <span class="mini-pill mini-pill--gold">Cuisine</span>
              <span class="mini-pill mini-pill--blue">Diététique</span>
              <span class="mini-pill mini-pill--slate">Admin</span>
            </div>
          </div>

          <div class="floating-widget floating-widget--left" aria-hidden="true">
            <span class="floating-widget__badge">Activité hebdomadaire</span>
            <p class="floating-widget__title">789,10 € TTC à facturer</p>
            <div class="floating-bars">
              <span class="floating-bars__bar" style="--h: 46%"></span>
              <span class="floating-bars__bar" style="--h: 72%"></span>
              <span class="floating-bars__bar" style="--h: 58%"></span>
              <span class="floating-bars__bar floating-bars__bar--accent" style="--h: 88%"></span>
              <span class="floating-bars__bar floating-bars__bar--accent" style="--h: 100%"></span>
            </div>
            <span class="floating-widget__sub">5 services actifs · 29 commandes suivies</span>
          </div>

          <div class="floating-widget floating-widget--right" aria-hidden="true">
            <div class="floating-widget__icon-badge">
              <svg viewBox="0 0 24 24" width="18" height="18">
                <path d="M9 12.5l2 2 4.5-4.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.6" />
              </svg>
            </div>
            <div class="floating-widget__lines">
              <span class="floating-widget__title">File cuisine temps réel</span>
              <span class="floating-widget__sub">7 nouvelles · 2 en prép. · Actualisation 10s</span>
            </div>
          </div>
        </div>

        <!-- Bandeau interactif des 4 espaces métiers sous le tableau de bord -->
        <div class="role-ribbon reveal" aria-label="Prévisualiser les quatre espaces métiers dédiés">
          <p class="role-ribbon__label">Cliquez sur un profil pour prévisualiser son interface réelle</p>
          <ul class="role-ribbon__list" role="list">
            <li>
              <button
                type="button"
                class="role-ribbon__btn is-active"
                data-hero-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-hero-url="Dotalix — tableau de bord infirmière (cardiologie)"
                data-hero-alt="Tableau de bord Infirmière : commandes Cardiologie, actions rapides et statistiques"
              >
                <span class="role-ribbon__dot role-ribbon__dot--teal" aria-hidden="true"></span>
                <span>Équipes soignantes</span>
              </button>
            </li>
            <li>
              <button
                type="button"
                class="role-ribbon__btn"
                data-hero-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-hero-url="Dotalix — file de commandes en cuisine centrale"
                data-hero-alt="File de commandes Responsable Cuisine : tri prioritaire, urgences et actions"
              >
                <span class="role-ribbon__dot role-ribbon__dot--gold" aria-hidden="true"></span>
                <span>Responsables Cuisine</span>
              </button>
            </li>
            <li>
              <button
                type="button"
                class="role-ribbon__btn"
                data-hero-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-hero-url="Dotalix — rapports hebdomadaires &amp; facturation diététique"
                data-hero-alt="Rapports hebdomadaires Diététicienne : 789,10 € à facturer sur 5 services actifs"
              >
                <span class="role-ribbon__dot role-ribbon__dot--blue" aria-hidden="true"></span>
                <span>Suivi Diététique</span>
              </button>
            </li>
            <li>
              <button
                type="button"
                class="role-ribbon__btn"
                data-hero-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-hero-url="Dotalix — gouvernance &amp; journal des actions"
                data-hero-alt="Journal des actions Administrateur : événements horodatés et export CSV"
              >
                <span class="role-ribbon__dot role-ribbon__dot--night" aria-hidden="true"></span>
                <span>Administration &amp; Audit</span>
              </button>
            </li>
          </ul>
          <p class="hero__data-note">
            Captures de l’application — données fictives de démonstration.
          </p>
        </div>
      </div>
    </section>

