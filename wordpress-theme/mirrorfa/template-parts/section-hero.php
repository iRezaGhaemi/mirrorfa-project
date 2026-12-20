<?php
/**
 * Section: Hero (verbatim structure).
 */

?>
<!-- ===========================
     SECTION 1: HERO
=========================== -->
<section class="hero" id="hero">
  <svg class="hero-bg-svg" viewBox="0 0 1440 760" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" style="direction:ltr;opacity:0.09;">
    <polygon points="340,-10 700,350 340,710 -20,350" fill="none" stroke="#9CE2FC" stroke-width="0.8"/>
  </svg>

  <div class="container hero-grid">
    <div class="reveal in">
      <div class="hero-brand-kicker">
        <span class="hero-pulse"></span>
        <span><?php echo esc_html( mf_get( 'kicker', '', 'hero' ) ); ?> <strong style="color:#FDE68A;font-weight:700;"><?php echo esc_html( mf_get( 'kicker_strong', '', 'hero' ) ); ?></strong></span>
      </div>

      <h1 class="hero-wm"><?php echo esc_html( mf_get( 'h1', '', 'hero' ) ); ?> <span class="fa-accent" style="white-space:nowrap;"><?php echo esc_html( mf_get( 'h1_accent', '', 'hero' ) ); ?></span></h1>
      <div class="hero-title"><?php echo esc_html( mf_get( 'title_main', '', 'hero' ) ); ?> <span><?php echo esc_html( mf_get( 'title_accent', '', 'hero' ) ); ?></span></div>
      <div class="hero-en-tag en"><?php echo esc_html( mf_get( 'en_tag', '', 'hero' ) ); ?></div>

      <p class="hero-desc">
        <?php echo wp_kses( mf_get( 'desc', '', 'hero' ), mf_allowed_html() ); ?>
      </p>

      <div class="hero-ctas" id="copy">
        <a href="#broker" class="btn btn-primary" data-cfg-link="copyTradeUrl">
          <?php echo esc_html( mf_get( 'cta1_label', '', 'hero' ) ); ?>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
          </svg>
        </a>
        <a href="#tutorials" class="btn btn-ghost-dark">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          <?php echo esc_html( mf_get( 'cta2_label', '', 'hero' ) ); ?>
        </a>
        <button type="button" class="btn btn-ghost-dark hero-prereg-btn" data-open-prereg style="border-color:rgba(252,211,77,0.38);color:#FDE68A;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
          <?php echo esc_html( mf_get( 'prereg_label', '', 'hero' ) ); ?>
        </button>
      </div>

      <div class="hero-trust">
        <?php $trust_items = mf_list( 'trust', 'hero' ); ?>
        <?php foreach ( $trust_items as $ti => $trust_item ) : ?>
        <div class="trust-item">
          <?php
          $trust_svgs = array(
            '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
            '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><rect x="9" y="9" width="2" height="6"/><rect x="13" y="9" width="2" height="6"/></svg>',
            '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>',
          );
          echo $trust_svgs[ ( $ti % 3 ) ]; // phpcs:ignore
          ?>
          <span><?php echo esc_html( $trust_item['text'] ); ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="hero-visual reveal in">
      <div class="mirror-panel" style="max-width:500px;padding:20px 20px 16px;">
        <div class="terminal-top-bar">
          <div style="display:flex;align-items:center;gap:9px;">
            <img src="<?php echo esc_url( mf_get( 'logo', '', 'general' ) ); ?>" alt="نشان MIRRORFA" style="width:28px;height:auto;">
            <div>
              <div style="font-size:0.84rem;font-weight:800;color:#FFFFFF;line-height:1.2;"><?php echo esc_html( mf_get( 'term_title', '', 'hero' ) ); ?></div>
              <div class="mono" style="font-size:0.65rem;color:#8EB2D2;"><?php echo esc_html( mf_get( 'term_sub', '', 'hero' ) ); ?></div>
            </div>
          </div>
          <span class="demo-pill" style="display:inline-flex;align-items:center;gap:6px;"><span class="chart-live-dot"></span><?php echo esc_html( mf_get( 'term_live', '', 'hero' ) ); ?></span>
        </div>

        <div class="chart-box" style="padding:12px 12px 8px;margin-bottom:10px;">
          <div class="terminal-stat-strip">
            <div class="terminal-stat-main">
              <strong id="hero-main-pct" class="pct-tick">+36.4%</strong>
              <span id="hero-main-dd">DD -5.8%</span>
            </div>
            <div class="tf-tabs" role="tablist" aria-label="بازه زمانی نمایشی">
              <button type="button" class="tf-btn" data-tf="1M">1M</button>
              <button type="button" class="tf-btn" data-tf="3M">3M</button>
              <button type="button" class="tf-btn" data-tf="6M">6M</button>
              <button type="button" class="tf-btn active" data-tf="1Y">1Y</button>
            </div>
          </div>

          <svg id="hero-chart-svg" viewBox="0 0 420 156" style="width:100%;height:auto;direction:ltr;display:block;" xmlns="http://www.w3.org/2000/svg"></svg>
        </div>

        <!-- iPhone-Style Live Notification Stream (Demo Simulation) -->
        <div class="ios-notif-wrap">
          <div class="ios-notif-head">
            <span style="font-weight:700;white-space:nowrap;"><?php echo esc_html( mf_get( 'notif_title', '', 'hero' ) ); ?></span>
            <span class="demo-pill" style="font-size:0.64rem;padding:2px 8px;white-space:nowrap;"><?php echo esc_html( mf_get( 'notif_tag', '', 'hero' ) ); ?></span>
          </div>
          <div class="ios-notif-stage" id="ios-notif-stage" aria-live="polite"></div>
        </div>

        <div class="mirror-metrics" style="margin-top:10px;">
          <div class="m-chip" style="padding:8px 6px;">
            <span><?php echo esc_html( mf_get( 'wr_label', '', 'hero' ) ); ?></span>
            <b class="mono pos" id="hero-wr"><?php echo esc_html( mf_get( 'wr', '', 'hero' ) ); ?></b>
          </div>
          <div class="m-chip" style="padding:8px 6px;">
            <span><?php echo esc_html( mf_get( 'match_label', '', 'hero' ) ); ?></span>
            <b class="mono sky"><?php echo esc_html( mf_get( 'match', '', 'hero' ) ); ?></b>
          </div>
          <div class="m-chip" style="padding:8px 6px;">
            <span><?php echo esc_html( mf_get( 'dd_label', '', 'hero' ) ); ?></span>
            <b class="mono neg"><?php echo esc_html( mf_get( 'dd_val', '', 'hero' ) ); ?></b>
          </div>
        </div>

        <div class="mirror-foot-note"><?php echo esc_html( mf_get( 'foot_note', '', 'hero' ) ); ?></div>
      </div>
    </div>
  </div>
</section>

