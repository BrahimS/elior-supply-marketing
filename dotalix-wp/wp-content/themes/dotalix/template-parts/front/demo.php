<?php
/**
 * Front page section: demo.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         FORMULAIRE DE DEMANDE DE DÉMONSTRATION
         ============================================================ -->
    <section class="section section--alt" id="demo" aria-labelledby="demo-form-title">
      <div class="container container--narrow">
        <div class="section-heading">
          <p class="eyebrow">Contact</p>
          <h2 id="demo-form-title">Demander une démonstration</h2>
          <p class="lead">
            Décrivez votre contexte en quelques lignes : l’équipe vous recontacte
            pour organiser une présentation adaptée à votre établissement.
          </p>
        </div>
        <form
          class="demo-form"
          id="demo-form"
          data-endpoint="<?php echo esc_url( rest_url( 'dotalix/v1/demo-request' ) ); ?>"
          novalidate
        >
          <?php wp_nonce_field( 'dotalix_demo_request', '_dotalix_nonce', false ); ?>
          <div class="demo-form__grid">
            <div class="field">
              <label for="field-name">Nom et prénom <span aria-hidden="true">*</span></label>
              <input
                type="text"
                id="field-name"
                name="name"
                autocomplete="name"
                required
              >
            </div>

            <div class="field">
              <label for="field-email">E-mail professionnel <span aria-hidden="true">*</span></label>
              <input
                type="email"
                id="field-email"
                name="email"
                autocomplete="email"
                required
              >
            </div>

            <div class="field">
              <label for="field-org">Établissement <span aria-hidden="true">*</span></label>
              <input
                type="text"
                id="field-org"
                name="organization"
                autocomplete="organization"
                required
              >
            </div>

            <div class="field">
              <label for="field-role">Fonction <span aria-hidden="true">*</span></label>
              <input
                type="text"
                id="field-role"
                name="role"
                autocomplete="organization-title"
                required
              >
            </div>

            <div class="field field--full">
              <label for="field-phone">
                Téléphone <span class="field__optional">(facultatif)</span>
              </label>
              <input
                type="tel"
                id="field-phone"
                name="phone"
                autocomplete="tel"
              >
            </div>

            <div class="field field--full">
              <label for="field-message">
                Message <span class="field__optional">(facultatif)</span>
              </label>
              <textarea
                id="field-message"
                name="message"
                rows="5"
              ></textarea>
            </div>
          </div>

          <p class="demo-form__required">* Champs obligatoires</p>

          <div class="demo-form__actions">
            <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0" >
            <button class="btn btn--accent btn--lg" type="submit" data-submit>
              Envoyer la demande
            </button>
          </div>

          <p
            class="demo-form__status"
            id="demo-form-status"
            role="status"
            aria-live="polite"
            hidden
          ></p>
        </form>
      </div>
    </section>
