<?php
/**
 * Template part for the Homepage Popular Products section
 */
?>
<section class="reis-popular-products">
    <h2 class="section-title">Popular Products</h2>
    <p class="section-subtitle">Our all-time best sellers, chosen by you.</p>
    <div class="popular-products-grid">
        <?php if (class_exists('WooCommerce'))
            echo do_shortcode('[products limit="4" columns="4" orderby="popularity"]'); ?>
    </div>
</section>
