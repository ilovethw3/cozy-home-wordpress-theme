<?php
/**
 * Title: Curated Product Showcase (Demo)
 * Slug: cindynow-cozy/demo-products
 * Categories: cozy-home, featured
 * Description: Ready-to-preview 3-column cozy product cards featuring the Quilted Insulated Wide-Neck Baby Bottle Sleeve, Ceramic Candle, and Cotton Rope Basket.
 */

$shop_url   = cozy_home_get_shop_url();
$bottle_img = get_theme_file_uri('assets/images/product-bottle-sleeve.jpg');
$candle_img = get_theme_file_uri('assets/images/product-scented-candle.jpg');
$basket_img = get_theme_file_uri('assets/images/product-cotton-basket.jpg');
?>
<!-- wp:html -->
<section class="cozy-section oat" id="demo-products">
  <div class="cozy-wrap">
    <div class="cozy-section-head center">
      <p class="cozy-eyebrow"><?php echo esc_html__('Featured Showcase', 'cindynow-cozy'); ?></p>
      <h2><?php echo esc_html__('Warm essentials for home & nursery', 'cindynow-cozy'); ?></h2>
      <p class="cozy-sub"><?php echo esc_html__('Preview our curated demo pieces — replace photos, prices, and links anytime in the visual editor.', 'cindynow-cozy'); ?></p>
    </div>

    <div class="cozy-demo-grid">
      <article class="cozy-demo-card">
        <div class="cozy-demo-media">
          <span class="cozy-demo-badge"><?php echo esc_html__('New Arrival', 'cindynow-cozy'); ?></span>
          <img src="<?php echo esc_url($bottle_img); ?>" alt="<?php echo esc_attr__('Quilted Insulated Wide-Neck Baby Bottle Sleeve with measurement window', 'cindynow-cozy'); ?>" />
        </div>
        <div class="cozy-demo-body">
          <span class="cozy-demo-cat"><?php echo esc_html__('Baby & Nursery', 'cindynow-cozy'); ?></span>
          <h3><?php echo esc_html__('Quilted Insulated Wide-Neck Baby Bottle Sleeve', 'cindynow-cozy'); ?></h3>
          <p class="cozy-demo-desc"><?php echo esc_html__('Thermal foil-lined cotton quilted bottle cover with a clear side scale window, drawstring top, and cushioned anti-drop protection for wide-neck glass bottles.', 'cindynow-cozy'); ?></p>
          <div class="cozy-demo-tags">
            <span><?php echo esc_html__('Scale Window', 'cindynow-cozy'); ?></span>
            <span><?php echo esc_html__('Thermal Foil', 'cindynow-cozy'); ?></span>
            <span><?php echo esc_html__('Anti-Drop', 'cindynow-cozy'); ?></span>
          </div>
          <div class="cozy-demo-foot">
            <span class="cozy-demo-price">$14.90</span>
            <a class="cozy-btn" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('View Product', 'cindynow-cozy'); ?></a>
          </div>
        </div>
      </article>

      <article class="cozy-demo-card">
        <div class="cozy-demo-media">
          <img src="<?php echo esc_url($candle_img); ?>" alt="<?php echo esc_attr__('Hand-Poured Ceramic Scented Candle', 'cindynow-cozy'); ?>" />
        </div>
        <div class="cozy-demo-body">
          <span class="cozy-demo-cat"><?php echo esc_html__('Home Decor', 'cindynow-cozy'); ?></span>
          <h3><?php echo esc_html__('Hand-Poured Ceramic Scented Candle', 'cindynow-cozy'); ?></h3>
          <p class="cozy-demo-desc"><?php echo esc_html__('Clean-burning natural soy wax candle in a speckled matte cream ceramic jar with notes of warm vanilla, white cedar, and sunlit linen.', 'cindynow-cozy'); ?></p>
          <div class="cozy-demo-tags">
            <span><?php echo esc_html__('100% Soy Wax', 'cindynow-cozy'); ?></span>
            <span><?php echo esc_html__('40h Burn', 'cindynow-cozy'); ?></span>
          </div>
          <div class="cozy-demo-foot">
            <span class="cozy-demo-price">$18.50</span>
            <a class="cozy-btn" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('View Product', 'cindynow-cozy'); ?></a>
          </div>
        </div>
      </article>

      <article class="cozy-demo-card">
        <div class="cozy-demo-media">
          <img src="<?php echo esc_url($basket_img); ?>" alt="<?php echo esc_attr__('Woven Cotton Rope Storage Basket', 'cindynow-cozy'); ?>" />
        </div>
        <div class="cozy-demo-body">
          <span class="cozy-demo-cat"><?php echo esc_html__('Cozy Storage', 'cindynow-cozy'); ?></span>
          <h3><?php echo esc_html__('Woven Cotton Rope Storage Basket', 'cindynow-cozy'); ?></h3>
          <p class="cozy-demo-desc"><?php echo esc_html__('Soft two-tone cream and oatmeal cotton rope organizer ideal for nursery tables, rolled towels, bottles, and everyday bedside essentials.', 'cindynow-cozy'); ?></p>
          <div class="cozy-demo-tags">
            <span><?php echo esc_html__('Soft Cotton', 'cindynow-cozy'); ?></span>
            <span><?php echo esc_html__('Nursery Friendly', 'cindynow-cozy'); ?></span>
          </div>
          <div class="cozy-demo-foot">
            <span class="cozy-demo-price">$15.50</span>
            <a class="cozy-btn" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('View Product', 'cindynow-cozy'); ?></a>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>
<!-- /wp:html -->
