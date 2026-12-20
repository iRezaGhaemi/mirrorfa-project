<?php
/**
 * Footer: site footer + modals + toast (verbatim from the original site).
 */

?>
<!-- ===========================
     SECTION 7: FOOTER
=========================== -->
<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="#hero" class="brand">
          <img src="<?php echo esc_url( mf_get( 'logo', '', 'general' ) ); ?>" alt="MIRRORFA">
          <span class="wm">MIRROR<span class="fa-accent">FA</span></span>
        </a>
        <p>
          <?php echo wp_kses( mf_get( 'brand_text', '', 'footer' ), mf_allowed_html() ); ?>
        </p>
      </div>

      <div>
        <h4><?php echo esc_html( mf_get( 'quick_title', '', 'footer' ) ); ?></h4>
        <ul>
          <?php foreach ( mf_list( 'links', 'footer' ) as $flink ) : ?>
          <li><a href="<?php echo esc_url( $flink['url'] ); ?>"<?php echo mf_link_attrs( $flink['url'] ); ?>><?php echo esc_html( $flink['label'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div>
        <h4><?php echo esc_html( mf_get( 'contact_title', '', 'footer' ) ); ?></h4>
        <ul>
          <?php foreach ( mf_list( 'contact_links', 'footer' ) as $flink ) : ?>
          <li><a href="<?php echo esc_url( $flink['url'] ); ?>"<?php echo mf_link_attrs( $flink['url'] ); ?>><?php echo esc_html( $flink['label'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="footer-risk">
      <svg class="footer-risk-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/>
        <line x1="12" y1="17" x2="12.01" y2="17"/>
      </svg>
      <div><strong>هشدار ریسک:</strong> <?php echo wp_kses( mf_get( 'risk', '', 'footer' ), mf_allowed_html() ); ?></div>
    </div>

    <div class="footer-bottom">
      <span>© <?php echo esc_html( mf_get( 'copy_year', '', 'footer' ) ); ?> <span class="en" style="font-weight:700;color:#DCEBF9;">MIRRORFA</span> — <?php echo esc_html( mf_get( 'copyright', '', 'footer' ) ); ?></span>
      <span class="mono" style="font-size:0.75rem;">mirrorfa.io · A Reflection of Smart Trading.</span>
    </div>
  </div>
</footer>


<!-- ===========================
     MODAL: VIDEO PLAYER
=========================== -->
<div class="modal-backdrop" id="video-modal" role="dialog" aria-modal="true" aria-labelledby="vm-title">
  <div class="modal-box">
    <button type="button" class="modal-close" onclick="closeModal('video-modal')" aria-label="بستن">×</button>
    <div class="eyebrow dark" id="vm-badge" style="margin-bottom:8px;">ویدئو آموزشی</div>
    <h3 id="vm-title" style="font-size:1.11rem;font-weight:900;">عنوان ویدئو</h3>
    <p id="vm-desc" style="font-size:0.88rem;color:#A9C4DE;margin-top:4px;"></p>

    <div class="modal-player" id="vm-player"></div>

    <div style="font-size:0.84rem;font-weight:800;color:var(--frost);" id="vm-list-label">نکات کلیدی این آموزش:</div>
    <ul class="modal-checklist" id="vm-list"></ul>
  </div>
</div>

<!-- ===========================
     MODAL: LIVE TRADE RSVP
=========================== -->
<div class="modal-backdrop" id="rsvp-modal" role="dialog" aria-modal="true" aria-labelledby="rm-title">
  <div class="modal-box compact">
    <button type="button" class="modal-close" onclick="closeModal('rsvp-modal')" aria-label="بستن">×</button>
    <div class="live-badge" style="margin-bottom:10px;"><span class="live-dot"></span><span>ثبت‌نام نشست زنده</span></div>
    <h3 id="rm-title" style="font-size:1.06rem;font-weight:900;margin-bottom:6px;">رزرو حضور در لایو ترید طلا (<span class="mono" style="color:#FCD34D;font-size:0.9em;">XAUUSD</span>)</h3>
    <p style="font-size:0.85rem;color:#A7C2DC;margin-bottom:18px;">
      نام و راه ارتباطی خود را وارد کنید تا لینک و یادآور نشست زنده برای شما ارسال شود.
    </p>

    <form id="rsvp-form" novalidate>
      <div class="field">
        <label for="rv-name">نام شما</label>
        <input type="text" id="rv-name" placeholder="مثلاً: سارا رضایی" required>
      </div>
      <div class="field">
        <label for="rv-contact">آیدی تلگرام یا ایمیل</label>
        <input type="text" id="rv-contact" placeholder="@username یا ایمیل" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">تأیید رزرو حضور</button>
      <div class="form-msg" id="rsvp-msg" role="status" aria-live="polite"></div>
    </form>
  </div>
</div>


<!-- =========================================
     COPY-TRADE RULES & CONSENT MODAL
========================================= -->
<div class="modal-backdrop" id="copy-modal" role="dialog" aria-modal="true" aria-labelledby="cm-title">
  <div class="modal-box compact" style="max-width:540px;">
    <button type="button" class="modal-close" onclick="closeModal('copy-modal')" aria-label="بستن">×</button>
    <div class="gold-pill" style="margin-bottom:10px;">قوانین و تأیید · فقط طلا</div>
    <h3 id="cm-title" style="font-size:1.06rem;font-weight:900;margin-bottom:6px;color:#FFFFFF;">شرایط، قوانین و شفافیت سود و ضرر</h3>
    <p style="font-size:0.81rem;color:#A7C2DC;margin-bottom:13px;line-height:1.65;">
      لطفاً پیش از ورود به سایت بروکر همکار (<span class="mono" style="color:#76D6FA;">GTCFX</span>) و فعال‌سازی کپی‌ترید، درصدها و شرایط زیر را با دقت مطالعه کنید:
    </p>

    <div class="copy-stats-grid">
      <div class="copy-stat-card">
        <span class="cs-val" style="color:#34D399;" id="cm-user-pct">۷۰٪</span>
        <span class="cs-lbl">سهم کاربر از سود خالص</span>
      </div>
      <div class="copy-stat-card">
        <span class="cs-val" style="color:#38B6F0;" id="cm-fee-pct">۳۰٪</span>
        <span class="cs-lbl">کارمزد عملکرد پلتفرم</span>
      </div>
      <div class="copy-stat-card">
        <span class="cs-val" style="color:#FCD34D;" id="cm-risk-trade">۰٫۵٪ تا ۱٪</span>
        <span class="cs-lbl">ریسک هدف هر معامله</span>
      </div>
      <div class="copy-stat-card">
        <span class="cs-val" style="color:#FF7B8E;" id="cm-max-dd">۱۰٪</span>
        <span class="cs-lbl">سقف افت مجاز پیشنهادی</span>
      </div>
    </div>
    <div style="font-size:0.71rem;color:#8CA6C2;text-align:center;margin:-6px 0 12px;">
      * ارقام بالا نمونه چیدمان هستند و در بخش <span class="mono">SITE_CONFIG</span> مطابق قرارداد نهایی قابل ویرایش‌اند.
    </div>

    <div class="copy-rules-box">
      <ul>
        <li><strong style="color:#FDE68A;">بازار اختصاصی:</strong> کپی‌تریدینگ در <span class="mono">MIRRORFA</span> صرفاً روی نماد <strong>طلا (<span class="mono">XAUUSD</span>)</strong> اجرا می‌شود.</li>
        <li><strong style="color:#FFFFFF;">محاسبه سود و ضرر:</strong> کارمزد عملکرد تنها روی <strong>سود خالص</strong> محاسبه می‌شود؛ در معاملات زیان‌ده هیچ کارمزدی کسر نمی‌شود، اما اصل سرمایه در معرض نوسان بازار است.</li>
        <li><strong style="color:#FFFFFF;">عدم تضمین سود:</strong> هیچ سود ثابت یا تضمینی وجود ندارد و نتایج شبیه‌سازی‌شده یا گذشته تضمین‌کننده بازده آینده نیستند.</li>
        <li><strong style="color:#FFFFFF;">امنیت و کنترل سرمایه:</strong> حساب معاملاتی به نام خودتان در بروکر <strong>GTCFX</strong> است؛ تیم <span class="mono">MIRRORFA</span> هیچ دسترسی به برداشت وجه ندارد و هر لحظه می‌توانید اتصال را متوقف کنید.</li>
        <li><strong style="color:#FFFFFF;">مسئولیت معامله‌گر:</strong> تنها با سرمایه‌ای وارد شوید که توان پذیرش ریسک از دست دادن بخشی یا کل آن را دارید.</li>
      </ul>
    </div>

    <label class="consent-check" id="consent-label" for="copy-agree">
      <input type="checkbox" id="copy-agree">
      <span>تمامی قوانین، درصدهای سود و ضرر و ریسک معامله در بازار طلا (<span class="mono">XAUUSD</span>) را مطالعه کرده‌ام و با آگاهی کامل موافقم.</span>
    </label>

    <div class="copy-modal-actions">
      <button type="button" class="btn btn-primary btn-confirm" id="copy-confirm-btn" disabled>تأیید و ورود به سایت ←</button>
      <button type="button" class="btn btn-ghost" onclick="closeModal('copy-modal')">انصراف</button>
    </div>
  </div>
</div>


<!-- =========================================
     PRE-REGISTRATION MODAL
========================================= -->
<div class="modal-backdrop" id="prereg-modal" role="dialog" aria-modal="true" aria-labelledby="pm-title">
  <div class="modal-box compact">
    <button type="button" class="modal-close" onclick="closeModal('prereg-modal')" aria-label="بستن">×</button>

    <div id="pr-form-wrap">
      <div class="gold-pill" style="margin-bottom:10px;margin-left:38px;font-size:0.72rem;">پیش‌ثبت‌نام رایگان · فقط طلا (XAUUSD)</div>
      <h3 id="pm-title" style="font-size:1.06rem;font-weight:900;margin-bottom:6px;color:#FFFFFF;">ثبت‌نام در لیست اولویت MIRRORFA</h3>
      <p style="font-size:0.8rem;color:#A7C2DC;margin-bottom:14px;line-height:1.65;">
        اطلاعات خود را وارد کنید تا تیم پشتیبانی برای هماهنگی و راه‌اندازی کپی‌ترید طلا (<span class="mono" style="color:#FCD34D;">XAUUSD</span>) با شما تماس بگیرد.
      </p>

      <div class="pr-err" id="pr-err" role="alert"></div>

      <form id="prereg-form" novalidate>
        <div class="pr-row-2">
          <div class="field">
            <label for="pr-fname">نام <span style="color:#FF7B8E;">*</span></label>
            <input type="text" id="pr-fname" placeholder="مثلاً: آرش" required>
          </div>
          <div class="field">
            <label for="pr-lname">نام خانوادگی <span style="color:#FF7B8E;">*</span></label>
            <input type="text" id="pr-lname" placeholder="مثلاً: مرادی" required>
          </div>
        </div>

        <div class="field">
          <label for="pr-phone">شماره تماس / واتساپ <span style="color:#FF7B8E;">*</span></label>
          <input type="tel" id="pr-phone" dir="ltr" placeholder="0912 345 6789" required>
        </div>

        <div class="field">
          <label for="pr-handle">آیدی تلگرام یا ایمیل (اختیاری)</label>
          <input type="text" id="pr-handle" dir="ltr" placeholder="@username / email@domain.com">
        </div>

        <div class="pr-row-2">
          <div class="field">
            <label for="pr-budget">بازه سرمایه پیشنهادی</label>
            <select id="pr-budget">
              <option value="">انتخاب کنید (اختیاری)</option>
              <option value="زیر ۵۰۰ دلار">زیر ۵۰۰ دلار</option>
              <option value="۵۰۰ تا ۲,۰۰۰ دلار">۵۰۰ تا ۲,۰۰۰ دلار</option>
              <option value="۲,۰۰۰ تا ۱۰,۰۰۰ دلار">۲,۰۰۰ تا ۱۰,۰۰۰ دلار</option>
              <option value="بالای ۱۰,۰۰۰ دلار">بالای ۱۰,۰۰۰ دلار</option>
            </select>
          </div>
          <div class="field">
            <label for="pr-exp">تجربه معامله طلا</label>
            <select id="pr-exp">
              <option value="">انتخاب کنید (اختیاری)</option>
              <option value="تازه‌کار">تازه‌کار</option>
              <option value="متوسط (۶ ماه تا ۲ سال)">متوسط (۶ ماه تا ۲ سال)</option>
              <option value="حرفه‌ای (بیش از ۲ سال)">حرفه‌ای (بیش از ۲ سال)</option>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="pr-note">توضیحات یا سوال شما (اختیاری)</label>
          <textarea id="pr-note" rows="2" placeholder="اگر نکته یا ساعت مناسب تماس دارید بنویسید..."></textarea>
        </div>

        <div class="copy-modal-actions" style="margin-top:6px;">
          <button type="submit" class="btn btn-primary btn-confirm" id="pr-submit-btn">ثبت پیش‌ثبت‌نام ←</button>
          <button type="button" class="btn btn-ghost" onclick="closeModal('prereg-modal')">انصراف</button>
        </div>
      </form>
    </div>

    <div class="pr-success" id="pr-success">
      <div class="pr-success-icon">✓</div>
      <h3 style="font-size:1.08rem;font-weight:900;color:#FFFFFF;margin-bottom:6px;">پیش‌ثبت‌نام شما با موفقیت ثبت شد</h3>
      <p style="font-size:0.84rem;color:#CFE0F1;line-height:1.7;" id="pr-success-msg"></p>
      <div class="pr-ref-chip" id="pr-ref-code">MF-0000</div>
      <p style="font-size:0.74rem;color:#8CA6C2;line-height:1.65;margin-bottom:16px;" id="pr-demo-note">
        در نسخه دمو، اطلاعات شما فقط داخل مرورگر همین دستگاه ذخیره شده است و با اتصال <span class="mono">SITE_CONFIG.preRegEndpoint</span> (مثلاً بک‌اند یا Google Sheets) به‌صورت واقعی ارسال می‌شود.
      </p>
      <button type="button" class="btn btn-primary" style="min-width:160px;" onclick="closeModal('prereg-modal')">بستن</button>
    </div>
  </div>
</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
