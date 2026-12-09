<?php
/**
 * Title: Brand Story & Highlights
 * Slug: cindynow-cozy/brand-story
 * Categories: cozy-home, text, about
 * Description: Two-column brand philosophy paired with a 4-point highlight card.
 */

$site_name = get_bloginfo('name') ? get_bloginfo('name') : __('Our Shop', 'cindynow-cozy');
?>
<!-- wp:html -->
<section class="cozy-section">
  <div class="cozy-wrap">
    <div class="cozy-story-grid">
      <div>
        <p class="cozy-eyebrow"><?php echo esc_html__('Our Philosophy', 'cindynow-cozy'); ?></p>
        <h2><?php echo esc_html__('Thoughtful little goods, never cluttered.', 'cindynow-cozy'); ?></h2>
        <p class="cozy-lede" style="margin-bottom:20px;"><?php echo esc_html__('We believe you do not need a major renovation to love coming home. A warm scent on the coffee table, a favorite photo framed in glass, or soft neutral accents for a gathering can instantly brighten the room.', 'cindynow-cozy'); ?></p>
        <a class="cozy-btn outline" href="<?php echo esc_url(home_url('/about/')); ?>"><?php echo esc_html__('Read Our Story', 'cindynow-cozy'); ?></a>
      </div>
      <div class="cozy-story-card">
        <p class="cozy-eyebrow" style="margin-bottom:8px;">
          <?php
          /* translators: %s: site name */
          echo esc_html(sprintf(__('Why Shop With %s', 'cindynow-cozy'), $site_name));
          ?>
        </p>
        <h3 style="margin:0 0 8px;font-size:24px;"><?php echo esc_html__('Designed for effortless gifting & cozy living', 'cindynow-cozy'); ?></h3>
        <p style="margin:0;color:var(--cozy-taupe);font-size:15px;"><?php echo esc_html__('Every piece is carefully checked before shipping so it arrives looking just as warm in person as it does in the morning light.', 'cindynow-cozy'); ?></p>
        <div class="cozy-story-points">
          <div class="cozy-story-point">
            <strong><?php echo esc_html__('Honest Pricing', 'cindynow-cozy'); ?></strong>
            <p><?php echo esc_html__('Boutique look and tactile materials crafted for everyday budgets.', 'cindynow-cozy'); ?></p>
          </div>
          <div class="cozy-story-point">
            <strong><?php echo esc_html__('Safe Delivery', 'cindynow-cozy'); ?></strong>
            <p><?php echo esc_html__('Extra protective wrapping for glass frames, vases, and ceramic jars.', 'cindynow-cozy'); ?></p>
          </div>
          <div class="cozy-story-point">
            <strong><?php echo esc_html__('Gift Ready', 'cindynow-cozy'); ?></strong>
            <p><?php echo esc_html__('Timeless neutral palettes that make housewarming and birthday gifting easy.', 'cindynow-cozy'); ?></p>
          </div>
          <div class="cozy-story-point">
            <strong><?php echo esc_html__('Real Human Help', 'cindynow-cozy'); ?></strong>
            <p><?php echo esc_html__('Have a question about an order? We reply to every message within 24 hours.', 'cindynow-cozy'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /wp:html -->
