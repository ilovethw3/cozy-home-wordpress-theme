<?php
/**
 * Cozy Home Storefront — Standalone WordPress Block Theme Functions
 *
 * Independent WooCommerce-ready warm home & lifestyle storefront theme.
 * Requires no parent theme and supports full translation & block patterns.
 *
 * @package CozyHomeStorefront
 */

if (!defined('ABSPATH')) {
    exit;
}

define('COZY_HOME_VERSION', '2.1.0');

/**
 * Core theme setup: translation support, block styles, editor styling, and WooCommerce features.
 */
add_action('after_setup_theme', function () {
    load_theme_textdomain('cindynow-cozy', get_template_directory() . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('style.css');

    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 2,
            'max_columns'     => 4,
        ),
    ));
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
});

/**
 * Enqueue Google Fonts and standalone theme stylesheet.
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'cozy-home-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'cozy-home-style',
        get_stylesheet_uri(),
        array('cozy-home-fonts'),
        COZY_HOME_VERSION
    );
}, 20);

/**
 * Load cozy typography inside the block editor so editing matches the live storefront.
 */
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_style(
        'cozy-home-editor-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );
});

/**
 * Register custom block pattern category for one-click storefront building.
 */
add_action('init', function () {
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category(
            'cozy-home',
            array(
                'label'       => __('Cozy Home Storefront', 'cindynow-cozy'),
                'description' => __('Warm home goods & lifestyle storefront sections and full page layouts.', 'cindynow-cozy'),
            )
        );
    }
});

/**
 * Customizer settings for product page buyer perks (no hardcoded brand copy).
 */
add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('cozy_home_perks', array(
        'title'       => __('Storefront Product Perks', 'cindynow-cozy'),
        'description' => __('Customize the reassurance strip displayed below the Add to Cart button on WooCommerce product pages.', 'cindynow-cozy'),
        'priority'    => 130,
    ));

    $wp_customize->add_setting('cozy_perks_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('cozy_perks_enabled', array(
        'type'    => 'checkbox',
        'section' => 'cozy_home_perks',
        'label'   => __('Show reassurance perks strip on product pages', 'cindynow-cozy'),
    ));

    $defaults = array(
        1 => array(
            'title' => __('Free Shipping', 'cindynow-cozy'),
            'text'  => __('on qualifying orders over $49', 'cindynow-cozy'),
        ),
        2 => array(
            'title' => __('Thoughtful Packaging', 'cindynow-cozy'),
            'text'  => __('— gift-ready & safely cushioned', 'cindynow-cozy'),
        ),
        3 => array(
            'title' => __('30-Day Easy Returns', 'cindynow-cozy'),
            'text'  => __('with friendly customer support', 'cindynow-cozy'),
        ),
    );

    foreach ($defaults as $index => $item) {
        $wp_customize->add_setting("cozy_perk_{$index}_title", array(
            'default'           => $item['title'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("cozy_perk_{$index}_title", array(
            'type'    => 'text',
            'section' => 'cozy_home_perks',
            /* translators: %d: perk number */
            'label'   => sprintf(__('Perk %d Highlight', 'cindynow-cozy'), $index),
        ));

        $wp_customize->add_setting("cozy_perk_{$index}_text", array(
            'default'           => $item['text'],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("cozy_perk_{$index}_text", array(
            'type'    => 'text',
            'section' => 'cozy_home_perks',
            /* translators: %d: perk number */
            'label'   => sprintf(__('Perk %d Description', 'cindynow-cozy'), $index),
        ));
    }
});

/**
 * WooCommerce storefront enhancements (loaded only when WooCommerce is active).
 */
if (class_exists('WooCommerce')) {
    add_filter('loop_shop_columns', function () {
        return 3;
    }, 99);

    add_filter('loop_shop_per_page', function () {
        return 12;
    }, 20);

    add_action('woocommerce_after_add_to_cart_form', function () {
        if (!get_theme_mod('cozy_perks_enabled', true)) {
            return;
        }

        $perks = array(
            array(
                'title' => get_theme_mod('cozy_perk_1_title', __('Free Shipping', 'cindynow-cozy')),
                'text'  => get_theme_mod('cozy_perk_1_text', __('on qualifying orders over $49', 'cindynow-cozy')),
            ),
            array(
                'title' => get_theme_mod('cozy_perk_2_title', __('Thoughtful Packaging', 'cindynow-cozy')),
                'text'  => get_theme_mod('cozy_perk_2_text', __('— gift-ready & safely cushioned', 'cindynow-cozy')),
            ),
            array(
                'title' => get_theme_mod('cozy_perk_3_title', __('30-Day Easy Returns', 'cindynow-cozy')),
                'text'  => get_theme_mod('cozy_perk_3_text', __('with friendly customer support', 'cindynow-cozy')),
            ),
        );
        ?>
        <div class="cozy-product-perks" aria-label="<?php echo esc_attr__('Store assurances', 'cindynow-cozy'); ?>">
            <?php foreach ($perks as $perk) :
                if (trim($perk['title']) === '' && trim($perk['text']) === '') {
                    continue;
                }
                ?>
                <div class="cozy-perk-item">
                    <span class="cozy-perk-dot" aria-hidden="true"></span>
                    <span>
                        <?php if (trim($perk['title']) !== '') : ?>
                            <strong><?php echo esc_html($perk['title']); ?></strong>
                        <?php endif; ?>
                        <?php if (trim($perk['text']) !== '') : ?>
                            <?php echo ' ' . esc_html($perk['text']); ?>
                        <?php endif; ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
    }, 25);

    add_filter('woocommerce_product_single_add_to_cart_text', function () {
        return esc_html__('Add to Cart', 'cindynow-cozy');
    });
}

/**
 * Helper: get shop URL safely whether WooCommerce is installed or not.
 */
function cozy_home_get_shop_url() {
    if (function_exists('wc_get_page_permalink')) {
        $url = wc_get_page_permalink('shop');
        if ($url) {
            return $url;
        }
    }
    return home_url('/shop/');
}

/**
 * Helper: render curated 3-column demo product showcase cards (shown when no WooCommerce
 * products are published yet so fresh installs immediately look complete).
 */
function cozy_home_render_demo_products_grid($admin_notice_url = '', $admin_notice_cta = '') {
    $shop_url   = cozy_home_get_shop_url();
    $bottle_img = get_theme_file_uri('assets/images/product-bottle-sleeve.jpg');
    $candle_img = get_theme_file_uri('assets/images/product-scented-candle.jpg');
    $basket_img = get_theme_file_uri('assets/images/product-cotton-basket.jpg');

    $items = array(
        array(
            'badge' => __('New Arrival', 'cindynow-cozy'),
            'cat'   => __('Baby & Nursery', 'cindynow-cozy'),
            'title' => __('Quilted Insulated Wide-Neck Baby Bottle Sleeve', 'cindynow-cozy'),
            'desc'  => __('Thermal foil-lined cotton quilted bottle cover with a clear side scale window, drawstring top, and cushioned anti-drop protection for wide-neck glass bottles.', 'cindynow-cozy'),
            'tags'  => array(__('Scale Window', 'cindynow-cozy'), __('Thermal Foil', 'cindynow-cozy'), __('Anti-Drop', 'cindynow-cozy')),
            'price' => '$14.90',
            'image' => $bottle_img,
        ),
        array(
            'badge' => '',
            'cat'   => __('Home Decor', 'cindynow-cozy'),
            'title' => __('Hand-Poured Ceramic Scented Candle', 'cindynow-cozy'),
            'desc'  => __('Clean-burning natural soy wax candle in a speckled matte cream ceramic jar with notes of warm vanilla, white cedar, and sunlit linen.', 'cindynow-cozy'),
            'tags'  => array(__('100% Soy Wax', 'cindynow-cozy'), __('40h Burn', 'cindynow-cozy')),
            'price' => '$18.50',
            'image' => $candle_img,
        ),
        array(
            'badge' => '',
            'cat'   => __('Cozy Storage', 'cindynow-cozy'),
            'title' => __('Woven Cotton Rope Storage Basket', 'cindynow-cozy'),
            'desc'  => __('Soft two-tone cream and oatmeal cotton rope organizer ideal for nursery tables, rolled towels, bottles, and everyday bedside essentials.', 'cindynow-cozy'),
            'tags'  => array(__('Soft Cotton', 'cindynow-cozy'), __('Nursery Friendly', 'cindynow-cozy')),
            'price' => '$15.50',
            'image' => $basket_img,
        ),
    );

    ob_start();
    ?>
    <div class="cozy-wrap">
        <div class="cozy-demo-grid">
            <?php foreach ($items as $item) : ?>
                <article class="cozy-demo-card">
                    <div class="cozy-demo-media">
                        <?php if ($item['badge'] !== '') : ?>
                            <span class="cozy-demo-badge"><?php echo esc_html($item['badge']); ?></span>
                        <?php endif; ?>
                        <img src="<?php echo esc_url($item['image']); ?>" alt="<?php echo esc_attr($item['title']); ?>" />
                    </div>
                    <div class="cozy-demo-body">
                        <span class="cozy-demo-cat"><?php echo esc_html($item['cat']); ?></span>
                        <h3><?php echo esc_html($item['title']); ?></h3>
                        <p class="cozy-demo-desc"><?php echo esc_html($item['desc']); ?></p>
                        <div class="cozy-demo-tags">
                            <?php foreach ($item['tags'] as $tag) : ?>
                                <span><?php echo esc_html($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="cozy-demo-foot">
                            <span class="cozy-demo-price"><?php echo esc_html($item['price']); ?></span>
                            <a class="cozy-btn" href="<?php echo esc_url($shop_url); ?>"><?php echo esc_html__('View Product', 'cindynow-cozy'); ?></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if ($admin_notice_url !== '' && $admin_notice_cta !== '') : ?>
            <div class="cozy-demo-admin-hint">
                <span><?php echo esc_html__('Demo preview shown above — once you publish WooCommerce products, they will replace these sample cards automatically.', 'cindynow-cozy'); ?></span>
                <a href="<?php echo esc_url($admin_notice_url); ?>"><?php echo esc_html($admin_notice_cta); ?> &rarr;</a>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Shortcode [cozy_featured_products]: renders live WooCommerce products when published,
 * or falls back to curated cozy demo product cards on fresh installs.
 */
add_shortcode('cozy_featured_products', function ($atts) {
    $atts = shortcode_atts(array(
        'limit'   => '6',
        'columns' => '3',
    ), $atts, 'cozy_featured_products');

    if (class_exists('WooCommerce')) {
        $existing = get_posts(array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ));

        if (!empty($existing)) {
            return do_shortcode(sprintf(
                '[products limit="%d" columns="%d" orderby="date" order="DESC"]',
                absint($atts['limit']),
                absint($atts['columns'])
            ));
        }

        $url = current_user_can('edit_products') ? admin_url('post-new.php?post_type=product') : '';
        return cozy_home_render_demo_products_grid($url, __('Add Your First Product', 'cindynow-cozy'));
    }

    $url = current_user_can('install_plugins') ? admin_url('plugin-install.php?s=woocommerce&tab=search&type=term') : '';
    return cozy_home_render_demo_products_grid($url, __('Install WooCommerce', 'cindynow-cozy'));
});

/**
 * Add subtle body class on front page for full-bleed cozy hero styling.
 */
add_filter('body_class', function ($classes) {
    if (is_front_page() || is_home()) {
        $classes[] = 'cindynow-cozy-home';
    }
    return $classes;
});
