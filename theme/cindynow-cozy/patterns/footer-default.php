<?php
/**
 * Title: Cozy Four-Column Footer
 * Slug: cindynow-cozy/footer-default
 * Categories: footer, cozy-home
 * Block Types: core/template-part/footer
 * Inserter: false
 */

$site_name   = get_bloginfo('name') ? get_bloginfo('name') : __('Cozy Home', 'cindynow-cozy');
$shop_url    = cozy_home_get_shop_url();
$year        = date_i18n('Y');
?>
<!-- wp:group {"className":"cozy-footer-wrap","layout":{"type":"constrained"}} -->
<div class="wp-block-group cozy-footer-wrap">
	<!-- wp:columns {"align":"wide","className":"cozy-footer-grid"} -->
	<div class="wp-block-columns alignwide cozy-footer-grid">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:site-title {"level":3,"isLink":false,"className":"cozy-footer-brand"} /-->
			<!-- wp:paragraph {"className":"cozy-footer-desc"} -->
			<p class="cozy-footer-desc"><?php echo esc_html__('Small touches that make home feel warmer. Thoughtfully curated home decor, gifts, and everyday essentials designed to bring calm and joy into your space.', 'cindynow-cozy'); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"20%"} -->
		<div class="wp-block-column" style="flex-basis:20%">
			<!-- wp:heading {"level":4,"className":"cozy-footer-heading"} -->
			<h4 class="wp-block-heading cozy-footer-heading"><?php echo esc_html__('Shop', 'cindynow-cozy'); ?></h4>
			<!-- /wp:heading -->
			<!-- wp:list {"className":"cozy-footer-links"} -->
			<ul class="wp-block-list cozy-footer-links">
				<li><a href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('All Products', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/product-category/photo-frames/')); ?>"><?php echo esc_html__('Photo Frames', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/product-category/party-balloons/')); ?>"><?php echo esc_html__('Party & Balloons', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/product-category/home-decor/')); ?>"><?php echo esc_html__('Home Decor', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/product-category/cozy-storage/')); ?>"><?php echo esc_html__('Cozy Storage', 'cindynow-cozy'); ?></a></li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"22%"} -->
		<div class="wp-block-column" style="flex-basis:22%">
			<!-- wp:heading {"level":4,"className":"cozy-footer-heading"} -->
			<h4 class="wp-block-heading cozy-footer-heading"><?php echo esc_html__('Customer Care', 'cindynow-cozy'); ?></h4>
			<!-- /wp:heading -->
			<!-- wp:list {"className":"cozy-footer-links"} -->
			<ul class="wp-block-list cozy-footer-links">
				<li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php echo esc_html__('About Us', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo esc_html__('Contact Us', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/refund_returns/')); ?>"><?php echo esc_html__('Shipping & Returns', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php echo esc_html__('Privacy Policy', 'cindynow-cozy'); ?></a></li>
				<li><a href="<?php echo esc_url(home_url('/cart/')); ?>"><?php echo esc_html__('View Cart', 'cindynow-cozy'); ?></a></li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"24%"} -->
		<div class="wp-block-column" style="flex-basis:24%">
			<!-- wp:heading {"level":4,"className":"cozy-footer-heading"} -->
			<h4 class="wp-block-heading cozy-footer-heading"><?php echo esc_html__('Shipping & Support', 'cindynow-cozy'); ?></h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"cozy-footer-note"} -->
			<p class="cozy-footer-note"><?php echo esc_html__('Tracked standard shipping with complimentary delivery on qualifying orders over $49.', 'cindynow-cozy'); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"cozy-footer-note"} -->
			<p class="cozy-footer-note"><?php echo esc_html__('Questions about an order? Reach out anytime through our Contact page — we reply within 24 hours.', 'cindynow-cozy'); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"cozy-footer-bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide cozy-footer-bottom">
		<!-- wp:paragraph {"className":"cozy-copyright"} -->
		<p class="cozy-copyright">&copy; <?php echo esc_html($year . ' ' . $site_name); ?>. <?php echo esc_html__('Warm little finds for everyday living.', 'cindynow-cozy'); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"cozy-copyright"} -->
		<p class="cozy-copyright"><?php echo esc_html__('Thoughtfully curated · Packed with care', 'cindynow-cozy'); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
