<?php
/**
 * Front page section: fonctionnement.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         COMMENT ÇA MARCHE — Cartes décalées en escalier (inspiré image 1)
         ============================================================ -->
    <section class="section section--warm" id="fonctionnement" aria-labelledby="steps-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">Comment ça marche</p>
          <h2 id="steps-title">Trois étapes, un parcours clair</h2>
          <p class="lead">
            De la saisie de la dotation par le service de soins jusqu’au suivi
            des livraisons et des rapports d’activité.
          </p>
        </div>

        <ol class="steps-staggered reveal" role="list">
          <li class="step-card step-card--1">
            <span class="step-card__icon step-card__icon--teal" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22">
                <path d="M6 6h15l-1.5 8.5h-12L6 3.5H3.5" fill="none"
                  stroke="currentColor" stroke-width="1.7"
                  stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="9" cy="20" r="1.4" fill="currentColor" />
                <circle cx="17" cy="20" r="1.4" fill="currentColor" />
              </svg>
            </span>
            <div class="step-card__body">
              <h3>1. Commander</h3>
              <p>L’utilisateur habilité prépare sa commande dans le catalogue et la soumet.</p>
            </div>
          </li>

          <li class="step-card step-card--2">
            <span class="step-card__icon step-card__icon--amber" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22">
                <path d="M4 6h4.5v12H4zM9.8 6h4.5v12H9.8zM15.6 6H20v12h-4.4z"
                  fill="none" stroke="currentColor" stroke-width="1.7"
                  stroke-linejoin="round" />
              </svg>
            </span>
            <div class="step-card__body">
              <h3>2. Traiter</h3>
              <p>Les équipes concernées consultent et traitent les commandes selon le processus configuré.</p>
            </div>
          </li>

          <li class="step-card step-card--3">
            <span class="step-card__icon step-card__icon--blue" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22">
                <path d="M4 19V9M10 19V5M16 19v-8M21 19H3" fill="none"
                  stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
              </svg>
            </span>
            <div class="step-card__body">
              <h3>3. Suivre</h3>
              <p>Les utilisateurs suivent les commandes et consultent les rapports disponibles.</p>
            </div>
          </li>
        </ol>
      </div>
    </section>

