<?php
/**
 * Section: Tutorials rail (verbatim structure).
 */

?>
<!-- ===========================
     SECTION 3: 4 TUTORIAL VIDEOS
=========================== -->
<section class="section section-ice" id="tutorials">
  <div class="container">
    <div class="sec-head center reveal">
      <div class="eyebrow"><span class="diamond"></span> <?php echo esc_html( mf_get( 'eyebrow', '', 'tutorials' ) ); ?></div>
      <h2 class="sec-title"><?php echo esc_html( mf_get( 'title', '', 'tutorials' ) ); ?></h2>
      <p class="sec-sub">
        <?php echo esc_html( mf_get( 'sub', '', 'tutorials' ) ); ?>
      </p>
    </div>

    <div class="videos-grid reveal">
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
    </div>
  </div>
</section>

