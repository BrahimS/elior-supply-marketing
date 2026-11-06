<?php
/**
 * Front page section: interactive demonstration (editable in Accueil → 6. Démonstration).
 *
 * @package Dotalix
 */

$dotalix_c      = dotalix_home_section( 'demonstration' );
$dotalix_scenes = array();
foreach ( $dotalix_c['scenes'] as $dotalix_scene ) {
	$dotalix_scenes[] = array(
		'step'       => $dotalix_scene['step'],
		'short'      => $dotalix_scene['short'],
		'chapterIdx' => (int) $dotalix_scene['chapter'],
		'url'        => $dotalix_scene['bar'],
		'src'        => dotalix_home_image_url( $dotalix_scene['image'] ),
		'alt'        => $dotalix_scene['alt'],
		'scroll'     => (float) str_replace( ',', '.', (string) $dotalix_scene['scroll'] ),
		'dwell'      => max( 1500, (int) $dotalix_scene['dwell'] ),
		'tag'        => $dotalix_scene['tag'],
		'text'       => $dotalix_scene['text'],
	);
}
$dotalix_first     = $dotalix_scenes[0] ?? null;
$dotalix_custom    = '' !== $dotalix_c['video_url'];
$dotalix_video_src = $dotalix_custom ? $dotalix_c['video_url'] : dotalix_asset_base() . 'videos/demo.mp4';
?>
    <section class="section section--video" id="demonstration" aria-labelledby="demo-video-title">
      <div class="container">
        <div class="section-heading section-heading--on-dark">
          <p class="eyebrow eyebrow--on-dark"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="demo-video-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
        </div>

        <div class="video-showcase reveal">
          <div class="video-showcase__glow" aria-hidden="true"></div>

          <div class="demo-mode-bar">
            <div class="demo-mode-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Mode de démonstration', 'dotalix' ); ?>">
              <button type="button" role="tab" class="demo-mode-tab is-active" id="mode-tab-narrative" aria-selected="true" aria-controls="narrative-studio">
                <span aria-hidden="true">✦</span> <?php echo esc_html( $dotalix_c['tab_narrative'] ); ?>
              </button>
              <button type="button" role="tab" class="demo-mode-tab" id="mode-tab-video" aria-selected="false" aria-controls="video-mp4-frame" tabindex="-1">
                <span aria-hidden="true">▶</span> <?php echo esc_html( $dotalix_c['tab_video'] ); ?>
              </button>
            </div>
            <div class="narrative-controls" id="narrative-controls">
              <button type="button" class="narrative-ctrl-btn" id="narrative-play-btn">Pause</button>
              <button type="button" class="narrative-ctrl-btn" id="narrative-prev-btn" aria-label="<?php esc_attr_e( 'Capture précédente', 'dotalix' ); ?>">◀</button>
              <button type="button" class="narrative-ctrl-btn" id="narrative-next-btn" aria-label="<?php esc_attr_e( 'Capture suivante', 'dotalix' ); ?>">▶</button>
            </div>
          </div>

          <?php /* translators: %d: number of screens. */ ?>
          <div class="narrative-scene-pills" id="narrative-scene-pills" role="group" aria-label="<?php echo esc_attr( sprintf( __( 'Accès direct aux %d écrans réels', 'dotalix' ), count( $dotalix_scenes ) ) ); ?>"></div>

          <div class="video-cinema" id="video-cinema" data-playing="false">
            <div class="video-cinema__topbar">
              <div class="video-cinema__dots" aria-hidden="true">
                <span class="browser-frame__dot browser-frame__dot--red"></span>
                <span class="browser-frame__dot browser-frame__dot--amber"></span>
                <span class="browser-frame__dot browser-frame__dot--green"></span>
              </div>
              <div class="video-cinema__status">
                <span class="video-cinema__live-dot" aria-hidden="true"></span>
                <span id="video-current-chapter"><?php echo esc_html( $dotalix_first ? $dotalix_first['step'] . ' · ' . $dotalix_first['tag'] : '' ); ?></span>
              </div>
              <span class="video-cinema__duration" id="video-topbar-meta"><?php echo esc_html( $dotalix_c['topbar_meta'] ); ?></span>
            </div>

            <div class="narrative-studio" id="narrative-studio" role="tabpanel" aria-labelledby="mode-tab-narrative">
              <div class="narrative-stage" id="narrative-stage">
              <?php foreach ( array_slice( $dotalix_scenes, 0, 2 ) as $dotalix_i => $dotalix_scene ) : ?>
                <div class="narrative-slot" id="narrative-slot-<?php echo (int) $dotalix_i; ?>"<?php echo $dotalix_i ? ' style="transform: translate3d(118%, 0, 0) scale(0.86); opacity: 0;"' : ''; ?>>
                  <div class="browser-frame__bar" aria-hidden="true">
                    <span class="browser-frame__dot browser-frame__dot--red"></span>
                    <span class="browser-frame__dot browser-frame__dot--amber"></span>
                    <span class="browser-frame__dot browser-frame__dot--green"></span>
                    <span class="browser-frame__url" id="narrative-url-<?php echo (int) $dotalix_i; ?>"><?php echo esc_html( $dotalix_scene['url'] ); ?></span>
                  </div>
                  <div class="narrative-slot__viewport">
                    <div class="narrative-slot__scroll" id="narrative-scroll-<?php echo (int) $dotalix_i; ?>">
                      <img id="narrative-img-<?php echo (int) $dotalix_i; ?>" src="<?php echo esc_url( $dotalix_scene['src'] ); ?>" alt="<?php echo esc_attr( $dotalix_scene['alt'] ); ?>" width="1600" height="1000" loading="lazy" decoding="async">
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
                <button type="button" class="media-zoom media-zoom--stage" data-zoom-narrative aria-label="<?php esc_attr_e( 'Agrandir la capture affichée', 'dotalix' ); ?>">
                  <?php dotalix_the_icon( 'demonstration-1' ); ?>
                  <?php echo esc_html( dotalix_home( 'fonctionnalites.zoom_label' ) ); ?>
                </button>
              </div>
              <div class="narrative-caption-pill" aria-live="polite">
                <span class="narrative-caption-pill__step" id="narrative-cap-step"><?php echo esc_html( $dotalix_first['step'] ?? '' ); ?></span>
                <span class="narrative-caption-pill__tag" id="narrative-cap-tag"><?php echo esc_html( $dotalix_first['tag'] ?? '' ); ?></span>
                <span class="narrative-caption-pill__text" id="narrative-cap-text"><?php echo esc_html( $dotalix_first['text'] ?? '' ); ?></span>
              </div>
            </div>

            <div class="video-frame" id="video-mp4-frame" role="tabpanel" aria-labelledby="mode-tab-video" hidden>
              <video class="video-frame__player" id="demo-video" controls preload="none" playsinline poster="<?php echo esc_url( dotalix_home_image_url( $dotalix_c['poster'] ) ); ?>">
                <source src="<?php echo esc_url( $dotalix_video_src ); ?>" type="video/mp4">
                <?php if ( ! $dotalix_custom ) : ?>
                <track kind="captions" srclang="fr" label="Français" src="<?php echo esc_url( dotalix_asset_base() . 'videos/demo.vtt' ); ?>" default>
                <?php endif; ?>
                <?php esc_html_e( 'Votre navigateur ne prend pas en charge la lecture vidéo HTML5.', 'dotalix' ); ?>
              </video>
              <div class="video-overlay" id="video-overlay">
                <button type="button" class="video-overlay__play" id="video-play-trigger" aria-label="<?php echo esc_attr( $dotalix_c['overlay_aria'] ); ?>">
                  <span class="video-overlay__play-ring" aria-hidden="true"><?php dotalix_the_icon( 'demonstration-2' ); ?></span>
                  <span class="video-overlay__play-copy">
                    <strong><?php echo esc_html( $dotalix_c['overlay_title'] ); ?></strong>
                    <span><?php echo esc_html( $dotalix_c['overlay_text'] ); ?></span>
                  </span>
                </button>
              </div>
            </div>
          </div>

          <div class="video-chapters" role="group" aria-label="<?php esc_attr_e( 'Chapitres de la démonstration par profil métier', 'dotalix' ); ?>">
          <?php foreach ( $dotalix_c['chapters'] as $dotalix_i => $dotalix_ch ) : ?>
            <button
              type="button"
              class="video-chapter<?php echo 0 === $dotalix_i ? ' is-active' : ''; ?>"
              data-chapter-start="<?php echo esc_attr( $dotalix_ch['start'] ); ?>"
              data-chapter-end="<?php echo esc_attr( $dotalix_ch['end'] ); ?>"
              data-narrative-scene="<?php echo esc_attr( $dotalix_ch['scene'] ); ?>"
              data-chapter-label="<?php echo esc_attr( $dotalix_ch['label'] ); ?>"
              <?php echo 0 === $dotalix_i ? 'aria-current="step"' : ''; ?>
            >
              <div class="video-chapter__head">
                <span class="video-chapter__badge video-chapter__badge--<?php echo esc_attr( $dotalix_ch['color'] ); ?>"><?php echo esc_html( $dotalix_ch['badge'] ); ?></span>
                <span class="video-chapter__time"><?php echo esc_html( $dotalix_ch['time'] ); ?></span>
              </div>
              <strong class="video-chapter__title"><?php echo esc_html( $dotalix_ch['title'] ); ?></strong>
              <span class="video-chapter__desc"><?php echo esc_html( $dotalix_ch['desc'] ); ?></span>
              <span class="video-chapter__progress" aria-hidden="true"><span class="video-chapter__progress-bar"></span></span>
            </button>
          <?php endforeach; ?>
          </div>

          <div class="video-showcase__footer">
            <details class="video-transcript">
              <summary><?php echo esc_html( $dotalix_c['transcript_summary'] ); ?></summary>
              <div class="video-transcript__body"><?php echo wp_kses_post( $dotalix_c['transcript'] ); ?></div>
            </details>
            <?php if ( $dotalix_c['cta_label'] ) : ?>
            <a class="btn btn--accent" href="<?php echo esc_url( dotalix_link( $dotalix_c['cta_url'] ) ); ?>">
              <?php echo esc_html( $dotalix_c['cta_label'] ); ?>
              <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'demonstration-3' ); ?></span>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <script type="application/json" id="dotalix-scenes"><?php echo wp_json_encode( $dotalix_scenes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?></script>
    </section>
