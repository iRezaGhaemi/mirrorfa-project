<?php
/**
 * Section: Broker partner (verbatim structure).
 */

?>
<!-- ===========================
     SECTION 2: PARTNER BROKER
=========================== -->
<section class="section section-white" id="broker">
  <div class="container">
    <div class="sec-head reveal">
      <div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( 'eyebrow', '', 'broker' ) ); ?></div>
      <h2 class="sec-title"><?php echo esc_html( mf_get( 'title', '', 'broker' ) ); ?></h2>
      <p class="sec-sub">
        <?php echo wp_kses( mf_get( 'sub', '', 'broker' ), mf_allowed_html() ); ?>
      </p>
    </div>

    <div class="broker-card reveal">
      <div class="broker-brand-side">
        <div style="position:relative;z-index:1;">
          <div class="broker-logo-card">
            <img src="<?php echo esc_url( mf_get( 'broker_logo', '', 'general' ) ); ?>" alt="لوگوی رسمی بروکر <?php echo A( mf_get( 'broker_name', '', 'general' ) ); ?>">
            <div class="broker-logo-meta" id="broker-sub-el"><?php echo esc_html( mf_get( 'broker_subtitle', '', 'general' ) ); ?></div>
          </div>
          <div style="font-size:0.84rem;color:#76D6FA;font-weight:700;margin-bottom:8px;" id="broker-name-el"><?php echo esc_html( mf_get( 'broker_name', '', 'general' ) ); ?></div>

          <h3 style="font-size:1.17rem;font-weight:700;line-height:1.4;margin-bottom:12px;">
            <?php echo esc_html( mf_get( 'brand_title', '', 'broker' ) ); ?>
          </h3>
          <p style="font-size:0.92rem;color:rgba(219,234,250,0.82);line-height:1.8;">
            <?php echo wp_kses( mf_get( 'brand_desc', '', 'broker' ), mf_allowed_html() ); ?>
          </p>
        </div>

        <div class="broker-specs">
          <div class="b-spec">
            <span><?php echo esc_html( mf_get( 'spec1_label', '', 'broker' ) ); ?></span>
            <b id="spec-account"><?php echo esc_html( mf_get( 'broker_account_type', '', 'general' ) ); ?></b>
          </div>
          <div class="b-spec">
            <span><?php echo esc_html( mf_get( 'spec2_label', '', 'broker' ) ); ?></span>
            <b class="mono" style="font-size:0.84rem;color:#76D6FA;" id="spec-deposit"><?php echo esc_html( mf_get( 'broker_min_deposit', '', 'general' ) ); ?></b>
          </div>
          <div class="b-spec">
            <span><?php echo esc_html( mf_get( 'spec3_label', '', 'broker' ) ); ?></span>
            <b><?php echo esc_html( mf_get( 'spec3_val', '', 'broker' ) ); ?></b>
          </div>
          <div class="b-spec">
            <span><?php echo esc_html( mf_get( 'spec4_label', '', 'broker' ) ); ?></span>
            <b><?php echo esc_html( mf_get( 'spec4_val', '', 'broker' ) ); ?></b>
          </div>
        </div>
      </div>

      <div class="broker-info-side">
        <div>
          <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:16px;color:var(--ink);"><?php echo esc_html( mf_get( 'feat_title', '', 'broker' ) ); ?></h3>
          <div class="broker-features">
            <?php $broker_features = mf_list( 'features', 'broker' ); ?>
            <?php foreach ( $broker_features as $fi => $bf ) : ?>
            <div class="bf-item">
              <div class="bf-ico">
                <?php
                $bf_svgs = array(
                  '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                  '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                  '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
                  '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
                );
                echo $bf_svgs[ ( $fi % 4 ) ]; // phpcs:ignore
                ?>
              </div>
              <h3><?php echo esc_html( $bf['title'] ); ?></h3>
              <p><?php echo esc_html( $bf['text'] ); ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div>
          <div class="broker-cta-row">
            <a href="#broker-register" class="btn btn-solid-blue" data-cfg-link="brokerSignupUrl">
              <span><?php echo esc_html( mf_get( 'cta_label', '', 'broker' ) ); ?></span>
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
            <button type="button" class="btn btn-ghost-light" onclick="openVideoModal(0)">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              <span><?php echo esc_html( mf_get( 'cta_video_label', '', 'broker' ) ); ?></span>
            </button>
          </div>
          <div class="broker-hint" style="margin-top:12px;">
            <?php echo wp_kses( mf_get( 'cta_hint', '', 'broker' ), mf_allowed_html() ); ?>
          </div>
        </div>
      </div>
    </div>

    <div class="steps-strip reveal">
      <?php $broker_steps = mf_list( 'steps', 'broker' ); ?>
      <?php foreach ( $broker_steps as $si => $step ) : ?>
      <div class="step-card">
        <div class="step-num"><?php echo esc_html( array( '۱', '۲', '۳' )[ ( $si % 3 ) ] ); ?></div>
        <div>
          <b><?php echo esc_html( $step['title'] ); ?></b>
          <p><?php echo esc_html( $step['text'] ); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

