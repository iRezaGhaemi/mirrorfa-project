<?php
/**
 * Section: Control & disclaimer (verbatim structure).
 */

?>
<!-- ===========================
     SECTION 4: CONTROL & DISCLAIMER
=========================== -->
<section class="section section-white" id="control">
  <div class="container">
    <div class="sec-head reveal">
      <div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( 'eyebrow', '', 'control' ) ); ?></div>
      <h2 class="sec-title"><?php echo esc_html( mf_get( 'title', '', 'control' ) ); ?></h2>
      <p class="sec-sub">
        <?php echo esc_html( mf_get( 'sub', '', 'control' ) ); ?>
      </p>
    </div>

    <div class="control-grid reveal">
      <div class="control-panel">
        <div>
          <h3 style="font-size:0.98rem;font-weight:700;margin-bottom:16px;color:var(--ink);"><?php echo esc_html( mf_get( 'panel_title', '', 'control' ) ); ?></h3>
          <div class="control-list">
            <?php $control_principles = mf_list( 'principles', 'control' ); ?>
            <?php foreach ( $control_principles as $ci => $principle ) : ?>
            <div class="ctrl-item">
              <?php
              $ctrl_svgs = array(
                '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="12" r="10"/><rect x="9" y="9" width="2.2" height="6" rx="0.5"/><rect x="12.8" y="9" width="2.2" height="6" rx="0.5"/></svg>',
                '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
                '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
                '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
              );
              echo $ctrl_svgs[ ( $ci % 4 ) ]; // phpcs:ignore
              ?>
              <h3><?php echo esc_html( $principle['title'] ); ?></h3>
              <p><?php echo wp_kses( $principle['text'], mf_allowed_html() ); ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="pause-sim">
          <div class="sim-status">
            <span class="sim-dot" id="sim-dot"></span>
            <div class="sim-txt">
              <b id="sim-title"><?php echo esc_html( mf_get( 'sim_title', '', 'control' ) ); ?></b>
              <span id="sim-desc"><?php echo esc_html( mf_get( 'sim_desc', '', 'control' ) ); ?></span>
            </div>
          </div>
          <button type="button" class="sim-toggle-btn" id="sim-toggle-btn"><?php echo esc_html( mf_get( 'sim_btn', '', 'control' ) ); ?></button>
        </div>
      </div>

      <aside class="disclaimer-card" aria-label="سلب مسئولیت و افشای ریسک">
        <div>
          <div class="disc-head" style="margin-bottom:18px;">
            <div class="disc-ico">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div>
              <h3><?php echo esc_html( mf_get( 'disc_title', '', 'control' ) ); ?></h3>
              <span><?php echo esc_html( mf_get( 'disc_sub', '', 'control' ) ); ?></span>
            </div>
          </div>

          <ul class="disc-points">
            <?php foreach ( mf_list( 'disc_points', 'control' ) as $disc_point ) : ?>
            <li><?php echo wp_kses( $disc_point['text'], mf_allowed_html() ); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="disc-footer">
          <?php echo esc_html( mf_get( 'disc_footer', '', 'control' ) ); ?>
        </div>
      </aside>
    </div>
  </div>
</section>

