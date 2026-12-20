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
        <a href="#telegram" class="channel-card" data-cfg-link="telegramUrl">
          <div class="ch-ico">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
          </div>
          <div class="ch-txt">
            <b><?php echo esc_html( mf_get( 'ch_tg_title', '', 'contact' ) ); ?></b>
            <span class="en" id="tg-handle-el"><?php echo esc_html( mf_get( 'telegram_handle', '', 'general' ) ); ?></span>
          </div>
          <span class="ch-arrow">‹</span>
        </a>

        <a href="#instagram" class="channel-card" data-cfg-link="instagramUrl">
          <div class="ch-ico">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
          </div>
          <div class="ch-txt">
            <b><?php echo esc_html( mf_get( 'ch_ig_title', '', 'contact' ) ); ?></b>
            <span class="en" id="ig-handle-el"><?php echo esc_html( mf_get( 'instagram_handle', '', 'general' ) ); ?></span>
          </div>
          <span class="ch-arrow">‹</span>
        </a>

        <a href="mailto:<?php echo A( mf_get( 'email', '', 'general' ) ); ?>" class="channel-card" data-cfg-mailto="email">
          <div class="ch-ico">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg>
          </div>
          <div class="ch-txt">
            <b><?php echo esc_html( mf_get( 'ch_email_title', '', 'contact' ) ); ?></b>
            <span class="en" id="email-el"><?php echo esc_html( mf_get( 'email', '', 'general' ) ); ?></span>
          </div>
          <span class="ch-arrow">‹</span>
        </a>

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

