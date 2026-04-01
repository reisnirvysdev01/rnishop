<?php
/**
 * The front page template file
 */

get_header(); ?>

</div><!-- /col-full -->
</div><!-- /site-content -->

<div id="primary" class="content-area">
    <main id="main" class="site-main front-page-main" role="main">

        <!-- Floating Pill -->
        <a href="#latest-products" class="floating-pill">
            LATEST PRODUCTS
        </a>

        <?php
get_template_part('template-parts/homepage/hero');
get_template_part('template-parts/homepage/features');
get_template_part('template-parts/homepage/trending-products');
get_template_part('template-parts/homepage/split-promo');
get_template_part('template-parts/homepage/popular-products');
// get_template_part('template-parts/homepage/testimonials');
get_template_part('template-parts/homepage/cta-banner');
?>

    </main>
</div>

<?php get_footer(); ?>