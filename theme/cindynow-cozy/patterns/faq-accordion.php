<?php
/**
 * Title: Storefront FAQ Accordion
 * Slug: cindynow-cozy/faq-accordion
 * Categories: cozy-home, text
 * Description: Clean collapsible frequently asked questions list on a soft oatmeal background.
 */
?>
<!-- wp:html -->
<section class="cozy-section oat">
  <div class="cozy-wrap">
    <div class="cozy-section-head center">
      <p class="cozy-eyebrow"><?php echo esc_html__('Helpful Details', 'cindynow-cozy'); ?></p>
      <h2><?php echo esc_html__('Frequently asked questions', 'cindynow-cozy'); ?></h2>
      <p class="cozy-sub"><?php echo esc_html__('Everything customers need to know about shipping, packaging, custom orders, and returns.', 'cindynow-cozy'); ?></p>
    </div>
    <div class="cozy-faq-list">
      <details>
        <summary><?php echo esc_html__('How much is standard shipping and how long does delivery take?', 'cindynow-cozy'); ?></summary>
        <p><?php echo esc_html__('Orders are carefully packed within 2–3 business days. Qualifying orders over $49 automatically receive free standard shipping at checkout with full tracking updates.', 'cindynow-cozy'); ?></p>
      </details>
      <details>
        <summary><?php echo esc_html__('Are fragile items like glass and ceramics safely packed?', 'cindynow-cozy'); ?></summary>
        <p><?php echo esc_html__('Yes! Every fragile piece is individually cushioned inside protective packaging so it arrives intact and ready to display or gift.', 'cindynow-cozy'); ?></p>
      </details>
      <details>
        <summary><?php echo esc_html__('What is your return and replacement policy?', 'cindynow-cozy'); ?></summary>
        <p><?php echo esc_html__('Unused items in their original packaging can be returned within 30 days of delivery. If anything arrives damaged or imperfect, reach out with a quick photo and we will send a free replacement right away.', 'cindynow-cozy'); ?></p>
      </details>
      <details>
        <summary><?php echo esc_html__('How can I contact customer support?', 'cindynow-cozy'); ?></summary>
        <p><?php echo esc_html__('Simply send us a message through our Contact page with your order number and question. Our team replies to every message within 24 hours.', 'cindynow-cozy'); ?></p>
      </details>
    </div>
  </div>
</section>
<!-- /wp:html -->
