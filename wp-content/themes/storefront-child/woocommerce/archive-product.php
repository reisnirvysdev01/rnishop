<?php
/**
 * The Template for displaying product archives, including the main shop page.
 * Custom premium shop page for Reis & Irvy's.
 *
 * @package storefront-child
 * @version 8.6.0
 */

defined('ABSPATH') || exit;

get_header('shop');
?>



<!-- ===== SHOP HERO BANNER ===== -->
<section class="shop-hero">
    <div class="shop-hero-overlay"></div>
    <div class="shop-hero-content">
        <span class="shop-hero-label">OUR COLLECTION</span>
        <h1 class="shop-hero-title">
            <?php if (is_product_category()) {
    single_cat_title();
}
elseif (is_search()) {
    echo 'Search Results for "' . esc_html(get_search_query()) . '"';
}
else {
    echo 'Shop All Products';
}?>
        </h1>
        <p class="shop-hero-subtitle">
            <?php if (is_product_category()) {
    echo category_description();
}
else {
    echo 'Discover our full range of premium frozen treats and machines.';
}?>
        </p>
        <!-- Breadcrumb -->
        <nav class="shop-breadcrumb">
            <a href="<?php echo home_url(); ?>">Home</a>
            <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
            <?php if (is_product_category()): ?>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">Shop</a>
            <span class="breadcrumb-sep"><i class="fas fa-chevron-right"></i></span>
            <span class="breadcrumb-current">
                <?php single_cat_title(); ?>
            </span>
            <?php
else: ?>
            <span class="breadcrumb-current">Shop</span>
            <?php
endif; ?>
        </nav>
    </div>
</section>

<!-- ===== CATEGORIES SHOWCASE ===== -->
<?php
$product_categories = get_terms(array(
    'taxonomy' => 'product_cat',
    'hide_empty' => true,
    'parent' => 0,
    'exclude' => get_option('default_product_cat'), // exclude "Uncategorized"
));

if (!empty($product_categories) && !is_wp_error($product_categories) && !is_product_category()):
?>
<section class="shop-categories-section">
    <div class="shop-categories-inner">
        <div class="shop-categories-header">
            <h2 class="shop-section-title">Shop by Category</h2>
            <p class="shop-section-subtitle">Browse our curated collections</p>
        </div>
        <div class="shop-categories-grid">
            <?php
    $cat_colors = ['#ffe4e8', '#e3f2fd', '#fff3e0', '#e8f5e9', '#f3e5f5', '#fce4ec', '#e0f7fa', '#fff8e1'];
    $i = 0;
    foreach ($product_categories as $cat):
        $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
        $image_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
        $cat_link = get_term_link($cat);
        $bg_color = $cat_colors[$i % count($cat_colors)];
        $i++;
?>
            <a href="<?php echo esc_url($cat_link); ?>" class="shop-category-card"
                style="--cat-bg: <?php echo $bg_color; ?>">
                <div class="category-card-image">
                    <?php if ($image_url): ?>
                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($cat->name); ?>">
                    <?php
        else: ?>
                    <div class="category-placeholder-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <?php
        endif; ?>
                </div>
                <div class="category-card-info">
                    <h3>
                        <?php echo esc_html($cat->name); ?>
                    </h3>
                    <span class="category-count">
                        <?php echo $cat->count; ?> Product
                        <?php echo $cat->count !== 1 ? 's' : ''; ?>
                    </span>
                </div>
                <span class="category-card-arrow"><i class="fas fa-arrow-right"></i></span>
            </a>
            <?php
    endforeach; ?>
        </div>
    </div>
</section>
<?php
endif; ?>

<!-- ===== MAIN SHOP CONTENT ===== -->
<section class="shop-main-section">
    <div class="shop-main-inner">

        <!-- FILTER SIDEBAR -->
        <aside class="shop-sidebar" id="shopSidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-sliders-h"></i> Filters</h3>
                <button class="sidebar-close-btn" id="closeSidebar"><i class="fas fa-times"></i></button>
            </div>

            <!-- Active Filters -->
            <div class="active-filters" id="activeFilters" style="display:none;">
                <div class="active-filters-header">
                    <span>Active Filters</span>
                    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="clear-all-filters">Clear
                        All</a>
                </div>
                <div class="active-filters-tags" id="activeFilterTags"></div>
            </div>

            <!-- Category Filter -->
            <div class="filter-group" data-filter="category">
                <button class="filter-group-toggle" aria-expanded="true">
                    <span>Categories</span>
                    <i class="fas fa-chevron-up"></i>
                </button>
                <div class="filter-group-content">
                    <?php
$all_cats = get_terms(array(
    'taxonomy' => 'product_cat',
    'hide_empty' => true,
));
$current_cat = is_product_category() ? get_queried_object()->term_id : 0;
if (!empty($all_cats)):
    foreach ($all_cats as $cat):
?>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="product_cat" value="<?php echo esc_attr($cat->slug); ?>" <?php
        checked(is_product_category($cat->slug)); ?>>
                        <span class="checkmark"></span>
                        <span class="filter-label">
                            <?php echo esc_html($cat->name); ?>
                        </span>
                        <span class="filter-count">
                            <?php echo $cat->count; ?>
                        </span>
                    </label>
                    <?php
    endforeach;
endif;
?>
                </div>
            </div>

            <!-- Price Filter -->
            <div class="filter-group" data-filter="price">
                <button class="filter-group-toggle" aria-expanded="true">
                    <span>Price Range</span>
                    <i class="fas fa-chevron-up"></i>
                </button>
                <div class="filter-group-content">
                    <?php
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 500;
?>
                    <div class="price-range-wrapper">
                        <div class="price-inputs">
                            <div class="price-input-group">
                                <span class="price-currency">$</span>
                                <input type="number" id="priceMin" class="price-input" value="<?php echo $min_price; ?>"
                                    min="0" placeholder="Min">
                            </div>
                            <span class="price-separator">—</span>
                            <div class="price-input-group">
                                <span class="price-currency">$</span>
                                <input type="number" id="priceMax" class="price-input" value="<?php echo $max_price; ?>"
                                    max="10000" placeholder="Max">
                            </div>
                        </div>
                        <div class="price-slider-track">
                            <input type="range" id="priceRangeMin" min="0" max="10000" value="<?php echo $min_price; ?>"
                                step="10">
                            <input type="range" id="priceRangeMax" min="0" max="10000" value="<?php echo $max_price; ?>"
                                step="10">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rating Filter (optional if ratings exist) -->
            <div class="filter-group" data-filter="rating">
                <button class="filter-group-toggle" aria-expanded="true">
                    <span>Rating</span>
                    <i class="fas fa-chevron-up"></i>
                </button>
                <div class="filter-group-content">
                    <?php for ($stars = 5; $stars >= 1; $stars--): ?>
                    <label class="filter-checkbox filter-rating">
                        <input type="checkbox" name="rating" value="<?php echo $stars; ?>">
                        <span class="checkmark"></span>
                        <span class="filter-stars">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                            <i class="fa<?php echo $s <= $stars ? 's' : 'r'; ?> fa-star"></i>
                            <?php
    endfor; ?>
                        </span>
                        <span class="filter-label">& Up</span>
                    </label>
                    <?php
endfor; ?>
                </div>
            </div>

            <!-- Availability Filter -->
            <div class="filter-group" data-filter="availability">
                <button class="filter-group-toggle" aria-expanded="true">
                    <span>Availability</span>
                    <i class="fas fa-chevron-up"></i>
                </button>
                <div class="filter-group-content">
                    <label class="filter-checkbox">
                        <input type="checkbox" name="availability" value="instock">
                        <span class="checkmark"></span>
                        <span class="filter-label">In Stock</span>
                    </label>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="availability" value="onbackorder">
                        <span class="checkmark"></span>
                        <span class="filter-label">On Backorder</span>
                    </label>
                    <label class="filter-checkbox">
                        <input type="checkbox" name="availability" value="onsale">
                        <span class="checkmark"></span>
                        <span class="filter-label">On Sale</span>
                    </label>
                </div>
            </div>

            <!-- Apply Filters Button (mobile) -->
            <div class="sidebar-apply-btn-wrap">
                <button class="sidebar-apply-btn" id="applyFilters">
                    <i class="fas fa-check"></i> Apply Filters
                </button>
            </div>
        </aside>

        <!-- PRODUCT GRID AREA -->
        <div class="shop-content-area">
            <!-- Toolbar -->
            <div class="shop-toolbar">
                <div class="toolbar-left">
                    <button class="filter-toggle-btn" id="filterToggleBtn">
                        <i class="fas fa-sliders-h"></i>
                        <span>Filters</span>
                    </button>
                    <span class="shop-result-count">
                        <?php woocommerce_result_count(); ?>
                    </span>
                </div>
                <div class="toolbar-right">
                    <div class="shop-view-toggle">
                        <button class="view-btn active" data-view="grid" title="Grid View">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list" title="List View">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                    <div class="shop-sort-dropdown">
                        <?php woocommerce_catalog_ordering(); ?>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if (woocommerce_product_loop()): ?>
            <div class="shop-products-grid" id="productsGrid">
                <?php
    woocommerce_product_loop_start();

    if (wc_get_loop_prop('total')) {
        while (have_posts()) {
            the_post();
            do_action('woocommerce_shop_loop');
            wc_get_template_part('content', 'product');
        }
    }

    woocommerce_product_loop_end();
?>
            </div>

            <!-- Pagination -->
            <div class="shop-pagination">
                <?php woocommerce_pagination(); ?>
            </div>
            <?php
else: ?>
            <div class="shop-no-products">
                <div class="no-products-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>No products found</h3>
                <p>Try adjusting your filters or search criteria.</p>
                <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="no-products-btn">
                    <i class="fas fa-arrow-left"></i> Back to Shop
                </a>
            </div>
            <?php
endif; ?>
        </div>

    </div>
</section>

<!-- Mobile Filter Overlay -->
<div class="shop-sidebar-overlay" id="sidebarOverlay"></div>

<?php get_footer('shop'); ?>
