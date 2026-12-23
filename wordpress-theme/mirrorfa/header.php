<?php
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

<!-- ===========================
     HEADER / NAVIGATION
=========================== -->
<header class="navbar" id="navbar">
  <div class="container nav-inner">
    <a href="#hero" class="brand" aria-label="MIRRORFA صفحه اصلی">
      <img src="<?php echo esc_url( mf_get( 'logo', '', 'general' ) ); ?>" alt="نماد MIRRORFA">
      <span class="brand-stack">
        <span class="wm">MIRROR<span class="fa-accent">FA</span></span>
        <?php echo esc_html( mf_get( 'brand_tagline', '', 'footer' ) ); ?>
      </span>
    </a>

    <ul class="nav-links" id="nav-links">
      <?php foreach ( mf_list( 'nav_links', 'nav' ) as $mlink ) : ?>
        <li><a href="<?php echo esc_url( $mlink['url'] ); ?>"><?php echo esc_html( $mlink['label'] ); ?></a></li>
      <?php endforeach; ?>
    </ul>

    <div class="nav-actions">
      <button type="button" class="btn btn-ghost-dark btn-sm nav-prereg-btn" data-open-prereg><?php echo esc_html( mf_get( 'nav_prereg', '', 'nav' ) ); ?></button>
      <a href="#copy" class="btn btn-primary btn-sm" data-cfg-link="copyTradeUrl"><?php echo esc_html( mf_get( 'nav_cta', '', 'nav' ) ); ?></a>
      <button class="menu-btn" id="menu-btn" aria-label="باز کردن منو" aria-expanded="false">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
    </div>
  </div>
  <div class="mobile-drawer" id="mobile-drawer">
    <?php foreach ( mf_list( 'drawer_links', 'nav' ) as $dlink ) : ?>
      <a href="<?php echo esc_url( $dlink['url'] ); ?>"><?php echo esc_html( $dlink['label'] ); ?></a>
    <?php endforeach; ?>
    <div style="margin-top:14px;display:grid;gap:9px;">
      <a href="#copy" class="btn btn-primary" style="width:100%;" data-cfg-link="copyTradeUrl"><?php echo esc_html( mf_get( 'nav_cta_drawer', '', 'nav' ) ); ?></a>
      <button type="button" class="btn btn-ghost-dark" style="width:100%;font-weight:400;" data-open-prereg><?php echo esc_html( mf_get( 'nav_prereg_drawer', '', 'nav' ) ); ?></button>
    </div>
  </div>
</header>

