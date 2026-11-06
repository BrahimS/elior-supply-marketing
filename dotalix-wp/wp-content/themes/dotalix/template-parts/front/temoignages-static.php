<?php
/**
 * Front page section: temoignages.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         TÉMOIGNAGES — section masquée en attendant des retours validés.
         Pour la réactiver : retirer l’attribut `hidden` ci-dessous et
         rétablir les liens « Témoignages » dans la navigation et le footer.
         ============================================================ -->
    <section class="section" id="temoignages" aria-labelledby="testimonials-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">Témoignages</p>
          <h2 id="testimonials-title">Les retours du terrain comptent</h2>
          <p class="lead">
            Nous recueillons actuellement les retours des équipes qui utilisent
            la plateforme. Les témoignages ci-dessous seront publiés après
            validation par leurs auteurs.
          </p>
        </div>

        <ul class="testimonials__grid" role="list">
          <li class="testimonial-card testimonial-card--pending reveal">
            <div class="testimonial-card__top">
              <svg class="testimonial-card__quote" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
                <path d="M9.5 7C6.5 8.3 5 10.4 5 13.6V17h5v-5H7.4c.2-1.7 1-2.8 2.6-3.6L9.5 7zM18.5 7c-3 1.3-4.5 3.4-4.5 6.6V17h5v-5h-2.6c.2-1.7 1-2.8 2.6-3.6L18.5 7z" fill="currentColor" />
              </svg>
              <p class="testimonial-card__status">Témoignage en cours de collecte</p>
            </div>
            <p class="testimonial-card__slot">
              Retour d’expérience attendu : utilisation du catalogue et du
              suivi des commandes au quotidien.
            </p>
            <footer class="testimonial-card__footer">
              <span class="testimonial-card__avatar testimonial-card__avatar--teal" aria-hidden="true">IN</span>
              <span>
                <span class="testimonial-card__name">Profil visé</span>
                <span class="testimonial-card__role">Infirmière · établissement hospitalier</span>
              </span>
            </footer>
          </li>

          <li class="testimonial-card testimonial-card--pending reveal">
            <div class="testimonial-card__top">
              <svg class="testimonial-card__quote" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
                <path d="M9.5 7C6.5 8.3 5 10.4 5 13.6V17h5v-5H7.4c.2-1.7 1-2.8 2.6-3.6L9.5 7zM18.5 7c-3 1.3-4.5 3.4-4.5 6.6V17h5v-5h-2.6c.2-1.7 1-2.8 2.6-3.6L18.5 7z" fill="currentColor" />
              </svg>
              <p class="testimonial-card__status">Témoignage en cours de collecte</p>
            </div>
            <p class="testimonial-card__slot">
              Retour d’expérience attendu : organisation du traitement des
              commandes en vue Kanban.
            </p>
            <footer class="testimonial-card__footer">
              <span class="testimonial-card__avatar testimonial-card__avatar--amber" aria-hidden="true">RC</span>
              <span>
                <span class="testimonial-card__name">Profil visé</span>
                <span class="testimonial-card__role">Responsable de cuisine · restauration hospitalière</span>
              </span>
            </footer>
          </li>

          <li class="testimonial-card testimonial-card--pending reveal">
            <div class="testimonial-card__top">
              <svg class="testimonial-card__quote" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
                <path d="M9.5 7C6.5 8.3 5 10.4 5 13.6V17h5v-5H7.4c.2-1.7 1-2.8 2.6-3.6L9.5 7zM18.5 7c-3 1.3-4.5 3.4-4.5 6.6V17h5v-5h-2.6c.2-1.7 1-2.8 2.6-3.6L18.5 7z" fill="currentColor" />
              </svg>
              <p class="testimonial-card__status">Témoignage en cours de collecte</p>
            </div>
            <p class="testimonial-card__slot">
              Retour d’expérience attendu : pilotage de l’activité et accès
              aux rapports.
            </p>
            <footer class="testimonial-card__footer">
              <span class="testimonial-card__avatar testimonial-card__avatar--blue" aria-hidden="true">RE</span>
              <span>
                <span class="testimonial-card__name">Profil visé</span>
                <span class="testimonial-card__role">Responsable d’établissement · direction</span>
              </span>
            </footer>
          </li>
        </ul>
      </div>
    </section>

