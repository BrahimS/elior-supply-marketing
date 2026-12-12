<?php
/**
 * Front page section: features by role (editable in Accueil → 4 / 4a–4d).
 *
 * @package Dotalix
 */

$dotalix_c        = dotalix_home_section( 'fonctionnalites' );
$dotalix_features = array(
	'feature_nurse'     => 'nurse',
	'feature_kitchen'   => 'cuisine',
	'feature_dietitian' => 'diet',
	'feature_admin'     => 'admin',
);
$dotalix_sizes    = '(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px';
$dotalix_index    = 0;
?>
    <section class="section" id="fonctionnalites" aria-labelledby="features-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="features-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
        </div>

        <?php
        foreach ( $dotalix_features as $dotalix_section => $dotalix_slug ) :
        	$dotalix_f = dotalix_home_section( $dotalix_section );
        	if ( '' === $dotalix_f['title'] ) {
        		continue;
        	}
        	$dotalix_first   = $dotalix_f['screens'][0] ?? null;
        	$dotalix_role    = 'teal' === $dotalix_f['color'] ? '' : ' feature__role--' . $dotalix_f['color'];
        	$dotalix_reverse = 1 === $dotalix_index % 2;
        	++$dotalix_index;
        	?>
        <article class="feature<?php echo $dotalix_reverse ? ' feature--reverse' : ''; ?> reveal" data-role-gallery>
          <div class="feature__copy">
            <p class="feature__role<?php echo esc_attr( $dotalix_role ); ?>"><?php echo esc_html( $dotalix_f['role'] ); ?></p>
            <h3><?php echo esc_html( $dotalix_f['title'] ); ?></h3>
            <p><?php echo esc_html( $dotalix_f['text'] ); ?></p>
            <ul class="feature__list" role="list">
            <?php foreach ( dotalix_lines( $dotalix_f['items'] ) as $dotalix_item ) : ?>
              <li><?php echo esc_html( $dotalix_item ); ?></li>
            <?php endforeach; ?>
            </ul>
            <?php if ( $dotalix_f['cta_label'] ) : ?>
            <a class="btn btn--accent" href="<?php echo esc_url( dotalix_link( $dotalix_f['cta_url'] ) ); ?>">
              <?php echo esc_html( $dotalix_f['cta_label'] ); ?>
              <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'fonctionnalites-1' ); ?></span>
            </a>
            <?php endif; ?>
          </div>

          <div class="feature__stage">
          <?php if ( $dotalix_first ) : ?>
            <div class="feature__screen-tabs" role="tablist" aria-label="<?php echo esc_attr( $dotalix_f['tabs_label'] ); ?>">
            <?php foreach ( $dotalix_f['screens'] as $dotalix_i => $dotalix_screen ) : ?>
              <button
                type="button"
                id="tab-<?php echo esc_attr( $dotalix_slug . '-' . ( $dotalix_i + 1 ) ); ?>"
                role="tab"
                aria-selected="<?php echo 0 === $dotalix_i ? 'true' : 'false'; ?>"
                aria-controls="panel-<?php echo esc_attr( $dotalix_slug ); ?>"
                <?php echo 0 === $dotalix_i ? '' : 'tabindex="-1"'; ?>
                class="feature__screen-tab<?php echo 0 === $dotalix_i ? ' is-active' : ''; ?>"
                data-screen-src="<?php echo esc_url( dotalix_home_image_url( $dotalix_screen['image'] ) ); ?>"
                data-screen-srcset="<?php echo esc_attr( dotalix_image_srcset( $dotalix_screen['image'] ) ); ?>"
                data-screen-sizes="<?php echo esc_attr( $dotalix_sizes ); ?>"
                data-screen-url="<?php echo esc_attr( $dotalix_screen['bar'] ); ?>"
                data-screen-alt="<?php echo esc_attr( $dotalix_screen['alt'] ); ?>"
                data-screen-caption="<?php echo esc_attr( $dotalix_screen['caption'] ); ?>"
              ><?php echo esc_html( $dotalix_screen['tab'] ); ?></button>
            <?php endforeach; ?>
            </div>

            <div class="feature__panel" id="panel-<?php echo esc_attr( $dotalix_slug ); ?>" role="tabpanel" tabindex="0" aria-labelledby="tab-<?php echo esc_attr( $dotalix_slug ); ?>-1">
              <div class="feature__media">
                <div class="browser-frame__bar" aria-hidden="true">
                  <span class="browser-frame__dot browser-frame__dot--red"></span>
                  <span class="browser-frame__dot browser-frame__dot--amber"></span>
                  <span class="browser-frame__dot browser-frame__dot--green"></span>
                  <span class="browser-frame__url" data-role-url><?php echo esc_html( $dotalix_first['bar'] ); ?></span>
                </div>
                <?php
                dotalix_the_image(
                	$dotalix_first['image'],
                	array(
                		'data-role-img' => '1',
                		'sizes'         => $dotalix_sizes,
                		'alt'           => $dotalix_first['alt'],
                		'width'         => 1600,
                		'height'        => 1000,
                		'loading'       => 'lazy',
                	)
                );
                ?>
                <button type="button" class="media-zoom" data-zoom aria-label="<?php esc_attr_e( 'Agrandir la capture', 'dotalix' ); ?>">
                  <?php dotalix_the_icon( 'fonctionnalites-2' ); ?>
                  <?php echo esc_html( $dotalix_c['zoom_label'] ); ?>
                </button>
              </div>
              <p class="feature__caption-bar" data-role-caption data-caption-prefix="<?php echo esc_attr( $dotalix_c['caption_prefix'] ); ?>">
                <strong><?php echo esc_html( $dotalix_c['caption_prefix'] ); ?></strong>
                <?php echo esc_html( $dotalix_first['caption'] ); ?>
              </p>
            </div>
          <?php endif; ?>

          <?php if ( 'subcard' === $dotalix_f['extra'] ) : ?>
            <div class="feature__subcard<?php echo 'left' === $dotalix_f['extra_side'] ? ' feature__subcard--left' : ''; ?>" aria-hidden="true">
              <?php
            dotalix_the_image(
              	$dotalix_f['extra_image'],
              	array(
              		'alt'     => '',
              		'width'   => 800,
              		'height'  => 500,
              		'loading' => 'lazy',
              	)
            );
              ?>
              <span class="feature__subcard-caption"><?php echo esc_html( $dotalix_f['extra_title'] ); ?></span>
            </div>
          <?php elseif ( 'badge' === $dotalix_f['extra'] ) : ?>
            <div class="feature__floating-badge" aria-hidden="true">
              <span class="feature__floating-dot<?php echo 'blue' === $dotalix_f['color'] ? ' feature__floating-dot--blue' : ''; ?>"></span>
              <div>
                <strong><?php echo esc_html( $dotalix_f['extra_title'] ); ?></strong>
                <span><?php echo esc_html( $dotalix_f['extra_text'] ); ?></span>
              </div>
            </div>
          <?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>
