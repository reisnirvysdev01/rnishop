<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package storefront
 */

?>

    </div><!-- .col-full -->
</div><!-- #content -->

<!-- --- CUSTOM SITE FOOTER --- -->
<footer class="reis-footer">
    <div class="footer-inner">
        <!-- Brand Column -->
        <div class="footer-col brand-col">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png" alt="Reis & Irvy's" class="footer-logo">
        </div>

        <!-- Quick Links Column -->
        <div class="footer-col">
            <h4>QUICK LINKS</h4>
            <ul>
                <li><a href="<?php echo home_url(); ?>">Home</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="<?php echo class_exists('WooCommerce') ? get_permalink(wc_get_page_id('shop')) : '#'; ?>">Shop</a></li>
                <li><a href="<?php echo class_exists('WooCommerce') ? get_permalink(wc_get_page_id('myaccount')) : '#'; ?>">My Account</a></li>
            </ul>
        </div>

        <!-- Contact Column -->
        <div class="footer-col">
            <h4>CONTACT US</h4>
            <p>info@reisandirvys.com</p>
            <p>646-879-1136</p>
        </div>

        <!-- Social Column -->
        <div class="footer-col">
            <h4>FOLLOW US</h4>
            <div class="footer-socials">
                <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/facebook_22%201.svg" alt="FB"></a>
                <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/Frame.svg" alt="X"></a>
                <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/youtube_9%201.svg" alt="YT"></a>
                <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/instagram_2%201.svg" alt="IG"></a>
                <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/linkedin_10%201.svg" alt="LI"></a>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright -->
    <div class="footer-bottom">
        <p>Copyright © 2026 Reis&Irvy's Shop</p>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
