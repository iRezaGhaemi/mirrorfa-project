<?php
/**
 * Section: Live trading (verbatim structure; archive list rendered by JS).
 */

?>
<!-- ===========================
     SECTION 5: LIVE TRADE
=========================== -->
<section class="section section-dark" id="live">
  <svg class="hero-bg-svg" viewBox="0 0 1440 620" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" style="direction:ltr;opacity:0.25;">
    <polygon points="1260,-60 1540,220 1260,500 980,220" fill="none" stroke="#1EC6F7" stroke-width="1"/>
    <polygon points="160,120 380,340 160,560 -60,340" fill="none" stroke="#9CE2FC" stroke-width="0.8"/>
  </svg>

  <div class="container">
    <div class="live-shell reveal">
      <div>
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:18px;">
          <div class="live-badge" style="margin-bottom:0;">
            <span class="live-dot"></span>
            <span>LIVE · نشست هفتگی</span>
          </div>
          <div class="gold-pill">
            <span class="gold-dot"></span>
            <span>فقط روی طلا · XAUUSD</span>
          </div>
        </div>

        <h2 class="sec-title light" style="margin-bottom:14px;"><?php echo esc_html( mf_get( 'title', '', 'live' ) ); ?> <span style="color:#FCD34D;">طلا (XAUUSD)</span></h2>
        <p class="sec-sub light">
          <?php echo wp_kses( mf_get( 'sub', '', 'live' ), mf_allowed_html() ); ?>
        </p>

        <div class="live-agenda">
          <?php $live_agenda = mf_list( 'agenda', 'live' ); ?>
          <?php foreach ( $live_agenda as $ai => $agenda_item ) : ?>
          <div class="la-item"<?php echo 0 === $ai ? ' style="border-color:rgba(250,204,21,0.28);"' : ''; ?>>
            <b<?php echo 0 === $ai ? ' style="color:#FDE68A;"' : ''; ?>><?php echo esc_html( $agenda_item['title'] ); ?></b>
            <span><?php echo esc_html( $agenda_item['text'] ); ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:12px;">
          <button type="button" class="btn btn-primary" onclick="openRsvpModal()">
            <span><?php echo esc_html( mf_get( 'rsvp_label', '', 'live' ) ); ?></span>
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
          </button>
          <a href="#live-link" class="btn btn-ghost-dark" data-cfg-link="liveTradeUrl"><?php echo esc_html( mf_get( 'live_link_label', '', 'live' ) ); ?></a>
        </div>
      </div>

      <div class="live-right-col">
        <div class="next-live-banner" role="button" tabindex="0" onclick="openModal('rsvp-modal')" aria-label="رزرو نشست بعدی لایو ترید طلا">
          <img src="<?php echo esc_url( mf_get( 'banner', '', 'live' ) ); ?>" alt="بنر نشست بعدی لایو ترید طلا XAUUSD در MIRRORFA">
          <div class="nlb-scrim">
            <div class="nlb-top">
              <span class="nlb-pill-live"><span class="live-dot"></span><?php echo esc_html( mf_get( 'next_tag', '', 'live' ) ); ?></span>
              <span class="nlb-pill-gold"><?php echo esc_html( mf_get( 'next_gold', '', 'live' ) ); ?></span>
            </div>
            <div class="nlb-bottom">
              <b><?php echo esc_html( mf_get( 'next_title', '', 'live' ) ); ?></b>
              <span><?php echo esc_html( mf_get( 'next_hint', '', 'live' ) ); ?></span>
            </div>
          </div>
        </div>

        <div class="live-timer-box">
          <div class="timer-label"><?php echo esc_html( mf_get( 'countdown_label', '', 'live' ) ); ?></div>
          <div class="timer-schedule" id="live-schedule-text"><?php echo esc_html( mf_get( 'live_schedule', '', 'general' ) ); ?></div>

          <div class="countdown-grid" id="countdown">
            <div class="cd-cell"><b id="cd-days">00</b><span>روز</span></div>
            <div class="cd-cell"><b id="cd-hours">00</b><span>ساعت</span></div>
            <div class="cd-cell"><b id="cd-mins">00</b><span>دقیقه</span></div>
            <div class="cd-cell"><b id="cd-secs">00</b><span>ثانیه</span></div>
          </div>

          <div class="timer-note"><?php echo esc_html( mf_get( 'timer_note', '', 'live' ) ); ?></div>
          <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;font-size:0.72rem;color:#B8D3EC;">
            <?php foreach ( mf_list( 'chips', 'live' ) as $live_chip ) : ?>
            <span>● <?php echo esc_html( $live_chip['text'] ); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <?php
    $mf_stream_url   = trim( (string) mf_get( 'stream_url', '', 'live' ) );
    $mf_stream_title = mf_get( 'stream_title', '', 'live' );
    if ( $mf_stream_url ) :
    ?>
    <!-- LIVE STREAM PLAYER -->
    <div class="live-stream-box reveal" style="margin-top:26px;border:1px solid rgba(118,214,250,0.18);border-radius:18px;overflow:hidden;background:#07182B;">
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid rgba(118,214,250,0.14);">
        <span class="live-badge" style="margin-bottom:0;"><span class="live-dot"></span><span>LIVE · پخش زنده</span></span>
        <b style="font-size:0.95rem;color:#EAF4FF;font-weight:700;"><?php echo esc_html( $mf_stream_title ); ?></b>
      </div>
      <iframe src="<?php echo esc_url( $mf_stream_url ); ?>" title="<?php echo esc_attr( $mf_stream_title ); ?>"
              style="display:block;width:100%;aspect-ratio:16/9;border:0;background:#000;"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen loading="lazy"></iframe>
    </div>
    <?php endif; ?>

    <!-- RECENT LIVE TRADES ARCHIVE -->
    <div class="archive-box reveal" id="live-archive">
      <div class="archive-head">
        <div class="archive-title-wrap">
          <h3><?php echo esc_html( mf_get( 'archive_title', '', 'live' ) ); ?> (<span class="mono" style="font-size:0.92em;color:#FCD34D;">XAUUSD</span>)</h3>
          <span class="demo-pill"><?php echo esc_html( mf_get( 'archive_tag', '', 'live' ) ); ?></span>
        </div>
        <div class="archive-filters" role="group" aria-label="فیلتر نتیجه لایو ترید">
          <button type="button" class="af-btn active" data-filter="all">همه نشست‌ها</button>
          <button type="button" class="af-btn" data-filter="win">سود</button>
          <button type="button" class="af-btn" data-filter="be">سربه‌سر</button>
          <button type="button" class="af-btn" data-filter="loss">استاپ کنترل‌شده</button>
        </div>
      </div>

      <div class="archive-list cards-grid" id="archive-list"></div>
    </div>
  </div>
</section>

