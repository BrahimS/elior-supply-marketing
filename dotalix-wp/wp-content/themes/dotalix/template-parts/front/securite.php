<?php
/**
 * Front page section: securite.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         CONFIANCE & SÉCURITÉ — Mise en page split + grille (inspiré image 3)
         ============================================================ -->
    <section class="section section--alt" id="securite" aria-labelledby="trust-title">
      <div class="container trust-layout">
        <div class="trust-layout__intro reveal">
          <p class="eyebrow">Confiance &amp; sécurité</p>
          <h2 id="trust-title">Une solution pensée pour les environnements exigeants</h2>
          <p class="lead">
            Chaque action critique — création de commande, changement de statut,
            ajustement de stock ou modification tarifaire — est consignée dans
            un journal des actions horodaté, consultable et exportable en CSV.
          </p>
          <div class="trust-AuditPreview">
            <img
              src="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp" srcset="<?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-800w.webp 800w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit-1200w.webp 1200w, <?php echo esc_url( dotalix_asset_base() ); ?>images/feature-admin-audit.webp 2400w" sizes="(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px"
              alt="Aperçu du journal des actions horodaté Dotalix"
              width="800"
              height="500"
              loading="lazy"
            >
            <span class="trust-AuditPreview__pill">
              Journal des actions horodaté
            </span>
          </div>
          <a class="btn btn--accent" href="#demo">
            Échanger avec l’équipe
            <span class="btn__icon-circle" aria-hidden="true">
              <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </a>
        </div>

        <ul class="trust__grid" role="list">
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--teal" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M7 11V8a5 5 0 0110 0v3" fill="none" stroke="currentColor"
                  stroke-width="1.7" stroke-linecap="round" />
                <rect x="5" y="11" width="14" height="9" rx="2" fill="none"
                  stroke="currentColor" stroke-width="1.7" />
              </svg>
            </span>
            <h3>Gestion des accès</h3>
            <p>Chaque utilisateur se connecte avec ses identifiants, dans un espace adapté à son profil.</p>
          </li>
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--amber" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24">
                <circle cx="9" cy="8.5" r="3" fill="none" stroke="currentColor"
                  stroke-width="1.7" />
                <path d="M3.5 19.5c.7-3 2.8-5 5.5-5s4.8 2 5.5 5M15.5 5.6a3 3 0 010 5.8M17.8 14.8c1.7.7 2.8 2.2 3.2 4.2"
                  fill="none" stroke="currentColor" stroke-width="1.7"
                  stroke-linecap="round" />
              </svg>
            </span>
            <h3>Rôles utilisateurs</h3>
            <p>Quatre profils distincts — administrateur, infirmière, responsable cuisine, diététicienne — avec des espaces dédiés.</p>
          </li>
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--purple" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M6 3.5h9L19 7.5V20H6z" fill="none" stroke="currentColor"
                  stroke-width="1.7" stroke-linejoin="round" />
                <path d="M9.5 12h5M9.5 15.5h5M9.5 8.5h2" stroke="currentColor"
                  stroke-width="1.7" stroke-linecap="round" />
              </svg>
            </span>
            <h3>Fonctions d’audit</h3>
            <p>L’administrateur dispose de fonctions d’audit pour suivre l’activité de la plateforme.</p>
          </li>
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--blue" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M6.5 18.5h11a4 4 0 00.8-7.9 5.5 5.5 0 00-10.8-1.2 3.8 3.8 0 00-1 9.1z"
                  fill="none" stroke="currentColor" stroke-width="1.7"
                  stroke-linejoin="round" />
              </svg>
            </span>
            <h3>Hébergement</h3>
            <p>Application web hébergée dans le cloud, accessible depuis un navigateur sans installation locale.</p>
          </li>
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--green" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M12 3l7 3v5c0 4.4-2.9 7.6-7 9-4.1-1.4-7-4.6-7-9V6l7-3z"
                  fill="none" stroke="currentColor" stroke-width="1.7"
                  stroke-linejoin="round" />
              </svg>
            </span>
            <h3>Pratiques de sécurité</h3>
            <p>Connexion par e-mail et mot de passe, réinitialisation sécurisée et échanges servis en HTTPS.</p>
          </li>
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--teal" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor"
                  stroke-width="1.7" />
                <path d="M8.5 12.2l2.3 2.3 4.7-5" fill="none" stroke="currentColor"
                  stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <h3>Confidentialité</h3>
            <p>Les données sont associées à des comptes et à des rôles. La politique de confidentialité détaillera les traitements avant publication.</p>
          </li>
        </ul>
      </div>
    </section>

