<?php
add_action('wp_enqueue_scripts', 'child_enqueue_styles', 99);
function child_enqueue_styles()
{
    $version = time(); // Use time() for development to bypass caching
    $dir = get_stylesheet_directory_uri();

    // The Storefront parent theme uses 'storefront-style' as its handle
    wp_enqueue_style('storefront-style', get_template_directory_uri() . '/style.css');

    // Enqueue the child theme stylesheet (header info)
    wp_enqueue_style('child-style', $dir . '/style.css', array('storefront-style'), $version);

    // Enqueue Modular CSS - Use higher priority to override parent
    wp_enqueue_style('reis-base', $dir . '/assets/css/base.css', array('child-style'), $version);
    wp_enqueue_style('reis-header', $dir . '/assets/css/header.css', array('reis-base'), $version);

    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if (strpos($path, 'contact') !== false || is_page('contact')) {
        wp_enqueue_style('reis-contact', $dir . '/assets/css/contact.css', array('reis-base'), $version);
    }

    if (is_front_page()) {
        wp_enqueue_style('reis-homepage', $dir . '/assets/css/homepage.css', array('reis-header'), $version);
    }

    wp_enqueue_style('reis-footer', $dir . '/assets/css/footer.css', array('reis-base'), $version);

    if (is_shop() || is_product_category() || is_product_taxonomy() || is_search()) {
        wp_enqueue_style('reis-shop', $dir . '/assets/css/shop.css', array('reis-base'), $version);
        wp_enqueue_script('reis-shop-js', $dir . '/assets/js/shop.js', array('jquery'), $version, true);
    }
}

add_action('after_setup_theme', 'child_woocommerce_support');
function child_woocommerce_support()
{
    add_theme_support('woocommerce');
    // Register custom menu location
    register_nav_menus(array(
        'primary-child' => __('Primary Child Menu', 'storefront-child'),
    ));
}

/**
 * Default fallback menu if none is assigned in Admin
 */
function reis_default_header_menu()
{
?>
<ul class="nav-menu">
    <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
    <li><a href="<?php echo home_url('/products'); ?>">Products</a></li>
    <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
</ul>
<?php
}

// -----------------------------------------
// ENQUEUE SCRIPTS & STYLES (FontAwesome)
// -----------------------------------------
add_action('wp_enqueue_scripts', 'reis_enqueue_assets');
function reis_enqueue_assets()
{
    wp_enqueue_style('google-fonts-dm-sans', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&display=swap', array(), null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
}

// -----------------------------------------
// WOOCOMMERCE AJAX CART UPDATES
// -----------------------------------------
add_filter('woocommerce_add_to_cart_fragments', 'reis_cart_count_fragments');
function reis_cart_count_fragments($fragments)
{
    ob_start();
?>
<a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="header-icon-link reis-cart">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/icons/cart.svg" class="header-action-icon"
        alt="Cart">
    <?php
    if (class_exists('WooCommerce')) {
        $cart_count = WC()->cart->get_cart_contents_count();
        if ($cart_count > 0) {
            echo '<span class="cart-count">' . esc_html($cart_count) . '</span>';
        }
    }
?>
</a>
<?php
    $fragments['a.reis-cart'] = ob_get_clean();
    return $fragments;
}

// -----------------------------------------
// CUSTOM FOOTER SETUP
// -----------------------------------------
add_action('init', 'reis_custom_footer_setup');
function reis_custom_footer_setup()
{
    // Remove all default storefront footer actions to avoid double content
    remove_all_actions('storefront_footer');

    // Specifically remove credits and widgets if they persist
    remove_action('storefront_footer', 'storefront_footer_widgets', 10);
    remove_action('storefront_footer', 'storefront_credit', 20);
}

// -----------------------------------------
// LAYOUT FIXES: Remove Sidebar & Force Full Width
// -----------------------------------------
add_action('get_header', 'reis_remove_storefront_sidebar');
function reis_remove_storefront_sidebar()
{
    // Remove the default sidebar from EVERY page for a cleaner look
    remove_action('storefront_sidebar', 'storefront_get_sidebar', 10);
}

/**
 * FORCE FULL WIDTH LAYOUT
 */
add_filter('storefront_page_full_width', '__return_true');

add_filter('body_class', 'reis_add_full_width_body_class');
function reis_add_full_width_body_class($classes)
{
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if (is_front_page() || strpos($path, 'contact') !== false || is_page('contact')) {
        $classes[] = 'storefront-full-width-content';
    }
    return $classes;
}

/**
 * REMOVE UNSTYLED STOREFRONT JUNK FROM CUSTOM PAGES
 */
add_action('wp_head', 'reis_remove_default_elements');
function reis_remove_default_elements()
{
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if (strpos($path, 'contact') !== false || is_page('contact')) {
        // Remove breadcrumbs
        remove_action('storefront_before_content', 'woocommerce_breadcrumb', 10);
        remove_action('storefront_before_content', 'storefront_header_widget_region', 10);
    }
}

/**
 * FORCE CUSTOM SHOP ARCHIVE TEMPLATE
 * This ensures our child theme's woocommerce/archive-product.php is used 
 * regardless of plugin overrides.
 */
/**
 * FORCE CUSTOM VIRTUAL PAGES
 * Ensures /contact is recognized as a valid page by WordPress
 */
add_action('template_redirect', 'reis_virtual_page_handler');
function reis_virtual_page_handler()
{
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if (strpos($path, 'contact') !== false) {
        global $wp_query;
        $wp_query->is_404 = false;
        $wp_query->is_page = true;
        status_header(200);
    }
}

add_filter('template_include', 'reis_force_shop_template', 9999);
function reis_force_shop_template($template)
{
    if (is_shop() || is_product_category() || is_product_taxonomy() || is_search()) {
        $custom_template = get_stylesheet_directory() . '/woocommerce/archive-product.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }

    // Force Contact Template for /contact or /contact-us even if page doesn't exist in DB
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if (strpos($path, 'contact') !== false || is_page('contact')) {
        $contact_template = get_stylesheet_directory() . '/page-contact.php';
        if (file_exists($contact_template)) {
            return $contact_template;
        }
    }

    return $template;
}

/**
 * MOBILE MENU JAVASCRIPT TOGGLE
 */
add_action('wp_footer', 'reis_mobile_menu_script');
function reis_mobile_menu_script()
{
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('.reis-menu-toggle');
        const menu = document.getElementById('primary-menu-wrapper');
        if (toggle && menu) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                this.classList.toggle('is-active');
                menu.classList.toggle('is-open');
                document.body.classList.toggle('menu-open');
            });
        }
    });
</script>
<style>
    body.menu-open {
        overflow: hidden;
        height: 100vh;
    }
</style>
<?php
}