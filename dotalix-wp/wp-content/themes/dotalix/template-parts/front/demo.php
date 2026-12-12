<?php
/**
 * Front page section: demo request form (editable in Accueil → 12. Formulaire).
 *
 * @package Dotalix
 */

$dotalix_c        = dotalix_home_section( 'demo' );
$dotalix_required = '<span aria-hidden="true">*</span>';
$dotalix_optional = '<span class="field__optional">' . esc_html( $dotalix_c['optional'] ) . '</span>';
$dotalix_inputs   = array(
	array( 'name', 'label_name', 'text', 'name', true, false ),
	array( 'email', 'label_email', 'email', 'email', true, false ),
	array( 'org', 'label_org', 'text', 'organization', true, false ),
	array( 'role', 'label_role', 'text', 'organization-title', true, false ),
	array( 'phone', 'label_phone', 'tel', 'tel', false, true ),
);
$dotalix_names    = array(
	'org'  => 'organization',
	'role' => 'role',
);
?>
    <section class="section section--alt" id="demo" aria-labelledby="demo-form-title">
      <div class="container container--narrow">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="demo-form-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
        </div>

        <form
          class="demo-form"
          id="demo-form"
          data-endpoint="<?php echo esc_url( add_query_arg( 'rest_route', '/dotalix/v1/demo-request', home_url( '/' ) ) ); ?>"
          data-msg-sending="<?php echo esc_attr( $dotalix_c['sending_label'] ); ?>"
          data-msg-success="<?php echo esc_attr( $dotalix_c['success_message'] ); ?>"
          data-msg-error="<?php echo esc_attr( $dotalix_c['error_message'] ); ?>"
          novalidate
        >
          <?php wp_nonce_field( 'dotalix_demo_request', '_dotalix_nonce', false ); ?>
          <div class="demo-form__grid">
          <?php foreach ( $dotalix_inputs as $dotalix_input ) : ?>
            <?php list( $dotalix_id, $dotalix_label, $dotalix_type, $dotalix_auto, $dotalix_req, $dotalix_full ) = $dotalix_input; ?>
            <div class="field<?php echo $dotalix_full ? ' field--full' : ''; ?>">
              <label for="field-<?php echo esc_attr( $dotalix_id ); ?>"><?php echo esc_html( $dotalix_c[ $dotalix_label ] ); ?> <?php echo wp_kses_post( $dotalix_req ? $dotalix_required : $dotalix_optional ); ?></label>
              <input type="<?php echo esc_attr( $dotalix_type ); ?>" id="field-<?php echo esc_attr( $dotalix_id ); ?>" name="<?php echo esc_attr( $dotalix_names[ $dotalix_id ] ?? $dotalix_id ); ?>" autocomplete="<?php echo esc_attr( $dotalix_auto ); ?>"<?php echo $dotalix_req ? ' required' : ''; ?>>
            </div>
          <?php endforeach; ?>
            <div class="field field--full">
              <label for="field-message"><?php echo esc_html( $dotalix_c['label_message'] ); ?> <?php echo wp_kses_post( $dotalix_optional ); ?></label>
              <textarea id="field-message" name="message" rows="5"></textarea>
            </div>
          </div>

          <p class="demo-form__required"><?php echo esc_html( $dotalix_c['required_note'] ); ?></p>

          <div class="demo-form__actions">
            <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0">
            <button class="btn btn--accent btn--lg" type="submit" data-submit><?php echo esc_html( $dotalix_c['submit_label'] ); ?></button>
          </div>

          <p class="demo-form__status" id="demo-form-status" role="status" aria-live="polite" hidden></p>
        </form>
      </div>
    </section>
