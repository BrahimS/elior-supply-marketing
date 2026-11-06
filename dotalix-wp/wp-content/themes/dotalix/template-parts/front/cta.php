<?php
/**
 * Front page section: cta.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         CTA FINAL — Carte bannière arrondie avec cercles concentriques (image 1)
         ============================================================ -->
    <section class="cta-banner-wrap" aria-labelledby="cta-title">
      <div class="container">
        <div class="cta-final reveal">
          <span class="cta-final__ring cta-final__ring--left" aria-hidden="true"></span>
          <span class="cta-final__ring cta-final__ring--right" aria-hidden="true"></span>

          <div class="cta-final__inner">
            <h2 id="cta-title">
              Découvrez ce qu’Dotalix peut apporter à votre organisation
            </h2>
            <p>
              Échangeons sur vos besoins et explorons les possibilités de la
              plateforme pour vos équipes.
            </p>
            <div class="cta-final__actions">
              <a class="btn btn--accent btn--lg" href="#demo">
                Demander une démonstration
                <span class="btn__icon-circle" aria-hidden="true">
                  <svg viewBox="0 0 16 16" width="13" height="13"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
              </a>
              <a class="btn btn--ghost-light btn--lg" href="mailto:<?php echo esc_html( dotalix_contact_email() ); ?>">
                Nous contacter
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

