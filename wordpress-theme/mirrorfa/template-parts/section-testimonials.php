<?php
/**
 * Section: Testimonials rail (verbatim structure).
 */

?>
<!-- ===========================
     SECTION 5B: CUSTOMER SATISFACTION (VIDEO TESTIMONIALS)
=========================== -->
<section class="section section-white" id="testimonials">
  <div class="container">
    <div class="sec-head center reveal">
      <div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( 'eyebrow', '', 'testimonials' ) ); ?></div>
      <h2 class="sec-title"><?php echo esc_html( mf_get( 'title', '', 'testimonials' ) ); ?></h2>
      <p class="sec-sub">
        <?php echo esc_html( mf_get( 'sub', '', 'testimonials' ) ); ?>
      </p>
    </div>

    <div class="tstm-strip reveal">
      <?php $testimonial_items = mf_list( 'items', 'testimonials' ); ?>
      <?php foreach ( $testimonial_items as $ti => $tstm ) : ?>
      <article class="tstm-card">
        <button type="button" class="tstm-video" onclick="openTstmModal(<?php echo intval( $ti ); ?>)" aria-label="پخش ویدئو رضایت <?php echo A( $tstm['name'] ); ?>">
          <img class="tstm-cover" src="<?php echo esc_url( $tstm['cover'] ); ?>" alt="مصاحبه ویدئویی <?php echo A( $tstm['name'] ); ?> درباره رضایت از کپی‌ترید طلا">
          <span class="tstm-tag"><?php echo esc_html( $tstm['cooperation'] ); ?></span>
          <div class="play-circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" style="margin-right:-2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
          </div>
          <span class="tstm-dur mono"><?php echo esc_html( $tstm['duration'] ); ?></span>
          <div class="tstm-glass">
            <img class="tstm-avatar" src="<?php echo esc_url( $tstm['avatar'] ); ?>" alt="<?php echo A( $tstm['name'] ); ?>">
            <div class="tstm-name">
              <b><?php echo esc_html( $tstm['name'] ); ?></b>
              <span><?php echo esc_html( $tstm['role'] ); ?></span>
            </div>
            <div class="tstm-profit">
              <b class="mono" dir="ltr"><?php echo esc_html( $tstm['amount'] ); ?></b>
              <span class="mono" dir="ltr"><?php echo esc_html( $tstm['pct'] ); ?></span>
            </div>
          </div>
        </button>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

