<?php
/*
Plugin Name: Add to Cart Quantity Selector & Single Inline Notice
Description: Pre-cart quantity selector (- 1 +), hides WooCommerce duplicate 'View cart' link, displays single '✓ Added to cart successfully! View cart' notice.
*/

defined('ABSPATH') || exit;

// Force WooCommerce AJAX Add-to-Cart settings on init
add_action('init', function() {
    update_option('woocommerce_enable_ajax_add_to_cart', 'yes');
    update_option('woocommerce_cart_redirect_after_add', 'no');
});

// Helper: Cache cart product IDs hashmap in memory to avoid repeated cart loops
function cozy_get_cart_product_ids_map() {
    static $cart_map = null;
    if ($cart_map !== null) {
        return $cart_map;
    }
    $cart_map = array();
    if (did_action('woocommerce_loaded') && function_exists('WC') && WC() && WC()->cart) {
        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $pid = !empty($cart_item['variation_id']) ? $cart_item['variation_id'] : $cart_item['product_id'];
            $cart_map[$pid] = $cart_item['quantity'];
            $cart_map[$cart_item['product_id']] = $cart_item['quantity'];
        }
    }
    return $cart_map;
}

// 1. Customize Shop Catalog Loop (Single View Cart Link)
add_filter('woocommerce_loop_add_to_cart_link', function($button_html, $product, $args) {
    if (!$product) return $button_html;

    $cart_map = cozy_get_cart_product_ids_map();
    $product_id = $product->get_id();
    $is_in_cart = isset($cart_map[$product_id]);
    $in_cart_qty = $is_in_cart ? $cart_map[$product_id] : 1;

    $cart_url = wc_get_cart_url();

    $added_msg = '';
    if ($is_in_cart) {
        $added_msg = '
        <div class="cozy-added-success-msg mt-1" style="color: #059669; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 4px;">
            <span>✓ Added to cart successfully!</span>
            <a href="' . esc_url($cart_url) . '" class="cozy-added-cart-link" style="color: #0b192c; font-weight: bold; text-decoration: underline; margin-left: 6px;">View cart</a>
        </div>';
    }

    return '
    <div class="cozy-catalog-add-to-cart-wrapper" style="display: flex; flex-direction: column; align-items: flex-start; gap: 6px; margin-top: 8px;" data-product-id="' . esc_attr($product_id) . '">
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
            <div class="cozy-card-qty-pill" style="display: inline-flex; align-items: center; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 2px 8px; background: #ffffff; min-width: 95px; justify-content: space-between; height: 38px;">
                <button type="button" class="btn-card-qty-minus" style="background: transparent; border: none; color: #334155; font-size: 18px; font-weight: bold; cursor: pointer; line-height: 1; padding: 0 4px;">−</button>
                <span class="card-qty-val" style="font-weight: 600; font-size: 15px; color: #0f172a; padding: 0 4px;">' . esc_html($in_cart_qty) . '</span>
                <button type="button" class="btn-card-qty-plus" style="background: transparent; border: none; color: #334155; font-size: 18px; font-weight: bold; cursor: pointer; line-height: 1; padding: 0 4px;">+</button>
            </div>
            ' . $button_html . '
        </div>
        ' . $added_msg . '
    </div>';
}, 10, 3);

// 2. Add Inline Success Notice on Single Product Page when Item is in Cart
add_action('woocommerce_after_add_to_cart_button', function() {
    global $product;
    if (!$product) return;

    $cart_map = cozy_get_cart_product_ids_map();
    if (isset($cart_map[$product->get_id()])) {
        $cart_url = wc_get_cart_url();
        echo '
        <div class="cozy-single-added-success-msg my-2" style="color: #059669; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-left: 10px; vertical-align: middle;">
            <span>✓ Added to cart successfully!</span>
            <a href="' . esc_url($cart_url) . '" class="cozy-added-cart-link" style="color: #0b192c; font-weight: bold; text-decoration: underline;">View cart</a>
        </div>';
    }
});

// 3. Inject CSS to hide WooCommerce default duplicate 'View cart' links site-wide
add_action('wp_head', function() {
    ?>
    <style id="cozy-hide-duplicate-view-cart-css">
        /* Hide WooCommerce default duplicate standalone 'View cart' links site-wide */
        a.added_to_cart:not(.cozy-added-cart-link),
        .added_to_cart.wc-forward:not(.cozy-added-cart-link) {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }
    </style>
    <?php
}, 999);

// 4. Lightweight Instant AJAX Add to Cart Handler
add_action('wp_footer', function() {
    $cart_url = wc_get_cart_url();
    ?>
    <script id="cozy-qty-steppers-script">
        document.addEventListener('DOMContentLoaded', function() {
            // Instant event delegation for minus/plus buttons
            document.body.addEventListener('click', function(e) {
                var minusBtn = e.target.closest('.btn-card-qty-minus');
                var plusBtn  = e.target.closest('.btn-card-qty-plus');

                if (minusBtn || plusBtn) {
                    e.preventDefault();
                    e.stopPropagation();

                    var wrapper = (minusBtn || plusBtn).closest('.cozy-catalog-add-to-cart-wrapper');
                    if (!wrapper) return;

                    var qtySpan = wrapper.querySelector('.card-qty-val');
                    var addBtn  = wrapper.querySelector('.add_to_cart_button');
                    var currentQty = parseInt(qtySpan ? qtySpan.textContent : 1) || 1;

                    if (minusBtn && currentQty > 1) {
                        currentQty--;
                    } else if (plusBtn) {
                        currentQty++;
                    }

                    if (qtySpan) qtySpan.textContent = currentQty;

                    if (addBtn) {
                        addBtn.setAttribute('data-quantity', currentQty);
                        if (addBtn.href) {
                            addBtn.href = addBtn.href.replace(/quantity=\d+/, 'quantity=' + currentQty);
                        }
                    }
                }
            });

            // Instant Client-side AJAX Add-to-Cart Override
            document.body.addEventListener('click', function(e) {
                var btn = e.target.closest('.add_to_cart_button:not(.product_type_variable)');
                if (!btn || btn.classList.contains('cozy-ajax-processing')) return;

                var productId = btn.getAttribute('data-product_id');
                var wrapper = btn.closest('.cozy-catalog-add-to-cart-wrapper');
                var qtySpan = wrapper ? wrapper.querySelector('.card-qty-val') : null;
                var qty = qtySpan ? parseInt(qtySpan.textContent) || 1 : (btn.getAttribute('data-quantity') || 1);

                if (productId) {
                    e.preventDefault();
                    e.stopPropagation();

                    btn.classList.add('cozy-ajax-processing', 'loading');

                    var formData = new FormData();
                    formData.append('product_id', productId);
                    formData.append('quantity', qty);

                    fetch('?wc-ajax=add_to_cart', {
                        method: 'POST',
                        body: formData
                    })
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        btn.classList.remove('cozy-ajax-processing', 'loading');
                        btn.classList.add('added');

                        if (wrapper && !wrapper.querySelector('.cozy-added-success-msg')) {
                            var msgDiv = document.createElement('div');
                            msgDiv.className = 'cozy-added-success-msg mt-1';
                            msgDiv.style.cssText = 'color: #059669; font-weight: 600; font-size: 13px; display: flex; align-items: center; gap: 4px;';
                            msgDiv.innerHTML = '<span>✓ Added to cart successfully!</span><a href="<?php echo esc_url($cart_url); ?>" class="cozy-added-cart-link" style="color: #0b192c; font-weight: bold; text-decoration: underline; margin-left: 6px;">View cart</a>';
                            wrapper.appendChild(msgDiv);
                        }

                        if (window.jQuery) {
                            jQuery(document.body).trigger('wc_fragment_refresh');
                            jQuery(document.body).trigger('added_to_cart', [data ? data.fragments : {}, data ? data.cart_hash : '', btn]);
                        }
                    })
                    .catch(function() {
                        btn.classList.remove('cozy-ajax-processing', 'loading');
                    });
                }
            });

            // Wrap single product & cart page quantity inputs ONCE
            document.querySelectorAll('div.quantity:not(.cozy-stepper-added)').forEach(function(container) {
                var input = container.querySelector('input.qty');
                if (!input) return;

                container.classList.add('cozy-stepper-added');
                container.style.display = 'inline-flex';
                container.style.alignItems = 'center';
                container.style.border = '1.5px solid #cbd5e1';
                container.style.borderRadius = '8px';
                container.style.overflow = 'hidden';
                container.style.verticalAlign = 'middle';
                container.style.background = '#ffffff';

                var minusBtn = document.createElement('button');
                minusBtn.type = 'button';
                minusBtn.className = 'cozy-qty-btn cozy-qty-minus';
                minusBtn.innerHTML = '−';
                minusBtn.style.cssText = 'background: transparent; color: #334155; border: none; width: 32px; height: 38px; font-size: 20px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center;';

                var plusBtn = document.createElement('button');
                plusBtn.type = 'button';
                plusBtn.className = 'cozy-qty-btn cozy-qty-plus';
                plusBtn.innerHTML = '+';
                plusBtn.style.cssText = 'background: transparent; color: #334155; border: none; width: 32px; height: 38px; font-size: 20px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center;';

                input.style.border = 'none';
                input.style.height = '38px';
                input.style.textAlign = 'center';
                input.style.width = '40px';
                input.style.fontWeight = '600';
                input.style.fontSize = '15px';
                input.style.background = 'transparent';

                input.parentNode.insertBefore(minusBtn, input);
                input.parentNode.insertBefore(plusBtn, input.nextSibling);

                minusBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var val = parseInt(input.value) || 1;
                    var min = parseInt(input.getAttribute('min')) || 1;
                    if (val > min) {
                        input.value = val - 1;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                plusBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var val = parseInt(input.value) || 0;
                    var max = parseInt(input.getAttribute('max')) || 999;
                    if (val < max) {
                        input.value = val + 1;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            });
        });
    </script>
    <?php
}, 999);
