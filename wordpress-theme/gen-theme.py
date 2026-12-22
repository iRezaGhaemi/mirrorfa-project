#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""Generate MIRRORFA WP theme templates/assets verbatim from index.html."""
import os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "index.html")
THEME = os.path.join(ROOT, "wordpress-theme", "mirrorfa")

with open(SRC, encoding="utf-8") as f:
    LINES = f.read().split("\n")  # LINES[0] == line 1


def block(a, b):
    """Lines a..b inclusive (1-based)."""
    return "\n".join(LINES[a - 1 : b])


def repl(text, old, new, count=1, label=""):
    n = text.count(old)
    if n != count:
        sys.exit(f"REPL FAIL [{label}] expected={count} found={n}: {old[:90]!r}")
    return text.replace(old, new)


def span(text, start, end, new, label=""):
    i = text.find(start)
    if i < 0:
        sys.exit(f"SPAN START FAIL [{label}]: {start[:90]!r}")
    j = text.find(end, i)
    if j < 0:
        sys.exit(f"SPAN END FAIL [{label}]: {end[:60]!r}")
    j += len(end)
    return text[:i] + new + text[j:]


def write(rel, content):
    path = os.path.join(THEME, rel)
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w", encoding="utf-8") as f:
        f.write(content)
    print(f"  wrote {rel} ({len(content)} bytes)")


E = "esc_html"
U = "esc_url"
A = "esc_attr"

# ───────────────────────── header.php ─────────────────────────
h = block(3073, 3118)
h = repl(h, '<img src="/assets/asset-1.png" alt="نماد MIRRORFA">',
         f'<img src="<?php {U}( mf_get( \'logo\', \'\', \'general\' ) ); ?>" alt="نماد MIRRORFA">', label="hd-logo")
h = repl(h, '<span class="brand-tagline">بازتابی از معاملات هوشمند</span>',
         '<?php ' + E + '( mf_get( \'brand_tagline\', \'\', \'footer\' ) ); ?>', label="hd-tagline")
h = repl(h, '''    <ul class="nav-links" id="nav-links">
      <li><a href="#broker">بروکر همکار</a></li>
      <li><a href="#tutorials">ویدئوهای آموزشی</a></li>
      <li><a href="#control">کنترل و ریسک</a></li>
      <li><a href="#live">لایو ترید</a></li>
      <li><a href="#contact">ارتباط با ما</a></li>
      <li><a href="#faq">سوالات متداول</a></li>
    </ul>''',
         '''    <ul class="nav-links" id="nav-links">
      <?php foreach ( mf_list( 'nav_links', 'nav' ) as $mlink ) : ?>
        <li><a href="<?php echo esc_url( $mlink['url'] ); ?>"><?php echo esc_html( $mlink['label'] ); ?></a></li>
      <?php endforeach; ?>
    </ul>''', label="hd-navlinks")
h = repl(h, 'data-open-prereg>پیش‌ثبت‌نام</button>',
         'data-open-prereg><?php echo esc_html( mf_get( \'nav_prereg\', \'\', \'nav\' ) ); ?></button>', label="hd-prereg")
h = repl(h, 'data-cfg-link="copyTradeUrl">شروع کپی‌ترید</a>',
         'data-cfg-link="copyTradeUrl"><?php echo esc_html( mf_get( \'nav_cta\', \'\', \'nav\' ) ); ?></a>', label="hd-cta")
h = repl(h, '''    <a href="#broker">بروکر همکار</a>
    <a href="#tutorials">۴ ویدئو آموزشی</a>
    <a href="#control">سلب مسئولیت و کنترل کاربر</a>
    <a href="#live">لایو ترید هفتگی</a>
    <a href="#contact">ارتباط با ما</a>
    <a href="#faq">سوالات متداول</a>''',
         '''    <?php foreach ( mf_list( 'drawer_links', 'nav' ) as $dlink ) : ?>
      <a href="<?php echo esc_url( $dlink['url'] ); ?>"><?php echo esc_html( $dlink['label'] ); ?></a>
    <?php endforeach; ?>''', label="hd-drawer")
h = repl(h, 'data-cfg-link="copyTradeUrl">شروع کپی‌تریدینگ</a>',
         'data-cfg-link="copyTradeUrl"><?php echo esc_html( mf_get( \'nav_cta_drawer\', \'\', \'nav\' ) ); ?></a>', label="hd-drawer-cta")
h = repl(h, 'data-open-prereg>پیش‌ثبت‌نام رایگان</button>',
         'data-open-prereg><?php echo esc_html( mf_get( \'nav_prereg_drawer\', \'\', \'nav\' ) ); ?></button>', label="hd-drawer-prereg")

header_php = f'''<?php
/**
 * Header: HTML skeleton + fixed navigation (verbatim from the original site).
 */
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>

{h}
'''
write("header.php", header_php)

# ───────────────────────── section-hero.php ─────────────────────────
s = block(3119, 3234)
s = repl(s, '<span>کپی‌تریدینگ شفاف · <strong style="color:#FDE68A;font-weight:700;">فقط روی طلا (XAUUSD)</strong></span>',
         '<span><?php echo esc_html( mf_get( \'kicker\', \'\', \'hero\' ) ); ?> <strong style="color:#FDE68A;font-weight:700;"><?php echo esc_html( mf_get( \'kicker_strong\', \'\', \'hero\' ) ); ?></strong></span>', label="hero-kicker")
s = repl(s, '<h1 class="hero-wm">با میرور فا <span class="fa-accent" style="white-space:nowrap;">همگام معامله کن</span></h1>',
         '<h1 class="hero-wm"><?php echo esc_html( mf_get( \'h1\', \'\', \'hero\' ) ); ?> <span class="fa-accent" style="white-space:nowrap;"><?php echo esc_html( mf_get( \'h1_accent\', \'\', \'hero\' ) ); ?></span></h1>', label="hero-h1")
s = repl(s, '<div class="hero-title">بازتابی از <span>معاملات هوشمند.</span></div>',
         '<div class="hero-title"><?php echo esc_html( mf_get( \'title_main\', \'\', \'hero\' ) ); ?> <span><?php echo esc_html( mf_get( \'title_accent\', \'\', \'hero\' ) ); ?></span></div>', label="hero-title")
s = repl(s, '<div class="hero-en-tag en">A Reflection of Smart Trading.</div>',
         '<div class="hero-en-tag en"><?php echo esc_html( mf_get( \'en_tag\', \'\', \'hero\' ) ); ?></div>', label="hero-en")
s = span(s, '<p class="hero-desc">', '</p>',
         '<p class="hero-desc">\n        <?php echo wp_kses( mf_get( \'desc\', \'\', \'hero\' ), mf_allowed_html() ); ?>\n      </p>', label="hero-desc")
s = repl(s, '<span>شروع کپی‌تریدینگ</span>', '<?php echo esc_html( mf_get( \'cta1_label\', \'\', \'hero\' ) ); ?>', label="hero-cta1")
s = repl(s, '<span>مشاهده آموزش‌ها</span>', '<?php echo esc_html( mf_get( \'cta2_label\', \'\', \'hero\' ) ); ?>', label="hero-cta2")
s = repl(s, '<span>پیش‌ثبت‌نام</span>', '<?php echo esc_html( mf_get( \'prereg_label\', \'\', \'hero\' ) ); ?>', label="hero-prereg")
# trust block
trust_icons = [
    '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
    '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><rect x="9" y="9" width="2" height="6"/><rect x="13" y="9" width="2" height="6"/></svg>',
    '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>',
]
trust_php = "      <div class=\"hero-trust\">\n"
trust_php += "        <?php $trust_items = mf_list( 'trust', 'hero' ); ?>\n"
trust_php += "        <?php foreach ( $trust_items as $ti => $trust_item ) : ?>\n"
trust_php += "        <div class=\"trust-item\">\n"
trust_php += "          <?php\n"
trust_php += "          $trust_svgs = array(\n"
for ico in trust_icons:
    trust_php += f"            '{ico}',\n"
trust_php += "          );\n"
trust_php += "          echo $trust_svgs[ ( $ti % 3 ) ]; // phpcs:ignore\n"
trust_php += "          ?>\n"
trust_php += "          <span><?php echo esc_html( $trust_item['text'] ); ?></span>\n"
trust_php += "        </div>\n"
trust_php += "        <?php endforeach; ?>\n"
trust_php += "      </div>"
s = span(s, '      <div class="hero-trust">', '\n      </div>', trust_php, label="hero-trust")
s = repl(s, '<img src="/assets/asset-1.png" alt="نشان MIRRORFA" style="width:28px;height:auto;">',
         '<img src="<?php echo esc_url( mf_get( \'logo\', \'\', \'general\' ) ); ?>" alt="نشان MIRRORFA" style="width:28px;height:auto;">', label="hero-term-logo")
s = repl(s, 'ترمینال بازتاب حساب‌ها', '<?php echo esc_html( mf_get( \'term_title\', \'\', \'hero\' ) ); ?>', label="hero-term-title")
s = repl(s, 'XAUUSD · Copy Engine', '<?php echo esc_html( mf_get( \'term_sub\', \'\', \'hero\' ) ); ?>', label="hero-term-sub")
s = repl(s, '<span class="chart-live-dot"></span>شبیه‌سازی زنده</span>',
         '<span class="chart-live-dot"></span><?php echo esc_html( mf_get( \'term_live\', \'\', \'hero\' ) ); ?></span>', label="hero-term-live")
s = repl(s, '<b class="mono pos" id="hero-wr">68.2%</b>',
         '<b class="mono pos" id="hero-wr"><?php echo esc_html( mf_get( \'wr\', \'\', \'hero\' ) ); ?></b>', label="hero-wr")
s = repl(s, '<span>نرخ برد نمایشی</span>', '<span><?php echo esc_html( mf_get( \'wr_label\', \'\', \'hero\' ) ); ?></span>', label="hero-wr-label")
s = repl(s, '<b class="mono sky">98.4%</b>', '<b class="mono sky"><?php echo esc_html( mf_get( \'match\', \'\', \'hero\' ) ); ?></b>', label="hero-match")
s = repl(s, '<span>تطابق اجرا</span>', '<span><?php echo esc_html( mf_get( \'match_label\', \'\', \'hero\' ) ); ?></span>', label="hero-match-label")
s = repl(s, '<b class="mono neg">-10%</b>', '<b class="mono neg"><?php echo esc_html( mf_get( \'dd_val\', \'\', \'hero\' ) ); ?></b>', label="hero-dd")
s = repl(s, '<span>سقف افت مجاز</span>', '<span><?php echo esc_html( mf_get( \'dd_label\', \'\', \'hero\' ) ); ?></span>', label="hero-dd-label")
s = repl(s, '<span style="font-weight:700;white-space:nowrap;">اعلان‌های بازتاب</span>',
         '<span style="font-weight:700;white-space:nowrap;"><?php echo esc_html( mf_get( \'notif_title\', \'\', \'hero\' ) ); ?></span>', label="hero-notif-title")
s = repl(s, 'white-space:nowrap;">شبیه‌سازی نمایشی</span>',
         'white-space:nowrap;"><?php echo esc_html( mf_get( \'notif_tag\', \'\', \'hero\' ) ); ?></span>', label="hero-notif-tag")
s = repl(s, '<div class="mirror-foot-note">چارت، نام‌ها، تصاویر و مبالغ اعلان‌ها صرفاً شبیه‌سازی نمایشی رابط کاربری هستند؛ گزارش واقعی کاربران یا تضمین سود نیستند.</div>',
         '<div class="mirror-foot-note"><?php echo esc_html( mf_get( \'foot_note\', \'\', \'hero\' ) ); ?></div>', label="hero-foot")
write("template-parts/section-hero.php", '<?php\n/**\n * Section: Hero (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-broker.php ─────────────────────────
s = block(3235, 3363)
s = repl(s, '<div class="eyebrow"><span class="diamond"></span> قدم اول · بروکر همکار</div>',
         '<div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( \'eyebrow\', \'\', \'broker\' ) ); ?></div>', label="br-eyebrow")
s = repl(s, '<h2 class="sec-title">ثبت‌نام در بروکر همکار رسمی</h2>',
         '<h2 class="sec-title"><?php echo esc_html( mf_get( \'title\', \'\', \'broker\' ) ); ?></h2>', label="br-title")
s = span(s, '<p class="sec-sub">', '</p>',
         '<p class="sec-sub">\n        <?php echo wp_kses( mf_get( \'sub\', \'\', \'broker\' ), mf_allowed_html() ); ?>\n      </p>', label="br-sub")
s = repl(s, '<img src="/assets/asset-2.png" alt="لوگوی رسمی بروکر GTCFX">',
         '<img src="<?php echo esc_url( mf_get( \'broker_logo\', \'\', \'general\' ) ); ?>" alt="لوگوی رسمی بروکر <?php echo A( mf_get( \'broker_name\', \'\', \'general\' ) ); ?>">', label="br-logo")
s = repl(s, '<div class="broker-logo-meta" id="broker-sub-el">پورتال رسمی web.mygtc.app · تأسیس ۲۰۱۲</div>',
         '<div class="broker-logo-meta" id="broker-sub-el"><?php echo esc_html( mf_get( \'broker_subtitle\', \'\', \'general\' ) ); ?></div>', label="br-sub-el")
s = repl(s, 'id="broker-name-el">GTCFX (جی‌تی‌سی‌اف‌ایکس)</div>',
         'id="broker-name-el"><?php echo esc_html( mf_get( \'broker_name\', \'\', \'general\' ) ); ?></div>', label="br-name-el")
s = repl(s, 'زیرساخت اجرای سریع، اسپرد شفاف و دسترسی کنترل‌شده',
         '<?php echo esc_html( mf_get( \'brand_title\', \'\', \'broker\' ) ); ?>', label="br-brand-title")
s = span(s, '<p style="font-size:0.92rem;color:rgba(219,234,250,0.82);line-height:1.8;">', '</p>',
         '<p style="font-size:0.92rem;color:rgba(219,234,250,0.82);line-height:1.8;">\n            <?php echo wp_kses( mf_get( \'brand_desc\', \'\', \'broker\' ), mf_allowed_html() ); ?>\n          </p>', label="br-brand-desc")
# specs
specs_php = '''        <div class="broker-specs">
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
        </div>'''
s = span(s, '        <div class="broker-specs">', '\n        </div>', specs_php, label="br-specs")
s = repl(s, 'چرا این بروکر برای شروع کپی‌ترید انتخاب شده است؟',
         '<?php echo esc_html( mf_get( \'feat_title\', \'\', \'broker\' ) ); ?>', label="br-feat-title")
# features block
feat_icons = [
    '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
    '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
]
feat_php = '''          <div class="broker-features">
            <?php $broker_features = mf_list( 'features', 'broker' ); ?>
            <?php foreach ( $broker_features as $fi => $bf ) : ?>
            <div class="bf-item">
              <div class="bf-ico">
                <?php
                $bf_svgs = array(
'''
for ico in feat_icons:
    feat_php += f"                  '{ico}',\n"
feat_php += '''                );
                echo $bf_svgs[ ( $fi % 4 ) ]; // phpcs:ignore
                ?>
              </div>
              <h3><?php echo esc_html( $bf['title'] ); ?></h3>
              <p><?php echo esc_html( $bf['text'] ); ?></p>
            </div>
            <?php endforeach; ?>
          </div>'''
s = span(s, '          <div class="broker-features">', '\n          </div>', feat_php, label="br-features")
s = repl(s, '<span>ثبت‌نام در بروکر همکار</span>',
         '<span><?php echo esc_html( mf_get( \'cta_label\', \'\', \'broker\' ) ); ?></span>', label="br-cta")
s = repl(s, '<span>دیدن ویدئوی نحوه ثبت‌نام</span>',
         '<span><?php echo esc_html( mf_get( \'cta_video_label\', \'\', \'broker\' ) ); ?></span>', label="br-cta-video")
s = span(s, '<div class="broker-hint" style="margin-top:12px;">', '</div>',
         '<div class="broker-hint" style="margin-top:12px;">\n            <?php echo wp_kses( mf_get( \'cta_hint\', \'\', \'broker\' ), mf_allowed_html() ); ?>\n          </div>', label="br-hint")
steps_nums = ['۱', '۲', '۳']
steps_php = '''    <div class="steps-strip reveal">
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
    </div>'''
s = span(s, '    <div class="steps-strip reveal">', '\n    </div>', steps_php, label="br-steps")
write("template-parts/section-broker.php", '<?php\n/**\n * Section: Broker partner (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-tutorials.php ─────────────────────────
s = block(3364, 3460)
s = repl(s, '<div class="eyebrow"><span class="diamond"></span> آموزش قدم‌به‌قدم</div>',
         '<div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( \'eyebrow\', \'\', \'tutorials\' ) ); ?></div>', label="tu-eyebrow")
s = repl(s, '<h2 class="sec-title">۴ ویدئوی آموزشی پیش از شروع</h2>',
         '<h2 class="sec-title"><?php echo esc_html( mf_get( \'title\', \'\', \'tutorials\' ) ); ?></h2>', label="tu-title")
s = span(s, '<p class="sec-sub">', '</p>',
         '<p class="sec-sub">\n        <?php echo esc_html( mf_get( \'sub\', \'\', \'tutorials\' ) ); ?>\n      </p>', label="tu-sub")
tu_loop = '''    <div class="videos-grid reveal">
      <?php $tutorial_videos = mf_list( 'videos', 'tutorials' ); ?>
      <?php foreach ( $tutorial_videos as $vi => $vid ) : ?>
      <button type="button" class="video-card" onclick="openVideoModal(<?php echo intval( $vi ); ?>)">
        <div class="video-thumb">
          <img class="cover-img" src="<?php echo esc_url( $vid['cover'] ); ?>" alt="<?php echo A( $vid['title'] ); ?>">
          <span class="video-step-badge"><?php echo esc_html( $vid['badge'] ); ?></span>
          <div class="play-circle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" style="margin-right:-2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
          </div>
          <span class="video-dur mono"><?php echo esc_html( $vid['duration'] ); ?></span>
        </div>
        <div class="video-body">
          <h3><?php echo esc_html( $vid['title'] ); ?></h3>
          <p><?php echo wp_kses( $vid['desc'], mf_allowed_html() ); ?></p>
          <div class="video-meta-row">
            <span>مشاهده ویدئو و چک‌لیست</span>
            <span>←</span>
          </div>
        </div>
      </button>
      <?php endforeach; ?>
    </div>'''
s = span(s, '    <div class="videos-grid reveal">', '\n    </div>', tu_loop, label="tu-grid")
write("template-parts/section-tutorials.php", '<?php\n/**\n * Section: Tutorials rail (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-control.php ─────────────────────────
s = block(3461, 3542)
s = repl(s, '<div class="eyebrow"><span class="diamond"></span> شفافیت و اختیار کاربر</div>',
         '<div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( \'eyebrow\', \'\', \'control\' ) ); ?></div>', label="co-eyebrow")
s = repl(s, '<h2 class="sec-title">مدیریت دست خودتان است؛ هر زمان خواستید متوقف کنید</h2>',
         '<h2 class="sec-title"><?php echo esc_html( mf_get( \'title\', \'\', \'control\' ) ); ?></h2>', label="co-title")
s = span(s, '<p class="sec-sub">', '</p>',
         '<p class="sec-sub">\n        <?php echo esc_html( mf_get( \'sub\', \'\', \'control\' ) ); ?>\n      </p>', label="co-sub")
s = repl(s, '۴ اصل کنترل کامل کاربر', '<?php echo esc_html( mf_get( \'panel_title\', \'\', \'control\' ) ); ?>', label="co-panel-title")
ctrl_icons = [
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="12" r="10"/><rect x="9" y="9" width="2.2" height="6" rx="0.5"/><rect x="12.8" y="9" width="2.2" height="6" rx="0.5"/></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
]
ctrl_php = '''          <div class="control-list">
            <?php $control_principles = mf_list( 'principles', 'control' ); ?>
            <?php foreach ( $control_principles as $ci => $principle ) : ?>
            <div class="ctrl-item">
              <?php
              $ctrl_svgs = array(
'''
for ico in ctrl_icons:
    ctrl_php += f"                '{ico}',\n"
ctrl_php += '''              );
              echo $ctrl_svgs[ ( $ci % 4 ) ]; // phpcs:ignore
              ?>
              <h3><?php echo esc_html( $principle['title'] ); ?></h3>
              <p><?php echo esc_html( $principle['text'] ); ?></p>
            </div>
            <?php endforeach; ?>
          </div>'''
s = span(s, '          <div class="control-list">', '\n          </div>', ctrl_php, label="co-list")
s = repl(s, '<b id="sim-title">پیش‌نمایش کنترل اتصال: کپی‌ترید فعال است</b>',
         '<b id="sim-title"><?php echo esc_html( mf_get( \'sim_title\', \'\', \'control\' ) ); ?></b>', label="co-sim-title")
s = repl(s, '<span id="sim-desc">نمونه نمایشی — با یک کلیک می‌توانید بازتاب معاملات جدید را متوقف کنید.</span>',
         '<span id="sim-desc"><?php echo esc_html( mf_get( \'sim_desc\', \'\', \'control\' ) ); ?></span>', label="co-sim-desc")
s = repl(s, '<button type="button" class="sim-toggle-btn" id="sim-toggle-btn">توقف نمایشی</button>',
         '<button type="button" class="sim-toggle-btn" id="sim-toggle-btn"><?php echo esc_html( mf_get( \'sim_btn\', \'\', \'control\' ) ); ?></button>', label="co-sim-btn")
s = repl(s, '<h3>سلب مسئولیت و افشای ریسک</h3>',
         '<h3><?php echo esc_html( mf_get( \'disc_title\', \'\', \'control\' ) ); ?></h3>', label="co-disc-title")
s = repl(s, '<span>لطفاً پیش از اتصال حساب با دقت مطالعه کنید</span>',
         '<span><?php echo esc_html( mf_get( \'disc_sub\', \'\', \'control\' ) ); ?></span>', label="co-disc-sub")
disc_php = '''          <ul class="disc-points">
            <?php foreach ( mf_list( 'disc_points', 'control' ) as $disc_point ) : ?>
            <li><?php echo wp_kses( $disc_point['text'], mf_allowed_html() ); ?></li>
            <?php endforeach; ?>
          </ul>'''
s = span(s, '          <ul class="disc-points">', '          </ul>', disc_php, label="co-disc-points")
s = span(s, '        <div class="disc-footer">', '\n        </div>',
         '        <div class="disc-footer">\n          <?php echo esc_html( mf_get( \'disc_footer\', \'\', \'control\' ) ); ?>\n        </div>', label="co-disc-footer")
write("template-parts/section-control.php", '<?php\n/**\n * Section: Control & disclaimer (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-live.php ─────────────────────────
s = block(3543, 3650)
s = repl(s, '<h2 class="sec-title light" style="margin-bottom:14px;">لایو ترید هفتگی؛ منحصراً روی <span style="color:#FCD34D;">طلا (XAUUSD)</span></h2>',
         '<h2 class="sec-title light" style="margin-bottom:14px;"><?php echo esc_html( mf_get( \'title\', \'\', \'live\' ) ); ?> <span style="color:#FCD34D;">طلا (XAUUSD)</span></h2>', label="li-title")
s = span(s, '<p class="sec-sub light">', '</p>',
         '<p class="sec-sub light">\n          <?php echo wp_kses( mf_get( \'sub\', \'\', \'live\' ), mf_allowed_html() ); ?>\n        </p>', label="li-sub")
agenda_php = '''        <div class="live-agenda">
          <?php $live_agenda = mf_list( 'agenda', 'live' ); ?>
          <?php foreach ( $live_agenda as $ai => $agenda_item ) : ?>
          <div class="la-item"<?php echo 0 === $ai ? ' style="border-color:rgba(250,204,21,0.28);"' : ''; ?>>
            <b<?php echo 0 === $ai ? ' style="color:#FDE68A;"' : ''; ?>><?php echo esc_html( $agenda_item['title'] ); ?></b>
            <span><?php echo esc_html( $agenda_item['text'] ); ?></span>
          </div>
          <?php endforeach; ?>
        </div>'''
s = span(s, '        <div class="live-agenda">', '\n        </div>', agenda_php, label="li-agenda")
s = repl(s, '<span>شرکت در لایو ترید بعدی</span>',
         '<span><?php echo esc_html( mf_get( \'rsvp_label\', \'\', \'live\' ) ); ?></span>', label="li-rsvp")
s = repl(s, 'data-cfg-link="liveTradeUrl">لینک مستقیم اتاق لایو</a>',
         'data-cfg-link="liveTradeUrl"><?php echo esc_html( mf_get( \'live_link_label\', \'\', \'live\' ) ); ?></a>', label="li-live-link")
s = repl(s, '<img src="/assets/asset-7.webp" alt="بنر نشست بعدی لایو ترید طلا XAUUSD در MIRRORFA">',
         '<img src="<?php echo esc_url( mf_get( \'banner\', \'\', \'live\' ) ); ?>" alt="بنر نشست بعدی لایو ترید طلا XAUUSD در MIRRORFA">', label="li-banner")
s = repl(s, '<span class="nlb-pill-live"><span class="live-dot"></span>LIVE · نشست بعدی</span>',
         '<span class="nlb-pill-live"><span class="live-dot"></span><?php echo esc_html( mf_get( \'next_tag\', \'\', \'live\' ) ); ?></span>', label="li-next-tag")
s = repl(s, '<span class="nlb-pill-gold">فقط طلا · XAUUSD</span>',
         '<span class="nlb-pill-gold"><?php echo esc_html( mf_get( \'next_gold\', \'\', \'live\' ) ); ?></span>', label="li-next-gold")
s = repl(s, '<b>لایو ترید بعدی: تحلیل و اجرای زنده طلا</b>',
         '<b><?php echo esc_html( mf_get( \'next_title\', \'\', \'live\' ) ); ?></b>', label="li-next-title")
s = repl(s, '<span>برای رزرو رایگان و دریافت یادآور کلیک کنید ←</span>',
         '<span><?php echo esc_html( mf_get( \'next_hint\', \'\', \'live\' ) ); ?></span>', label="li-next-hint")
s = repl(s, '<div class="timer-label">زمان باقی‌مانده تا نشست زنده بعدی</div>',
         '<div class="timer-label"><?php echo esc_html( mf_get( \'countdown_label\', \'\', \'live\' ) ); ?></div>', label="li-cd-label")
s = repl(s, '<div class="timer-schedule" id="live-schedule-text">چهارشنبه‌ها و شنبه‌ها · ساعت ۲۰:۰۰ (تهران)</div>',
         '<div class="timer-schedule" id="live-schedule-text"><?php echo esc_html( mf_get( \'live_schedule\', \'\', \'general\' ) ); ?></div>', label="li-schedule")
s = repl(s, '<div class="timer-note">زمان‌بندی فوق نمونه است و در بخش <span class="mono">SITE_CONFIG</span> تنظیم می‌شود.</div>',
         '<div class="timer-note"><?php echo esc_html( mf_get( \'timer_note\', \'\', \'live\' ) ); ?></div>', label="li-timer-note")
chips_php = '''          <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;font-size:0.72rem;color:#B8D3EC;">
            <?php foreach ( mf_list( 'chips', 'live' ) as $live_chip ) : ?>
            <span>● <?php echo esc_html( $live_chip['text'] ); ?></span>
            <?php endforeach; ?>
          </div>'''
s = span(s, '          <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;font-size:0.72rem;color:#B8D3EC;">', '          </div>', chips_php, label="li-chips")
s = repl(s, '<h3>لایو تریدهای اخیر طلا (<span class="mono" style="font-size:0.92em;color:#FCD34D;">XAUUSD</span>)</h3>',
         '<h3><?php echo esc_html( mf_get( \'archive_title\', \'\', \'live\' ) ); ?> (<span class="mono" style="font-size:0.92em;color:#FCD34D;">XAUUSD</span>)</h3>', label="li-arch-title")
s = repl(s, '<span class="demo-pill">نمونه چیدمان · قابل ویرایش</span>',
         '<span class="demo-pill"><?php echo esc_html( mf_get( \'archive_tag\', \'\', \'live\' ) ); ?></span>', label="li-arch-tag")
write("template-parts/section-live.php", '<?php\n/**\n * Section: Live trading (verbatim structure; archive list rendered by JS).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-testimonials.php ─────────────────────────
s = block(3651, 3759)
s = repl(s, '<div class="eyebrow"><span class="diamond"></span> رضایت مشتریان</div>',
         '<div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( \'eyebrow\', \'\', \'testimonials\' ) ); ?></div>', label="ts-eyebrow")
s = repl(s, '<h2 class="sec-title">رضایت مشتریان؛ در قالب ویدئو</h2>',
         '<h2 class="sec-title"><?php echo esc_html( mf_get( \'title\', \'\', \'testimonials\' ) ); ?></h2>', label="ts-title")
s = span(s, '<p class="sec-sub">', '</p>',
         '<p class="sec-sub">\n        <?php echo esc_html( mf_get( \'sub\', \'\', \'testimonials\' ) ); ?>\n      </p>', label="ts-sub")
ts_loop = '''    <div class="tstm-strip reveal">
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
    </div>'''
s = span(s, '    <div class="tstm-strip reveal">', '\n    </div>', ts_loop, label="ts-strip")
write("template-parts/section-testimonials.php", '<?php\n/**\n * Section: Testimonials rail (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-contact.php ─────────────────────────
s = block(3760, 3856)
s = repl(s, '<div class="eyebrow"><span class="diamond"></span> پشتیبانی و ارتباط مستقیم</div>',
         '<div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( \'eyebrow\', \'\', \'contact\' ) ); ?></div>', label="ct-eyebrow")
s = repl(s, '<h2 class="sec-title">ارتباط با تیم <span class="wm dark">MIRROR<span class="fa-accent">FA</span></span></h2>',
         '<h2 class="sec-title"><?php echo esc_html( mf_get( \'title\', \'\', \'contact\' ) ); ?> <span class="wm dark">MIRROR<span class="fa-accent">FA</span></span></h2>', label="ct-title")
s = span(s, '<p class="sec-sub">', '</p>',
         '<p class="sec-sub">\n        <?php echo esc_html( mf_get( \'sub\', \'\', \'contact\' ) ); ?>\n      </p>', label="ct-sub")
s = repl(s, '<b>پشتیبانی رسمی تلگرام</b>', '<b><?php echo esc_html( mf_get( \'ch_tg_title\', \'\', \'contact\' ) ); ?></b>', label="ct-ch-tg")
s = repl(s, '<span class="en" id="tg-handle-el">@mirrorfa_support</span>',
         '<span class="en" id="tg-handle-el"><?php echo esc_html( mf_get( \'telegram_handle\', \'\', \'general\' ) ); ?></span>', label="ct-tg-handle")
s = repl(s, '<b>صفحه رسمی اینستاگرام</b>', '<b><?php echo esc_html( mf_get( \'ch_ig_title\', \'\', \'contact\' ) ); ?></b>', label="ct-ch-ig")
s = repl(s, '<span class="en" id="ig-handle-el">@mirrorfa.official</span>',
         '<span class="en" id="ig-handle-el"><?php echo esc_html( mf_get( \'instagram_handle\', \'\', \'general\' ) ); ?></span>', label="ct-ig-handle")
s = repl(s, '<b>ایمیل رسمی</b>', '<b><?php echo esc_html( mf_get( \'ch_email_title\', \'\', \'contact\' ) ); ?></b>', label="ct-ch-email")
s = repl(s, '<a href="mailto:hello@mirrorfa.io" class="channel-card" data-cfg-mailto="email">',
         '<a href="mailto:<?php echo A( mf_get( \'email\', \'\', \'general\' ) ); ?>" class="channel-card" data-cfg-mailto="email">', label="ct-mailto")
s = repl(s, '<span class="en" id="email-el">hello@mirrorfa.io</span>',
         '<span class="en" id="email-el"><?php echo esc_html( mf_get( \'email\', \'\', \'general\' ) ); ?></span>', label="ct-email-el")
s = repl(s, '<strong>تذکر امنیتی مهم درباره اکانت‌های جعلی</strong>',
         '<strong><?php echo esc_html( mf_get( \'sec_title\', \'\', \'contact\' ) ); ?></strong>', label="ct-sec-title")
sec_span_start = '        تیم <span class="en" style="font-weight:700;">MIRRORFA</span> هرگز در دایرکت'
i = s.find(sec_span_start)
if i < 0:
    sys.exit("CT SEC TEXT FAIL")
j = s.find('</div>', i)
s = s[:i] + '<?php echo wp_kses( mf_get( \'sec_text\', \'\', \'contact\' ), mf_allowed_html() ); ?>\n        ' + s[j:]
s = repl(s, '<h3>ارسال پیام مستقیم</h3>',
         '<h3><?php echo esc_html( mf_get( \'form_title\', \'\', \'contact\' ) ); ?></h3>', label="ct-form-title")
s = repl(s, '<p class="cf-sub">فرم زیر را تکمیل کنید تا کارشناسان ما در کوتاه‌ترین زمان راهنمایی‌تان کنند.</p>',
         '<p class="cf-sub"><?php echo esc_html( mf_get( \'form_sub\', \'\', \'contact\' ) ); ?></p>', label="ct-form-sub")
s = repl(s, '<span>ثبت و ارسال پیام</span>',
         '<span><?php echo esc_html( mf_get( \'form_btn\', \'\', \'contact\' ) ); ?></span>', label="ct-form-btn")
write("template-parts/section-contact.php", '<?php\n/**\n * Section: Contact (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── section-faq.php ─────────────────────────
s = block(3857, 3957)
s = repl(s, '<div class="eyebrow"><span class="diamond"></span> پاسخ به پرسش‌های پرتکرار</div>',
         '<div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( \'eyebrow\', \'\', \'faq\' ) ); ?></div>', label="fq-eyebrow")
s = repl(s, '<h2 class="sec-title">سوالات متداول</h2>',
         '<h2 class="sec-title"><?php echo esc_html( mf_get( \'title\', \'\', \'faq\' ) ); ?></h2>', label="fq-title")
s = span(s, '<p class="sec-sub">', '</p>',
         '<p class="sec-sub">\n        <?php echo esc_html( mf_get( \'sub\', \'\', \'faq\' ) ); ?>\n      </p>', label="fq-sub")
faq_loop = '''    <div class="faq-list reveal" id="faq-list">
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
    </div>'''
s = span(s, '    <div class="faq-list reveal" id="faq-list">', '\n    </div>', faq_loop, label="fq-list")
write("template-parts/section-faq.php", '<?php\n/**\n * Section: FAQ (verbatim structure).\n */\n\n?>\n' + s + "\n")

# ───────────────────────── footer.php ─────────────────────────
f = block(3958, 4012)
f = repl(f, '<img src="/assets/asset-1.png" alt="MIRRORFA">',
         '<img src="<?php echo esc_url( mf_get( \'logo\', \'\', \'general\' ) ); ?>" alt="MIRRORFA">', label="ft-logo")
f = span(f, '<p>', '</p>',
         '<p>\n          <?php echo wp_kses( mf_get( \'brand_text\', \'\', \'footer\' ), mf_allowed_html() ); ?>\n        </p>', label="ft-brand-text")
f = repl(f, '<h4>دسترسی سریع</h4>',
         '<h4><?php echo esc_html( mf_get( \'quick_title\', \'\', \'footer\' ) ); ?></h4>', label="ft-quick")
f = span(f, '''        <ul>
          <li><a href="#hero">شروع کپی‌تریدینگ</a></li>
          <li><a href="#prereg" data-open-prereg>پیش‌ثبت‌نام رایگان</a></li>
          <li><a href="#broker">معرفی بروکر همکار</a></li>
          <li><a href="#tutorials">۴ ویدئو آموزشی</a></li>
          <li><a href="#control">کنترل حساب و سلب مسئولیت</a></li>
        </ul>''', '</ul>',
         '''        <ul>
          <?php foreach ( mf_list( 'links', 'footer' ) as $flink ) : ?>
          <li><a href="<?php echo esc_url( $flink['url'] ); ?>"<?php echo mf_link_attrs( $flink['url'] ); ?>><?php echo esc_html( $flink['label'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>''', label="ft-links")
f = repl(f, '<h4>همراهی و ارتباط</h4>',
         '<h4><?php echo esc_html( mf_get( \'contact_title\', \'\', \'footer\' ) ); ?></h4>', label="ft-contact-title")
f = span(f, '''        <ul>
          <li><a href="#live">شرکت در لایو ترید</a></li>
          <li><a href="#faq">سوالات متداول</a></li>
          <li><a href="#contact">ارتباط با پشتیبانی</a></li>
          <li><a href="#instagram" data-cfg-link="instagramUrl">اینستاگرام رسمی</a></li>
          <li><a href="#telegram" data-cfg-link="telegramUrl">تلگرام رسمی</a></li>
        </ul>''', '</ul>',
         '''        <ul>
          <?php foreach ( mf_list( 'contact_links', 'footer' ) as $flink ) : ?>
          <li><a href="<?php echo esc_url( $flink['url'] ); ?>"<?php echo mf_link_attrs( $flink['url'] ); ?>><?php echo esc_html( $flink['label'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>''', label="ft-contact-links")
f = span(f, '<div><strong>هشدار ریسک:</strong>', '</div>',
         '<div><strong>هشدار ریسک:</strong> <?php echo wp_kses( mf_get( \'risk\', \'\', \'footer\' ), mf_allowed_html() ); ?></div>', label="ft-risk")
f = repl(f, '<span>© ۱۴۰۵ <span class="en" style="font-weight:700;color:#DCEBF9;">MIRRORFA</span> — تمامی حقوق محفوظ است.</span>',
         '<span>© <?php echo esc_html( mf_get( \'copy_year\', \'\', \'footer\' ) ); ?> <span class="en" style="font-weight:700;color:#DCEBF9;">MIRRORFA</span> — <?php echo esc_html( mf_get( \'copyright\', \'\', \'footer\' ) ); ?></span>', label="ft-copy")

modals = block(4013, 4200)
footer_php = '<?php\n/**\n * Footer: site footer + modals + toast (verbatim from the original site).\n */\n\n?>\n' + f + "\n\n" + modals + "\n\n<?php wp_footer(); ?>\n</body>\n</html>\n"
write("footer.php", footer_php)

# ───────────────────────── assets/css/site.css ─────────────────────────
css = block(13, 3068)
css = css.replace('url("/fonts/', 'url("../../fonts/').replace('url("/assets/', 'url("../')
css = css.replace('url("/fonts/', 'url("../../fonts/').replace('url("/assets/', 'url("../')
write("assets/css/site.css", css)

# ───────────────────────── assets/js/site.js ─────────────────────────
js_lines = LINES[4202:5324]  # lines 4203..5324
js = "\n".join(js_lines)
# drop the config header block: comment + LIVE_COVERS + APP_ICON_URI + DEMO_NOTIFS + SITE_CONFIG
start = js.find("/* =====================================================================")
if start < 0:
    sys.exit("JS comment start not found")
end_marker = "/* Hero Interactive Multi-User Candlestick & Equity Terminal */"
end = js.find(end_marker)
if end < 0:
    sys.exit("JS hero marker not found")
js = js[:start] + js[end:]
js = js.replace("DEMO_NOTIFS", "SITE_CONFIG.notifications")
js = js.replace("APP_ICON_URI", "SITE_CONFIG.appIcon")
js = js.replace("LIVE_COVERS", "SITE_CONFIG.liveCovers")
# any leftover absolute asset paths → window.MF_URI prefix
js = js.replace('"/assets/', '" + window.MF_URI + "/assets/')
js = js.replace("'/assets/", "' + window.MF_URI + '/assets/")
write("assets/js/site.js", js)

print("DONE")
