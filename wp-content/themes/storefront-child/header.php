<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">

<?php wp_head(); ?>
<!-- CHILD_TEST -->
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<?php do_action( 'storefront_before_site' ); ?>

<div id="page" class="hfeed site">
    <?php do_action( 'storefront_before_header' ); ?>

    <header id="masthead" class="site-header" role="banner">
        
        <div class="reis-topbar">
            <div class="reis-topbar-inner">
                <div class="reis-socials">
                    <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/facebook_22%201.svg" class="social-icon" alt="Facebook"></a>
                    <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/linkedin_10%201.svg" class="social-icon" alt="LinkedIn"></a>
                    <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/youtube_9%201.svg" class="social-icon" alt="YouTube"></a>
                    <a href="#"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/instagram_2%201.svg" class="social-icon" alt="Instagram"></a>
                </div>
                <div class="reis-promo">NEW ARRIVALS! SHOP NOW AND GET 10% OFF YOUR FIRST ORDER</div>
                <div class="reis-spacer"></div>
            </div>
        </div>

        <div class="reis-main-header">
            <div class="reis-header-left"></div>
            <div class="reis-logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png" alt="Reis & Irvy's" class="site-logo">
                </a>
            </div>
            <div class="reis-actions">
                <!-- Search Toggle (Desktop Only) -->
                <a href="#" class="header-icon-link search-toggle desktop-only">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/SearchIcon%201.svg" class="header-action-icon" alt="Search">
                </a>

                <a href="<?php echo class_exists('WooCommerce') ? esc_url(wc_get_cart_url()) : '#'; ?>" class="header-icon-link reis-cart desktop-only">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/cart.svg" class="header-action-icon" alt="Cart">
                    <?php if (class_exists('WooCommerce')) : 
                        $cart_count = WC()->cart->get_cart_contents_count();
                        if ($cart_count > 0) : ?>
                        <span class="cart-count"><?php echo esc_html($cart_count); ?></span>
                    <?php endif; endif; ?>
                </a>

                <!-- Unified Hamburger Icon -->
                <button class="reis-menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span class="hamburger-bar"></span>
                    <span class="hamburger-bar"></span>
                    <span class="hamburger-bar"></span>
                </button>
            </div>
        </div>

        <div class="reis-nav-bar" id="primary-menu-wrapper">
            <nav id="site-navigation" class="main-navigation reis-primary-nav" role="navigation">
                <!-- Mobile Only Search -->
                <div class="mobile-only-header-actions">
                    <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="search" class="search-field" placeholder="Search products..." value="" name="s">
                        <button type="submit" class="search-submit"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/SearchIcon%201.svg" alt="Search"></button>
                    </form>
                </div>

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary-child',
                    'container'      => false,
                    'menu_class'     => 'nav-menu',
                    'fallback_cb'    => 'reis_default_header_menu',
                ));
                ?>
                <!-- Mobile Specific Links -->
                <div class="mobile-only-menu-items">
                    <a href="<?php echo wc_get_page_id('cart') ? get_permalink(wc_get_page_id('cart')) : '#'; ?>">Cart (<?php echo WC()->cart->get_cart_contents_count(); ?>)</a>
                    <a href="<?php echo wc_get_page_id('myaccount') ? get_permalink(wc_get_page_id('myaccount')) : '#'; ?>">My Account</a>
                </div>
            </nav>
        </div>

    </header><!-- #masthead -->

    <?php
    /**
     * Hook before the content content to displaybreadcrumbs or header widgets.
     */
    do_action( 'storefront_before_content' );
    ?>

    <div id="content" class="site-content" tabindex="-1">
        <div class="col-full">

        <?php
        do_action( 'storefront_content_top' );
