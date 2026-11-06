<?php
/**
 * Front page section: fonctionnalites.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         FONCTIONNALITÉS PAR PROFIL MÉTIER
         ============================================================ -->
    <section class="section" id="fonctionnalites" aria-labelledby="features-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">Fonctionnalités</p>
          <h2 id="features-title">Une expérience adaptée à chaque métier</h2>
          <p class="lead">
            Dotalix propose un espace de travail dédié à chaque profil de
            l’établissement, avec les fonctionnalités qui correspondent à son rôle.
          </p>
        </div>

        <!-- Infirmière -->
        <article class="feature reveal" data-role-gallery>
          <div class="feature__copy">
            <p class="feature__role">Infirmière &amp; Cadres de soins</p>
            <h3>Commander et renouveler la dotation du service en toute simplicité</h3>
            <p>
              Un parcours inspiré du e-commerce et pensé pour le rythme des
              unités de soins : parcourir le catalogue illustré, choisir un
              créneau horaire valide, soumettre la demande et télécharger le bon
              PDF avec QR code.
            </p>
            <ul class="feature__list" role="list">
              <li>Catalogue visuel de 20+ références avec stock en direct</li>
              <li>Planification par créneau (08h–10h à 16h–18h) &amp; niveau d’urgence</li>
              <li>Suivi horodaté pas à pas et relance en 1 clic</li>
            </ul>
            <a class="btn btn--accent" href="#demo">
              Découvrir l’espace Soins
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
          <div class="feature__stage">
            <div class="feature__screen-tabs" role="tablist" aria-label="Écrans de l’espace Infirmière">
              <button
                type="button"
                id="tab-nurse-1"
                role="tab"
                aria-selected="true"
                aria-controls="panel-nurse"
                class="feature__screen-tab is-active"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — catalogue produits illustré"
                data-screen-alt="Catalogue produits Dotalix : recherche, filtres par famille et ajout au panier"
                data-screen-caption="Catalogue dotation : filtres par famille (Alimentaire, Boissons, Médical) et ajout rapide au panier."
              >01 · Catalogue</button>
              <button
                type="button"
                id="tab-nurse-2"
                role="tab"
                aria-selected="false"
                aria-controls="panel-nurse"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/hero-dashboard.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — tableau de bord cardiologie"
                data-screen-alt="Tableau de bord infirmière : commandes du service Cardiologie, statistiques et actions rapides"
                data-screen-caption="Tableau de bord infirmier : 9 commandes passées, 224 articles et renouvellement en 1 clic."
              >02 · Dashboard</button>
              <button
                type="button"
                id="tab-nurse-3"
                role="tab"
                aria-selected="false"
                aria-controls="panel-nurse"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-checkout.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-checkout-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-checkout-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-checkout.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — planification &amp; créneaux de livraison"
                data-screen-alt="Validation de commande : service de destination, créneaux horaires et niveau de priorité"
                data-screen-caption="Validation de commande : sélection du service, contrôle des créneaux horaires et priorité (Standard, Urgent, Urgence)."
              >03 · Créneaux &amp; Priorité</button>
              <button
                type="button"
                id="tab-nurse-4"
                role="tab"
                aria-selected="false"
                aria-controls="panel-nurse"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-timeline.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-timeline-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-timeline-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-timeline.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — suivi commande &amp; bon PDF / QR"
                data-screen-alt="Suivi de commande : timeline horodatée, ajustement cuisine et bon de livraison PDF"
                data-screen-caption="Traçabilité de bout en bout : timeline horodatée, bandeau d’ajustement cuisine et bon de livraison PDF."
              >04 · Suivi &amp; PDF</button>
            </div>
            <div
              class="feature__panel"
              id="panel-nurse"
              role="tabpanel"
              tabindex="0"
              aria-labelledby="tab-nurse-1"
            >
            <div class="feature__media">
              <div class="browser-frame__bar" aria-hidden="true">
                <span class="browser-frame__dot browser-frame__dot--red"></span>
                <span class="browser-frame__dot browser-frame__dot--amber"></span>
                <span class="browser-frame__dot browser-frame__dot--green"></span>
                <span class="browser-frame__url" data-role-url>Dotalix — catalogue produits illustré</span>
              </div>
              <img
                data-role-img
                src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                alt="Catalogue produits Dotalix : recherche, catégories et ajout au panier"
                width="1600"
                height="1000"
                loading="lazy"
              >
              <button type="button" class="media-zoom" data-zoom aria-label="Agrandir la capture">
                <svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">
                  <path d="M8 3.5H3.5V8M12 3.5h4.5V8M8 16.5H3.5V12M12 16.5h4.5V12" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Agrandir
              </button>
            </div>
            <p class="feature__caption-bar" data-role-caption>
              <strong>Capture réelle :</strong> Catalogue dotation : filtres par famille (Alimentaire, Boissons, Médical) et ajout rapide au panier.
            </p>
            </div>
            <div class="feature__subcard" aria-hidden="true">
              <img
                src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-orders.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-orders-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-orders-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-nurse-orders.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                alt=""
                width="800"
                height="500"
                loading="lazy"
              >
              <span class="feature__subcard-caption">Historique &amp; suivi en temps réel</span>
            </div>
          </div>
        </article>

        <!-- Responsable Cuisine -->
        <article class="feature feature--reverse reveal" data-role-gallery>
          <div class="feature__copy">
            <p class="feature__role feature__role--amber">Responsable Cuisine &amp; Préparateur</p>
            <h3>Une tour de contrôle temps réel pour absorber les pics d’activité</h3>
            <p>
              File de commandes triée automatiquement par niveau d’urgence et
              créneau de livraison, pointage numérique ligne à ligne sur
              tablette, ajustement côte à côte sans altérer la demande initiale
              et gestion des marges TTC.
            </p>
            <ul class="feature__list" role="list">
              <li>File prioritaire actualisée toutes les 10s + commandes manuelles</li>
              <li>Ajustement côte à côte &amp; exemption de facturation motivée</li>
              <li>Checklist préparation numérique &amp; tarification planifiée</li>
            </ul>
            <a class="btn btn--accent" href="#demo">
              Découvrir l’espace Cuisine
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
          <div class="feature__stage">
            <div class="feature__screen-tabs" role="tablist" aria-label="Écrans de l’espace Cuisine">
              <button
                type="button"
                id="tab-cuisine-1"
                role="tab"
                aria-selected="true"
                aria-controls="panel-cuisine"
                class="feature__screen-tab is-active"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — file de commandes en cuisine centrale"
                data-screen-alt="File de commandes cuisine : filtres, badges d’urgence et actions"
                data-screen-caption="File prioritaire temps réel : 7 nouvelles commandes, 2 en préparation, badges URGENCE / URGENT et actions groupées."
              >01 · File Prioritaire</button>
              <button
                type="button"
                id="tab-cuisine-2"
                role="tab"
                aria-selected="false"
                aria-controls="panel-cuisine"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-adjust.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-adjust-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-adjust-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-adjust.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — ajustement côte à côte &amp; facturation"
                data-screen-alt="Ajustement de commande : demande initiale conservée et quantités ajustées"
                data-screen-caption="Ajustement sans altération : commande originale conservée à gauche, quantités ajustées à droite et option Hors facturation."
              >02 · Ajustement</button>
              <button
                type="button"
                id="tab-cuisine-3"
                role="tab"
                aria-selected="false"
                aria-controls="panel-cuisine"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-checklist.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-checklist-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-checklist-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-checklist.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — checklist numérique préparateur"
                data-screen-alt="Checklist de préparation numérique : pointage article par article"
                data-screen-caption="Checklist zéro papier : pointage article par article avec remarques de lot et validation de remise au service."
              >03 · Checklist</button>
              <button
                type="button"
                id="tab-cuisine-4"
                role="tab"
                aria-selected="false"
                aria-controls="panel-cuisine"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-pricing.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-pricing-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-pricing-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-pricing.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — gestion produits, marges &amp; tarifs planifiés"
                data-screen-alt="Gestion tarifaire : prix TTC, marges et revalorisation planifiée"
                data-screen-caption="Gestion tarifaire TTC : calcul automatique des marges (17%) et revalorisation planifiée (4,90 € dès le 31/10/2026)."
              >04 · Marges &amp; Prix</button>
            </div>
            <div
              class="feature__panel"
              id="panel-cuisine"
              role="tabpanel"
              tabindex="0"
              aria-labelledby="tab-cuisine-1"
            >
            <div class="feature__media">
              <div class="browser-frame__bar" aria-hidden="true">
                <span class="browser-frame__dot browser-frame__dot--red"></span>
                <span class="browser-frame__dot browser-frame__dot--amber"></span>
                <span class="browser-frame__dot browser-frame__dot--green"></span>
                <span class="browser-frame__url" data-role-url>Dotalix — file de commandes en cuisine centrale</span>
              </div>
              <img
                data-role-img
                src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-kitchen.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                alt="File de commandes côté cuisine : statuts, filtres, impression et ajustements"
                width="1600"
                height="1000"
                loading="lazy"
              >
              <button type="button" class="media-zoom" data-zoom aria-label="Agrandir la capture">
                <svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">
                  <path d="M8 3.5H3.5V8M12 3.5h4.5V8M8 16.5H3.5V12M12 16.5h4.5V12" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Agrandir
              </button>
            </div>
            <p class="feature__caption-bar" data-role-caption>
              <strong>Capture réelle :</strong> File prioritaire temps réel : 7 nouvelles commandes, 2 en préparation, badges URGENCE / URGENT et actions groupées.
            </p>
            </div>
            <div class="feature__floating-badge" aria-hidden="true">
              <span class="feature__floating-dot"></span>
              <div>
                <strong>Étapes &amp; Priorités</strong>
                <span>Urgence · En préparation · Livré</span>
              </div>
            </div>
          </div>
        </article>

        <!-- Diététicienne -->
        <article class="feature reveal" data-role-gallery>
          <div class="feature__copy">
            <p class="feature__role feature__role--blue">Diététicienne &amp; Contrôle de gestion</p>
            <h3>De la consommation par service à l’export comptable Excel en un clic</h3>
            <p>
              Analysez chaque semaine les dotations livrées (Alimentaire,
              Non-Alimentaire, Alcool) par unité de soins, isolez les commandes
              hors facturation avec leur motif et exportez un classeur Excel
              multi-onglets prêt pour la comptabilité.
            </p>
            <ul class="feature__list" role="list">
              <li>Graphiques comparatifs par service &amp; répartition par catégorie</li>
              <li>Zoom granulaire par unité hospitalière (ex. Cardiologie · 220,30 €)</li>
              <li>Export Excel (.xlsx) immédiat &amp; envoi hebdomadaire automatisé</li>
            </ul>
            <a class="btn btn--accent" href="#demo">
              Découvrir l’espace Diététique
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
          <div class="feature__stage">
            <div class="feature__screen-tabs" role="tablist" aria-label="Écrans de l’espace Diététicienne">
              <button
                type="button"
                id="tab-diet-1"
                role="tab"
                aria-selected="true"
                aria-controls="panel-diet"
                class="feature__screen-tab is-active"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — rapports hebdomadaires &amp; facturation"
                data-screen-alt="Rapports hebdomadaires diététique : montants à facturer et répartition par catégorie"
                data-screen-caption="Synthèse hebdomadaire : 11 commandes livrées, 5 services actifs, 789,10 € TTC à facturer et export Excel en 1 clic."
              >01 · Vue Hebdomadaire (789,10 €)</button>
              <button
                type="button"
                id="tab-diet-2"
                role="tab"
                aria-selected="false"
                aria-controls="panel-diet"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-ward.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-ward-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-ward-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-ward.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — détail granulaire service cardiologie"
                data-screen-alt="Détail par service : dotations livrées en Cardiologie et ventilation quotidienne"
                data-screen-caption="Contrôle de gestion par service : détail de chaque commande livrée en Cardiologie (220,30 € TTC) et ventilation quotidienne."
              >02 · Détail par Service (Cardiologie)</button>
            </div>
            <div
              class="feature__panel"
              id="panel-diet"
              role="tabpanel"
              tabindex="0"
              aria-labelledby="tab-diet-1"
            >
            <div class="feature__media">
              <div class="browser-frame__bar" aria-hidden="true">
                <span class="browser-frame__dot browser-frame__dot--red"></span>
                <span class="browser-frame__dot browser-frame__dot--amber"></span>
                <span class="browser-frame__dot browser-frame__dot--green"></span>
                <span class="browser-frame__url" data-role-url>Dotalix — rapports hebdomadaires &amp; facturation</span>
              </div>
              <img
                data-role-img
                src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-dietitian.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                alt="Rapports hebdomadaires de la diététicienne : commandes traitées, montants à facturer et répartition par catégorie"
                width="1600"
                height="1000"
                loading="lazy"
              >
              <button type="button" class="media-zoom" data-zoom aria-label="Agrandir la capture">
                <svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">
                  <path d="M8 3.5H3.5V8M12 3.5h4.5V8M8 16.5H3.5V12M12 16.5h4.5V12" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Agrandir
              </button>
            </div>
            <p class="feature__caption-bar" data-role-caption>
              <strong>Capture réelle :</strong> Synthèse hebdomadaire : 11 commandes livrées, 5 services actifs, 789,10 € TTC à facturer et export Excel en 1 clic.
            </p>
            </div>
            <div class="feature__floating-badge" aria-hidden="true">
              <span class="feature__floating-dot feature__floating-dot--blue"></span>
              <div>
                <strong>Refacturation TTC</strong>
                <span>51% Alimentaire · 49% Non-Alim.</span>
              </div>
            </div>
          </div>
        </article>

        <!-- Administrateur -->
        <article class="feature feature--reverse reveal" data-role-gallery>
          <div class="feature__copy">
            <p class="feature__role feature__role--night">Administrateur &amp; Direction SIH</p>
            <h3>Une gouvernance centralisée et un journal des actions horodaté</h3>
            <p>
              Gérez les comptes du personnel, le référentiel des services
              hospitaliers (bâtiments, étages, médecins responsables), les
              créneaux de livraison et le journal des actions horodaté.
            </p>
            <ul class="feature__list" role="list">
              <li>Annuaire des utilisateurs, affectation des rôles et invitations</li>
              <li>Référentiel des 8 services hospitaliers &amp; créneaux horaires</li>
              <li>Journal des actions (100+ événements) consultable et exportable en CSV</li>
            </ul>
            <a class="btn btn--accent" href="#demo">
              Découvrir l’espace Administration
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
          <div class="feature__stage">
            <div class="feature__screen-tabs" role="tablist" aria-label="Écrans de l’espace Administrateur">
              <button
                type="button"
                id="tab-admin-1"
                role="tab"
                aria-selected="true"
                aria-controls="panel-admin"
                class="feature__screen-tab is-active"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — administration des utilisateurs et rôles"
                data-screen-alt="Administration des utilisateurs : comptes, rôles et affectations par service"
                data-screen-caption="Gestion des accès : 10 comptes collaborateurs répartis sur 5 rôles avec activation/désactivation immédiate."
              >01 · Utilisateurs</button>
              <button
                type="button"
                id="tab-admin-2"
                role="tab"
                aria-selected="false"
                aria-controls="panel-admin"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-services.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-services-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-services-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-services.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — référentiel des services hospitaliers"
                data-screen-alt="Référentiel des services hospitaliers : localisation, responsables et effectifs"
                data-screen-caption="Référentiel hospitalier : 8 services configurés avec localisation (Bâtiment/Étage), responsable médical et effectifs."
              >02 · Services Hospitaliers</button>
              <button
                type="button"
                id="tab-admin-3"
                role="tab"
                aria-selected="false"
                aria-controls="panel-admin"
                tabindex="-1"
                class="feature__screen-tab"
                data-screen-src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                data-screen-url="Dotalix — journal des actions horodaté"
                data-screen-alt="Journal des actions : événements horodatés, recherche et export CSV"
                data-screen-caption="Journal des actions : recherche instantanée par acteur ou commande, filtre par entité et export CSV."
              >03 · Journal d’Audit</button>
            </div>
            <div
              class="feature__panel"
              id="panel-admin"
              role="tabpanel"
              tabindex="0"
              aria-labelledby="tab-admin-1"
            >
            <div class="feature__media">
              <div class="browser-frame__bar" aria-hidden="true">
                <span class="browser-frame__dot browser-frame__dot--red"></span>
                <span class="browser-frame__dot browser-frame__dot--amber"></span>
                <span class="browser-frame__dot browser-frame__dot--green"></span>
                <span class="browser-frame__url" data-role-url>Dotalix — administration des utilisateurs et rôles</span>
              </div>
              <img
                data-role-img
                src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                alt="Administration Dotalix : gestion des utilisateurs, de leurs rôles et de leurs services"
                width="1600"
                height="1000"
                loading="lazy"
              >
              <button type="button" class="media-zoom" data-zoom aria-label="Agrandir la capture">
                <svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true">
                  <path d="M8 3.5H3.5V8M12 3.5h4.5V8M8 16.5H3.5V12M12 16.5h4.5V12" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Agrandir
              </button>
            </div>
            <p class="feature__caption-bar" data-role-caption>
              <strong>Capture réelle :</strong> Gestion des accès : 10 comptes collaborateurs répartis sur 5 rôles avec activation/désactivation immédiate.
            </p>
            </div>
            <div class="feature__subcard feature__subcard--left" aria-hidden="true">
              <img
                src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
                alt=""
                width="800"
                height="500"
                loading="lazy"
              >
              <span class="feature__subcard-caption">Journal des actions horodaté</span>
            </div>
          </div>
        </article>
      </div>
    </section>

