<?php
/**
 * Title: Cozy Hero Banner
 * Slug: cindynow-cozy/hero-banner
 * Categories: cozy-home, featured, banner
 * Description: Two-column warm storefront hero section with headline, buttons, highlights, and framed lifestyle photo.
 */

$site_name = get_bloginfo('name') ? get_bloginfo('name') : __('Cozy Home', 'cindynow-cozy');
$hero_img  = get_theme_file_uri('assets/images/hero-cozy-home.jpg');
$shop_url  = cozy_home_get_shop_url();
?>
<!-- wp:html -->
<section class="cozy-hero">
  <div class="cozy-wrap">
    <div class="cozy-hero-grid">
      <div class="cozy-hero-copy">
        <p class="cozy-eyebrow"><?php echo esc_html($site_name); ?> &middot; <?php echo esc_html__('Warm Home & Everyday Goods', 'cindynow-cozy'); ?></p>
        <h1><?php echo esc_html__('Small touches that make home feel warmer.', 'cindynow-cozy'); ?></h1>
        <p class="cozy-lede"><?php echo esc_html__('Discover curated glass photo frames, warm-toned celebration accents, hand-poured candles, and natural home organizers — thoughtfully selected for cozy everyday spaces and memorable moments.', 'cindynow-cozy'); ?></p>
        <div class="cozy-hero-actions">
          <a class="cozy-btn" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('Shop All Goods', 'cindynow-cozy'); ?></a>
          <a class="cozy-btn outline" href="#categories"><?php echo esc_html__('Explore Categories', 'cindynow-cozy'); ?></a>
        </div>
        <div class="cozy-hero-badges">
          <span><?php echo esc_html__('Free shipping $49+', 'cindynow-cozy'); ?></span>
          <span><?php echo esc_html__('Gift-ready packaging', 'cindynow-cozy'); ?></span>
          <span><?php echo esc_html__('30-day easy returns', 'cindynow-cozy'); ?></span>
        </div>
      </div>
      <div class="cozy-hero-media">
        <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr__('Warm sunlit cozy living room console styled with glass photo frame, scented candle, vase, and neutral decor', 'cindynow-cozy'); ?>" />
        <div class="cozy-hero-pill">
          <strong><?php echo esc_html__('Curated Cozy Finds', 'cindynow-cozy'); ?></strong>
          <small><?php echo esc_html__('Thoughtful pieces for every room', 'cindynow-cozy'); ?></small>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /wp:html -->
