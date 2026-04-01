<?php
/**
 * Template part for the Homepage Trending Products section
 */
?>
<section class="reis-trending-products">
    <h2 class="section-title">Trending Products</h2>
    <p class="section-subtitle">Discover what everyone's buying right now.</p>
    <div class="trending-products-grid">
        <?php
        if (class_exists('WooCommerce')) {
            echo do_shortcode('[products limit="4" columns="4" best_selling="true"]');
        }
        ?>
    </div>
</section>
