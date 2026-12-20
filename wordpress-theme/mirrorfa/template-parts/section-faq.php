<?php
/**
 * Section: FAQ (verbatim structure).
 */

?>
<!-- ===========================
     FAQ SECTION (سوالات متداول)
=========================== -->
<section class="section section-white" id="faq">
  <div class="container">
    <div class="sec-head center reveal">
      <div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( 'eyebrow', '', 'faq' ) ); ?></div>
      <h2 class="sec-title"><?php echo esc_html( mf_get( 'title', '', 'faq' ) ); ?></h2>
      <p class="sec-sub">
        <?php echo esc_html( mf_get( 'sub', '', 'faq' ) ); ?>
      </p>
    </div>

    <div class="faq-list reveal" id="faq-list">
      <?php $faq_items = mf_list( 'items', 'faq' ); ?>
      <?php foreach ( $faq_items as $fi => $faq_item ) : ?>
      <div class="faq-item<?php echo 0 === $fi ? ' open' : ''; ?>">
        <button type="button" class="faq-q" aria-expanded="<?php echo 0 === $fi ? 'true' : 'false'; ?>">
          <span><?php echo esc_html( $faq_item['q'] ); ?></span>
          <span class="faq-icon" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </span>
        </button>
        <div class="faq-a-wrap"><div class="faq-a-inner">
          <div class="faq-a">
            <?php echo wp_kses( $faq_item['a'], mf_allowed_html() ); ?>
          </div>
        </div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

