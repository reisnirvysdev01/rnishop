/**
 * REIS & IRVY'S - PREMIUM SHOP SCRIPTS
 * Handles filtering, sorting, and UI interactions on shop pages.
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // Elements
    const filterToggleBtn = document.getElementById('filterToggleBtn');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const shopSidebar = document.getElementById('shopSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const productsGrid = document.getElementById('productsGrid');
    const viewBtns = document.querySelectorAll('.view-btn');
    const groupToggles = document.querySelectorAll('.filter-group-toggle');
    const applyFiltersBtn = document.getElementById('applyFilters');

    // MOBILE SIDEBAR TOGGLES
    function toggleMobileSidebar() {
        shopSidebar.classList.toggle('is-active');
        sidebarOverlay.classList.toggle('is-active');
        document.body.classList.toggle('sidebar-open');
    }

    if (filterToggleBtn) {
        filterToggleBtn.addEventListener('click', toggleMobileSidebar);
    }

    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', toggleMobileSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', toggleMobileSidebar);
    }

    // FILTER GROUP ACCORDIONS
    groupToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            const content = this.nextElementSibling;
            
            // Toggle chevron icon
            const icon = this.querySelector('i');
            if (icon) {
                if (!isExpanded) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            }
            
            // Simple display toggle for now - could be animated
            if (content) {
                content.style.display = !isExpanded ? 'flex' : 'none';
            }
        });
    });

    // VIEW TOGGLE (GRID / LIST)
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const view = this.dataset.view;
            
            // Update buttons state
            viewBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Update grid class
            if (productsGrid) {
                if (view === 'list') {
                    productsGrid.classList.add('view-list');
                } else {
                    productsGrid.classList.remove('view-list');
                }
            }
        });
    });

    // PRICE RANGE SLIDERS
    const minRange = document.getElementById('priceRangeMin');
    const maxRange = document.getElementById('priceRangeMax');
    const minInput = document.getElementById('priceMin');
    const maxInput = document.getElementById('priceMax');

    function syncPrice(source, target) {
        if (!source || !target) return;
        target.value = source.value;
    }

    if (minRange && minInput) {
        minRange.addEventListener('input', () => syncPrice(minRange, minInput));
        minInput.addEventListener('change', () => syncPrice(minInput, minRange));
    }

    if (maxRange && maxInput) {
        maxRange.addEventListener('input', () => syncPrice(maxRange, maxInput));
        maxInput.addEventListener('change', () => syncPrice(maxInput, maxRange));
    }

    // AUTO-APPLY FILTERS (for Desktop) & Manual Apply (for Mobile)
    const filters = document.querySelectorAll('.filter-checkbox input');
    
    function applyDesktopFilters() {
        if (window.innerWidth > 1024) {
            submitForm();
        }
    }

    filters.forEach(filter => {
        filter.addEventListener('change', applyDesktopFilters);
    });

    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', submitForm);
    }

    function submitForm() {
        const params = new URLSearchParams(window.location.search);
        
        // Handle Categories
        const checkedCats = Array.from(document.querySelectorAll('input[name="product_cat"]:checked'))
            .map(cb => cb.value);
        
        // This is a simplified approach, in real WooCommerce, url params follow specific structure
        // e.g., product_cat=category-slug
        // For multiple, it might need to build the URL properly.
        
        // For simplicity, let's redirect on change for many filters, 
        // OR build a complex query string.
        
        // Standard WooCommerce filtering usually happens via URL params:
        // ?min_price=10&max_price=100&rating_filter=4&product_cat=cat1
        
        if (checkedCats.length > 0) {
            params.set('product_cat', checkedCats[0]); // WC default only supports one main cat in many setups without plugins
        } else {
            params.delete('product_cat');
        }

        if (minInput && maxInput) {
            params.set('min_price', minInput.value);
            params.set('max_price', maxInput.value);
        }

        // Ratings
        const checkedRatings = Array.from(document.querySelectorAll('input[name="rating"]:checked'))
            .map(cb => cb.value);
        if (checkedRatings.length > 0) {
            params.set('rating_filter', checkedRatings[0]);
        } else {
            params.delete('rating_filter');
        }

        // Availability, Storefront/WooCommerce filters varies
        
        // Construct new URL
        const newUrl = window.location.pathname + '?' + params.toString();
        window.location.href = newUrl;
    }

    // ACTIVE FILTER TAGS INITIALIZATION
    function updateActiveFilterTags() {
        const activeContainer = document.getElementById('activeFilters');
        const tagsWrapper = document.getElementById('activeFilterTags');
        if (!activeContainer || !tagsWrapper) return;

        tagsWrapper.innerHTML = '';
        let count = 0;

        // Check for product_cat
        const params = new URLSearchParams(window.location.search);
        if (params.has('product_cat')) {
            addTag(params.get('product_cat'), 'product_cat');
            count++;
        }
        
        if (params.has('min_price') || params.has('max_price')) {
            addTag(`$${params.get('min_price') || 0} - $${params.get('max_price') || 'Any'}`, 'price');
            count++;
        }

        if (count > 0) {
            activeContainer.style.display = 'block';
        } else {
            activeContainer.style.display = 'none';
        }

        function addTag(label, type) {
            const tag = document.createElement('span');
            tag.className = 'filter-tag';
            tag.innerHTML = `${label} <i class="fas fa-times" data-type="${type}"></i>`;
            tagsWrapper.appendChild(tag);
            
            tag.querySelector('i').addEventListener('click', function() {
                if (type === 'product_cat') params.delete('product_cat');
                if (type === 'price') {
                    params.delete('min_price');
                    params.delete('max_price');
                }
                window.location.href = window.location.pathname + '?' + params.toString();
            });
        }
    }

    updateActiveFilterTags();
});
