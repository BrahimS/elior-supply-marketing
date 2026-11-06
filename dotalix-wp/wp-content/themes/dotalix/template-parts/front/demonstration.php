<?php
/**
 * Front page section: demonstration.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         VIDÉO DE DÉMONSTRATION — Vitrine cinéma interactive + chapitres par profil
         ============================================================ -->
    <section class="section section--video" id="demonstration" aria-labelledby="demo-video-title">
      <div class="container">
        <div class="section-heading section-heading--on-dark">
          <p class="eyebrow eyebrow--on-dark">Démonstration interactive</p>
          <h2 id="demo-video-title">Découvrez Dotalix en action</h2>
          <p class="lead">
            Un aperçu animé construit à partir des captures réelles de
            l’application — données fictives de démonstration — ou la captation
            vidéo complète de 1 min 38.
          </p>
        </div>

        <div class="video-showcase reveal">
          <div class="video-showcase__glow" aria-hidden="true"></div>

          <!-- Barre de sélection du mode : Aperçu animé (captures réelles) vs Vidéo MP4 -->
          <div class="demo-mode-bar">
            <div class="demo-mode-tabs" role="tablist" aria-label="Mode de démonstration">
              <button
                type="button"
                role="tab"
                class="demo-mode-tab is-active"
                id="mode-tab-narrative"
                aria-selected="true"
                aria-controls="narrative-studio"
              ><span aria-hidden="true"></span>✦</span> Aperçu animé (captures réelles)</button>
              <button
                type="button"
                role="tab"
                class="demo-mode-tab"
                id="mode-tab-video"
                aria-selected="false"
                aria-controls="video-mp4-frame"
                tabindex="-1"
              ><span aria-hidden="true">▶</span> Vidéo complète (1 min 38 · MP4)</button>
            </div>

            <div class="narrative-controls" id="narrative-controls">
              <button type="button" class="narrative-ctrl-btn" id="narrative-play-btn">Pause</button>
              <button type="button" class="narrative-ctrl-btn" id="narrative-prev-btn" aria-label="Capture précédente">◀</button>
              <button type="button" class="narrative-ctrl-btn" id="narrative-next-btn" aria-label="Capture suivante">▶</button>
            </div>
          </div>

          <div class="narrative-scene-pills" id="narrative-scene-pills" role="group" aria-label="Accès direct aux 12 écrans réels"></div>

          <div class="video-cinema" id="video-cinema" data-playing="false">
            <div class="video-cinema__topbar">
              <div class="video-cinema__dots" aria-hidden="true">
                <span class="browser-frame__dot browser-frame__dot--red"></span>
                <span class="browser-frame__dot browser-frame__dot--amber"></span>
                <span class="browser-frame__dot browser-frame__dot--green"></span>
              </div>
              <div class="video-cinema__status">
                <span class="video-cinema__live-dot" aria-hidden="true"></span>
                <span id="video-current-chapter">01 / 12 · Portail Multi-Profils</span>
              </div>
              <span class="video-cinema__duration" id="video-topbar-meta">Aperçu animé · Captures réelles (démo)</span>
            </div>

            <!-- MODE A : Aperçu animé des captures réelles (données de démo) -->
            <div
              class="narrative-studio"
              id="narrative-studio"
              role="tabpanel"
              aria-labelledby="mode-tab-narrative"
            >
              <div class="narrative-stage" id="narrative-stage">
                <div class="narrative-slot" id="narrative-slot-0">
                  <div class="browser-frame__bar" aria-hidden="true">
                    <span class="browser-frame__dot browser-frame__dot--red"></span>
                    <span class="browser-frame__dot browser-frame__dot--amber"></span>
                    <span class="browser-frame__dot browser-frame__dot--green"></span>
                    <span class="browser-frame__url" id="narrative-url-0">Dotalix — portail multi-profils</span>
                  </div>
                  <div class="narrative-slot__viewport">
                    <div class="narrative-slot__scroll" id="narrative-scroll-0">
                      <img id="narrative-img-0" src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-role-portal.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-role-portal-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-role-portal-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-role-portal.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px" alt="Portail multi-profils Dotalix : quatre espaces métiers dédiés" width="1600" height="1000" loading="lazy" decoding="async">
                    </div>
                  </div>
                </div>

                <div class="narrative-slot" id="narrative-slot-1" style="transform: translate3d(118%, 0, 0) scale(0.86); opacity: 0;">
                  <div class="browser-frame__bar" aria-hidden="true">
                    <span class="browser-frame__dot browser-frame__dot--red"></span>
                    <span class="browser-frame__dot browser-frame__dot--amber"></span>
                    <span class="browser-frame__dot browser-frame__dot--green"></span>
                    <span class="browser-frame__url" id="narrative-url-1">Dotalix — tableau de bord infirmière</span>
                  </div>
                  <div class="narrative-slot__viewport">
                    <div class="narrative-slot__scroll" id="narrative-scroll-1">
                      <img id="narrative-img-1" src="<?php echo esc_url( dotalix_asset_base() ); ?>images/full-nurse-dashboard.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/full-nurse-dashboard-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/full-nurse-dashboard-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/full-nurse-dashboard.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px" alt="Tableau de bord infirmière : commandes récentes et statistiques du mois" width="1600" height="1000" loading="lazy" decoding="async">
                    </div>
                  </div>
                </div>

                <button type="button" class="media-zoom media-zoom--stage" data-zoom-narrative aria-label="Agrandir la capture affichée">
                  <svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">
                    <path d="M8 3.5H3.5V8M12 3.5h4.5V8M8 16.5H3.5V12M12 16.5h4.5V12" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  Agrandir
                </button>
              </div>

              <div class="narrative-caption-pill" aria-live="polite">
                <span class="narrative-caption-pill__step" id="narrative-cap-step">01 / 12</span>
                <span class="narrative-caption-pill__tag" id="narrative-cap-tag">PORTAIL MULTI-PROFILS</span>
                <span class="narrative-caption-pill__text" id="narrative-cap-text">Un espace de travail dédié pour chaque métier de l’hôpital.</span>
              </div>
            </div>

            <!-- MODE B : Lecteur Vidéo HTML5 (1 min 38 · demo.mp4) -->
            <div
              class="video-frame"
              id="video-mp4-frame"
              role="tabpanel"
              aria-labelledby="mode-tab-video"
              hidden
            >
              <!-- Captation réelle de l’application en production.
                   Pour remplacer la vidéo : déposer un nouveau
                   <?php echo esc_url( dotalix_asset_base() ); ?>videos/demo.mp4 (16:9, H.264) et mettre à jour
                   <?php echo esc_url( dotalix_asset_base() ); ?>videos/demo.vtt + la transcription ci-dessous. -->
              <video
                class="video-frame__player"
                id="demo-video"
                controls
                preload="none"
                playsinline
                poster="<?php echo esc_url( dotalix_asset_base() ); ?>images/video-poster.webp"
              >
                <source src="<?php echo esc_url( dotalix_asset_base() ); ?>videos/demo.mp4" type="video/mp4">
                <track
                  kind="captions"
                  srclang="fr"
                  label="Français"
                  src="<?php echo esc_url( dotalix_asset_base() ); ?>videos/demo.vtt"
                  default
                >
                Votre navigateur ne prend pas en charge la lecture vidéo HTML5.
              </video>

              <!-- Overlay d’accueil premium (masqué dès la lecture) -->
              <div class="video-overlay" id="video-overlay">
                <button
                  type="button"
                  class="video-overlay__play"
                  id="video-play-trigger"
                  aria-label="Lancer la vidéo de démonstration complète (1 minute 38)"
                >
                  <span class="video-overlay__play-ring" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="26" height="26">
                      <path d="M8.5 6.5l10 5.5-10 5.5V6.5z" fill="currentColor" />
                    </svg>
                  </span>
                  <span class="video-overlay__play-copy">
                    <strong>Lancer la démonstration</strong>
                    <span>Captation réelle de la plateforme · 1 min 38</span>
                  </span>
                </button>
              </div>
            </div>
          </div>

          <!-- Barre de chapitres interactifs synchronisée avec le parcours animé et la vidéo -->
          <div
            class="video-chapters"
            role="group"
            aria-label="Chapitres de la démonstration par profil métier"
          >
            <button
              type="button"
              class="video-chapter is-active"
              data-chapter-start="3.5"
              data-chapter-end="34.8"
              data-narrative-scene="1"
              data-chapter-label="Profil Infirmière — Catalogue, panier et suivi"
              aria-current="step"
            >
              <div class="video-chapter__head">
                <span class="video-chapter__badge video-chapter__badge--teal">01 · Infirmière</span>
                <span class="video-chapter__time">Écrans 01–05</span>
              </div>
              <strong class="video-chapter__title">Commande &amp; suivi</strong>
              <span class="video-chapter__desc">Dashboard, catalogue, panier, créneau et bon PDF</span>
              <span class="video-chapter__progress" aria-hidden="true">
                <span class="video-chapter__progress-bar"></span>
              </span>
            </button>

            <button
              type="button"
              class="video-chapter"
              data-chapter-start="34.8"
              data-chapter-end="62.4"
              data-narrative-scene="5"
              data-chapter-label="Profil Responsable Cuisine — File de commandes et préparation"
            >
              <div class="video-chapter__head">
                <span class="video-chapter__badge video-chapter__badge--amber">02 · Cuisine</span>
                <span class="video-chapter__time">Écrans 06–09</span>
              </div>
              <strong class="video-chapter__title">Traitement &amp; Tarifs</strong>
              <span class="video-chapter__desc">File prioritaire, ajustement, checklist et marges TTC</span>
              <span class="video-chapter__progress" aria-hidden="true">
                <span class="video-chapter__progress-bar"></span>
              </span>
            </button>

            <button
              type="button"
              class="video-chapter"
              data-chapter-start="62.4"
              data-chapter-end="78.3"
              data-narrative-scene="9"
              data-chapter-label="Profil Diététicienne — Rapports hebdomadaires et analyses"
            >
              <div class="video-chapter__head">
                <span class="video-chapter__badge video-chapter__badge--blue">03 · Diététicienne</span>
                <span class="video-chapter__time">Écrans 10–11</span>
              </div>
              <strong class="video-chapter__title">Suivi &amp; Facturation</strong>
              <span class="video-chapter__desc">Rapports hebdomadaires (789,10 €) et zoom par service</span>
              <span class="video-chapter__progress" aria-hidden="true">
                <span class="video-chapter__progress-bar"></span>
              </span>
            </button>

            <button
              type="button"
              class="video-chapter"
              data-chapter-start="78.3"
              data-chapter-end="98.5"
              data-narrative-scene="11"
              data-chapter-label="Profil Administrateur — Utilisateurs, services et audit"
            >
              <div class="video-chapter__head">
                <span class="video-chapter__badge video-chapter__badge--purple">04 · Administrateur</span>
                <span class="video-chapter__time">Écran 12</span>
              </div>
              <strong class="video-chapter__title">Administration &amp; audit</strong>
              <span class="video-chapter__desc">Utilisateurs, 8 services hospitaliers et journal des actions</span>
              <span class="video-chapter__progress" aria-hidden="true">
                <span class="video-chapter__progress-bar"></span>
              </span>
            </button>
          </div>

          <div class="video-showcase__footer">
            <details class="video-transcript">
              <summary>Lire la transcription complète de la vidéo</summary>
              <div class="video-transcript__body">
                <p>
                  La vidéo présente les parcours réels de la plateforme, profil
                  par profil, capturés dans l’application en production.
                </p>
                <p>
                  <strong>Infirmière (00:03)</strong> — Le tableau de bord affiche les
                  commandes récentes et les statistiques du mois. Depuis le
                  catalogue, l’utilisatrice recherche un produit, filtre par
                  catégorie et ajoute des articles au panier. Elle finalise la
                  commande en renseignant le service de destination, la date et
                  le créneau de livraison, puis suit ses commandes et leur statut
                  de traitement.
                </p>
                <p>
                  <strong>Responsable Cuisine (00:35)</strong> — La file de commandes
                  liste les demandes avec leur statut, des filtres et une
                  actualisation automatique. Le responsable ouvre l’ajustement
                  d’une commande, consulte la file de préparation (checklist par
                  commande), gère le catalogue (prix d’achat, de vente, marges)
                  et consulte les rapports d’activité.
                </p>
                <p>
                  <strong>Diététicienne (01:02)</strong> — Les rapports hebdomadaires
                  présentent les commandes traitées, les montants à facturer et
                  les répartitions par catégorie, avec le détail par service.
                </p>
                <p>
                  <strong>Administrateur (01:18)</strong> — L’interface d’administration
                  permet de gérer les utilisateurs et leurs rôles, de configurer
                  les services de l’établissement et de consulter le journal
                  d’audit, où chaque action est tracée et exportable.
                </p>
              </div>
            </details>

            <a class="btn btn--accent" href="#demo">
              Planifier une démo personnalisée
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
        </div>
      </div>
    </section>

