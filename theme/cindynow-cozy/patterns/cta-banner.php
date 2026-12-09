<?php
/**
 * Title: Warm Storefront CTA Banner
 * Slug: cindynow-cozy/cta-banner
 * Categories: cozy-home, call-to-action, banner
 * Description: Deep walnut call-to-action band encouraging visitors to browse the full catalog.
 */

$shop_url = cozy_home_get_shop_url();
?>
<!-- wp:html -->
<section class="cozy-cta-band">
  <div class="cozy-wrap">
    <div class="cozy-cta-box">
      <h2><?php echo esc_html__('Ready to brighten your space?', 'cindynow-cozy'); ?></h2>
      <p><?php echo esc_html__('Explore our curated home decor, personalized gifts, and warm everyday essentials — free shipping on qualifying orders over $49.', 'cindynow-cozy'); ?></p>
      <a class="cozy-btn ivory" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('Browse the Shop', 'cindynow-cozy'); ?></a>
    </div>
  </div>
</section>
<!-- /wp:html -->
