<?php
/**
 * Section: SEO text block (always rendered directly above the footer).
 * Collapsed to3 lines with a «مشاهده بیشتر / بستن» toggle.
 */

$mf_seo_heading = mf_get( 'seo_heading', '', 'footer' );
$mf_seo_text    = mf_get( 'seo_text', '', 'footer' );
$mf_seo_more    = mf_get( 'seo_more_label', '', 'footer' );
$mf_seo_less    = mf_get( 'seo_less_label', '', 'footer' );

?>
<!-- ===========================
     SEO TEXT (ABOVE FOOTER)
=========================== -->
<section class="section section-ice seo-block" id="seo-text">
  <div class="container">
    <div class="seo-inner">
      <?php if ( $mf_seo_heading ) : ?>
      <h2 class="sec-title seo-heading"><?php echo esc_html( $mf_seo_heading ); ?></h2>
      <?php endif; ?>
      <div class="seo-text is-clamped" id="seo-text-body">
        <?php echo wp_kses( $mf_seo_text, mf_allowed_html() ); ?>
      </div>
      <button type="button" class="seo-toggle" id="seo-toggle" aria-expanded="false" aria-controls="seo-text-body"><?php echo esc_html( $mf_seo_more ); ?> <span aria-hidden="true">▾</span></button>
    </div>
  </div>
</section>
<script>
(function () {
  var body = document.getElementById('seo-text-body');
  var btn = document.getElementById('seo-toggle');
  if (!body || !btn) return;
  var lessLabel = <?php echo wp_json_encode( $mf_seo_less ); ?>;
  var moreLabel = <?php echo wp_json_encode( $mf_seo_more ); ?>;
  btn.addEventListener('click', function () {
    var clamped = body.classList.toggle('is-clamped');
    var open = !clamped;
    btn.innerHTML = (open ? lessLabel : moreLabel) + ' <span aria-hidden="true">' + (open ? '▴' : '▾') + '</span>';
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (!open) { body.scrollIntoView({ block: 'nearest' }); }
  });
})();
</script>
