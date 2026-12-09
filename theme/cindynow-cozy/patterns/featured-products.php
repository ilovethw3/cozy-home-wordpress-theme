<?php
/**
 * Title: Featured Products Grid
 * Slug: cindynow-cozy/featured-products
 * Categories: cozy-home, featured
 * Description: Soft oatmeal band displaying your latest WooCommerce products in a 3-column cozy grid.
 */
?>
<!-- wp:html -->
<section class="cozy-section oat" id="featured-goods">
  <div class="cozy-wrap">
    <div class="cozy-section-head center">
      <p class="cozy-eyebrow"><?php echo esc_html__('Customer Favorites', 'cindynow-cozy'); ?></p>
      <h2><?php echo esc_html__('Everyday cozy bestsellers', 'cindynow-cozy'); ?></h2>
      <p class="cozy-sub"><?php echo esc_html__('Add your favorites right to your cart — simple checkout, transparent pricing, and tracked shipping.', 'cindynow-cozy'); ?></p>
    </div>
  </div>
  <div class="cozy-home-products">
<!-- /wp:html -->

<!-- wp:shortcode -->
[cozy_featured_products limit="6" columns="3"]
<!-- /wp:shortcode -->

<!-- wp:html -->
  </div>
</section>
<!-- /wp:html -->
