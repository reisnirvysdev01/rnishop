<?php
/**
 * Template part for the Homepage Split Promo section
 */
?>
<section class="reis-split-promo">
    <div class="split-left">
        <h4 class="promo-subtitle">KEEP THE TREATS FLOWING</h4>
        <h2 class="promo-title">Everything You Need for the Perfect Swirl — Right at Your Fingertips!</h2>

        <div class="promo-stats">
            <div class="stat-item">
                <div class="stat-icon heart-icon">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/heart.svg" alt="Heart Icon">
                </div>
                <div class="stat-text">
                    <strong>98%</strong>
                    <span>Customer Satisfaction</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon gear-icon">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/gear.svg" alt="Gear Icon">
                </div>
                <div class="stat-text">
                    <strong>2k+</strong>
                    <span>Parts and Components Sold</span>
                </div>
            </div>
        </div>

        <div>
            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="hero-btn">View Catalog</a>
        </div>
    </div>
    <div class="split-right">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/machines.png" alt="Reis & Irvy's Soft Serve Machines" class="promo-machines-img">
    </div>
</section>
