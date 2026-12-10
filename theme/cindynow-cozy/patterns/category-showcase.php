<?php
/**
 * Title: Four-Column Category Showcase
 * Slug: cindynow-cozy/category-showcase
 * Categories: cozy-home, featured, gallery
 * Description: Curated 4-card collection showcase with warm framed photography including Baby & Nursery essentials.
 */

$shop_url   = cozy_home_get_shop_url();
$frame_img  = get_theme_file_uri('assets/images/product-glass-frame.jpg');
$bottle_img = get_theme_file_uri('assets/images/product-bottle-sleeve.jpg');
$candle_img = get_theme_file_uri('assets/images/product-scented-candle.jpg');
$basket_img = get_theme_file_uri('assets/images/product-cotton-basket.jpg');
?>
<!-- wp:html -->
<section class="cozy-section" id="categories">
  <div class="cozy-wrap">
    <div class="cozy-section-head">
      <div>
        <p class="cozy-eyebrow"><?php echo esc_html__('Shop by Collection', 'cindynow-cozy'); ?></p>
        <h2><?php echo esc_html__('Curated for every corner', 'cindynow-cozy'); ?></h2>
        <p class="cozy-sub"><?php echo esc_html__('From daily desk calm to gentle nursery essentials, explore our four signature collections.', 'cindynow-cozy'); ?></p>
      </div>
      <a class="cozy-btn outline" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('View Full Catalog', 'cindynow-cozy'); ?></a>
    </div>
    <div class="cozy-cat-grid">
      <a class="cozy-cat-card" href="<?php echo esc_url($shop_url); ?>">
        <div class="cozy-cat-img-wrap"><img src="<?php echo esc_url($frame_img); ?>" alt="<?php echo esc_attr__('Photo Frames', 'cindynow-cozy'); ?>" /></div>
        <div class="cozy-cat-body">
          <h3><?php echo esc_html__('Photo Frames', 'cindynow-cozy'); ?></h3>
          <p><?php echo esc_html__('Crystal-clear glass frames made for desks, shelves & thoughtful gifts.', 'cindynow-cozy'); ?></p>
        </div>
      </a>
      <a class="cozy-cat-card" href="<?php echo esc_url($shop_url); ?>">
        <div class="cozy-cat-img-wrap"><img src="<?php echo esc_url($bottle_img); ?>" alt="<?php echo esc_attr__('Baby & Nursery', 'cindynow-cozy'); ?>" /></div>
        <div class="cozy-cat-body">
          <h3><?php echo esc_html__('Baby & Nursery', 'cindynow-cozy'); ?></h3>
          <p><?php echo esc_html__('Quilted insulated wide-neck baby bottle sleeves with peek-a-boo scale windows.', 'cindynow-cozy'); ?></p>
        </div>
      </a>
      <a class="cozy-cat-card" href="<?php echo esc_url($shop_url); ?>">
        <div class="cozy-cat-img-wrap"><img src="<?php echo esc_url($candle_img); ?>" alt="<?php echo esc_attr__('Home Decor', 'cindynow-cozy'); ?>" /></div>
        <div class="cozy-cat-body">
          <h3><?php echo esc_html__('Home Decor', 'cindynow-cozy'); ?></h3>
          <p><?php echo esc_html__('Hand-poured ceramic candles and ribbed glass vases for cozy spaces.', 'cindynow-cozy'); ?></p>
        </div>
      </a>
      <a class="cozy-cat-card" href="<?php echo esc_url($shop_url); ?>">
        <div class="cozy-cat-img-wrap"><img src="<?php echo esc_url($basket_img); ?>" alt="<?php echo esc_attr__('Cozy Storage', 'cindynow-cozy'); ?>" /></div>
        <div class="cozy-cat-body">
          <h3><?php echo esc_html__('Cozy Storage', 'cindynow-cozy'); ?></h3>
          <p><?php echo esc_html__('Natural wood trays and woven cotton rope baskets for calm organization.', 'cindynow-cozy'); ?></p>
        </div>
      </a>
    </div>
  </div>
</section>
<!-- /wp:html -->
