<?php
/**
 * Section: Contact (verbatim structure).
 */

?>
<!-- ===========================
     SECTION 6: CONTACT US
=========================== -->
<section class="section section-ice" id="contact">
  <div class="container">
    <div class="sec-head reveal">
      <div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( 'eyebrow', '', 'contact' ) ); ?></div>
      <h2 class="sec-title"><?php echo esc_html( mf_get( 'title', '', 'contact' ) ); ?> <span class="wm dark">MIRROR<span class="fa-accent">FA</span></span></h2>
      <p class="sec-sub">
        <?php echo esc_html( mf_get( 'sub', '', 'contact' ) ); ?>
      </p>
    </div>

    <div class="contact-grid reveal">
      <div class="channels-col">
        <?php
        $mf_channel_icons = array(
            'telegram'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>',
            'instagram' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
            'mail'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>',
            'link'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
        );
        foreach ( mf_list( 'channels', 'contact' ) as $mf_ch ) {
            $mf_ch_icon   = isset( $mf_ch['icon'] ) ? $mf_ch['icon'] : 'link';
            $mf_ch_title  = isset( $mf_ch['title'] ) ? $mf_ch['title'] : '';
            $mf_ch_handle = isset( $mf_ch['handle'] ) ? $mf_ch['handle'] : '';
            $mf_ch_url    = isset( $mf_ch['url'] ) ? trim( (string) $mf_ch['url'] ) : '';
            $mf_ch_attrs  = '';

            if ( 'mail' === $mf_ch_icon ) {
                $mf_ch_href = 'mailto:' . A( $mf_ch_handle ? $mf_ch_handle : mf_get( 'email', '', 'general' ) );
            } elseif ( $mf_ch_url ) {
                $mf_ch_href  = $mf_ch_url;
                $mf_ch_attrs = ' target="_blank" rel="noopener noreferrer"';
            } elseif ( 'telegram' === $mf_ch_icon ) {
                $mf_ch_href  = '#telegram';
                $mf_ch_attrs = ' data-cfg-link="telegramUrl"';
            } elseif ( 'instagram' === $mf_ch_icon ) {
                $mf_ch_href  = '#instagram';
                $mf_ch_attrs = ' data-cfg-link="instagramUrl"';
            } else {
                $mf_ch_href = '#';
            }
            ?>
        <a href="<?php echo esc_url( $mf_ch_href ); ?>" class="channel-card"<?php echo $mf_ch_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
          <div class="ch-ico">
            <?php echo isset( $mf_channel_icons[ $mf_ch_icon ] ) ? $mf_channel_icons[ $mf_ch_icon ] : $mf_channel_icons['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </div>
          <div class="ch-txt">
            <b><?php echo esc_html( $mf_ch_title ); ?></b>
            <span class="en"><?php echo esc_html( $mf_ch_handle ); ?></span>
          </div>
          <span class="ch-arrow">‹</span>
        </a>
        <?php } ?>

        <div class="security-alert">
          <strong><?php echo esc_html( mf_get( 'sec_title', '', 'contact' ) ); ?></strong>
  <?php echo wp_kses( mf_get( 'sec_text', '', 'contact' ), mf_allowed_html() ); ?>
        </div>
      </div>

      <div class="contact-form-card">
        <h3><?php echo esc_html( mf_get( 'form_title', '', 'contact' ) ); ?></h3>
        <p class="cf-sub"><?php echo esc_html( mf_get( 'form_sub', '', 'contact' ) ); ?></p>

        <form id="contact-form" novalidate>
          <div class="form-row">
            <div class="field">
              <label for="cf-name">نام و نام خانوادگی</label>
              <input type="text" id="cf-name" placeholder="مثلاً: علی محمدی" required>
            </div>
            <div class="field">
              <label for="cf-contact">آیدی تلگرام یا ایمیل</label>
              <input type="text" id="cf-contact" placeholder="@username یا ایمیل" required>
            </div>
          </div>

          <div class="field">
            <label for="cf-phone">شماره موبایل (اختیاری — برای دریافت پاسخ پیامکی)</label>
            <input type="tel" id="cf-phone" dir="ltr" inputmode="numeric" placeholder="09xxxxxxxxx">
          </div>

          <div class="field">
            <label for="cf-topic">موضوع پیام</label>
            <select id="cf-topic">
              <option value="setup">راهنمایی ثبت‌نام و اتصال حساب</option>
              <option value="risk">سؤال درباره ریسک و توقف کپی‌ترید</option>
              <option value="live">شرکت در لایو ترید هفتگی</option>
              <option value="partner">همکاری / IB</option>
              <option value="other">سایر موارد</option>
            </select>
          </div>

          <div class="field">
            <label for="cf-message">متن پیام</label>
            <textarea id="cf-message" placeholder="سؤال یا موضوع خود را کوتاه بنویسید..." required></textarea>
          </div>

          <button type="submit" class="btn btn-solid-blue" style="width:100%;">
            <span><?php echo esc_html( mf_get( 'form_btn', '', 'contact' ) ); ?></span>
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
          </button>
          <div class="form-msg" id="contact-msg" role="status" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </div>
</section>

