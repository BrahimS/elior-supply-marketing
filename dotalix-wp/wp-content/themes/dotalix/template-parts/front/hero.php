<?php
/**
 * Front page section: hero (editable in Accueil → 1. Hero).
 *
 * @package Dotalix
 */

$dotalix_c       = dotalix_home_section( 'hero' );
$dotalix_screens = $dotalix_c['screens'];
$dotalix_first   = $dotalix_screens[0] ?? array(
	'image' => '',
	'alt'   => '',
	'bar'   => '',
);
$dotalix_pills   = array( 'teal', 'gold', 'blue', 'slate' );
$dotalix_sizes   = '(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px';
?>
    <section class="hero" id="top" aria-labelledby="hero-title">
      <div class="container hero__center">
        <div class="hero__copy reveal">
          <h1 id="hero-title">
            <?php echo esc_html( $dotalix_c['title'] ); ?><br>
            <span class="hero__title-accent"><?php echo esc_html( $dotalix_c['title_accent'] ); ?></span>
          </h1>
          <p class="lead hero__lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
          <div class="hero__actions">
            <a class="btn btn--accent btn--lg" href="<?php echo esc_url( dotalix_link( $dotalix_c['cta_primary_url'] ) ); ?>">
              <?php echo esc_html( $dotalix_c['cta_primary_label'] ); ?>
              <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'hero-1' ); ?></span>
            </a>
            <a class="btn btn--ghost-light btn--lg" href="<?php echo esc_url( dotalix_link( $dotalix_c['cta_secondary_url'] ) ); ?>">
              <?php dotalix_the_icon( 'hero-2' ); ?>
              <?php echo esc_html( $dotalix_c['cta_secondary_label'] ); ?>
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
              <span class="browser-frame__url" id="hero-browser-url"><?php echo esc_html( $dotalix_first['bar'] ); ?></span>
            </div>
            <?php
            dotalix_the_image(
            	$dotalix_first['image'],
            	array(
            		'class'         => 'hero-frame-img',
            		'id'            => 'hero-browser-img',
            		'sizes'         => $dotalix_sizes,
            		'alt'           => $dotalix_first['alt'],
            		'width'         => 1600,
            		'height'        => 1000,
            		'fetchpriority' => 'high',
            		'decoding'      => 'async',
            		'loading'       => 'eager',
            	)
            );
            ?>
            <span class="visually-hidden" id="hero-screen-announcer" role="status"></span>
          </div>

          <div class="floating-widget floating-widget--top" aria-hidden="true">
            <div class="floating-widget__row">
              <span class="floating-widget__dot floating-widget__dot--gold"></span>
              <div class="floating-widget__lines">
                <span class="floating-widget__title"><?php echo esc_html( $dotalix_c['widget_top_title'] ); ?></span>
                <span class="floating-widget__sub"><?php echo esc_html( $dotalix_c['widget_top_sub'] ); ?></span>
              </div>
            </div>
            <div class="floating-widget__pills">
            <?php foreach ( dotalix_lines( $dotalix_c['widget_top_pills'] ) as $dotalix_i => $dotalix_pill ) : ?>
              <span class="mini-pill mini-pill--<?php echo esc_attr( $dotalix_pills[ $dotalix_i % 4 ] ); ?>"><?php echo esc_html( $dotalix_pill ); ?></span>
            <?php endforeach; ?>
            </div>
          </div>

          <div class="floating-widget floating-widget--left" aria-hidden="true">
            <span class="floating-widget__badge"><?php echo esc_html( $dotalix_c['widget_left_badge'] ); ?></span>
            <p class="floating-widget__title"><?php echo esc_html( $dotalix_c['widget_left_title'] ); ?></p>
            <div class="floating-bars">
              <span class="floating-bars__bar" style="--h: 46%"></span>
              <span class="floating-bars__bar" style="--h: 72%"></span>
              <span class="floating-bars__bar" style="--h: 58%"></span>
              <span class="floating-bars__bar floating-bars__bar--accent" style="--h: 88%"></span>
              <span class="floating-bars__bar floating-bars__bar--accent" style="--h: 100%"></span>
            </div>
            <span class="floating-widget__sub"><?php echo esc_html( $dotalix_c['widget_left_sub'] ); ?></span>
          </div>

          <div class="floating-widget floating-widget--right" aria-hidden="true">
            <div class="floating-widget__icon-badge"><?php dotalix_the_icon( 'hero-3' ); ?></div>
            <div class="floating-widget__lines">
              <span class="floating-widget__title"><?php echo esc_html( $dotalix_c['widget_right_title'] ); ?></span>
              <span class="floating-widget__sub"><?php echo esc_html( $dotalix_c['widget_right_sub'] ); ?></span>
            </div>
          </div>
        </div>

        <?php if ( $dotalix_screens ) : ?>
        <div class="role-ribbon reveal" aria-label="<?php esc_attr_e( 'Prévisualiser les espaces métiers dédiés', 'dotalix' ); ?>">
          <p class="role-ribbon__label"><?php echo esc_html( $dotalix_c['ribbon_label'] ); ?></p>
          <ul class="role-ribbon__list" role="list">
          <?php foreach ( $dotalix_screens as $dotalix_i => $dotalix_screen ) : ?>
            <li>
              <button
                type="button"
                class="role-ribbon__btn<?php echo 0 === $dotalix_i ? ' is-active' : ''; ?>"
                data-hero-src="<?php echo esc_url( dotalix_home_image_url( $dotalix_screen['image'] ) ); ?>"
                data-hero-srcset="<?php echo esc_attr( dotalix_image_srcset( $dotalix_screen['image'] ) ); ?>"
                data-hero-sizes="<?php echo esc_attr( $dotalix_sizes ); ?>"
                data-hero-url="<?php echo esc_attr( $dotalix_screen['bar'] ); ?>"
                data-hero-alt="<?php echo esc_attr( $dotalix_screen['alt'] ); ?>"
              >
                <span class="role-ribbon__dot role-ribbon__dot--<?php echo esc_attr( $dotalix_screen['color'] ); ?>" aria-hidden="true"></span>
                <span><?php echo esc_html( $dotalix_screen['label'] ); ?></span>
              </button>
            </li>
          <?php endforeach; ?>
          </ul>
          <p class="hero__data-note"><?php echo esc_html( $dotalix_c['data_note'] ); ?></p>
        </div>
        <?php endif; ?>
      </div>
    </section>
