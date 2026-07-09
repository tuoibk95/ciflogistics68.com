<?php



add_action( 'admin_enqueue_scripts', 'load_admin_styles' );
function load_admin_styles() {
    wp_enqueue_style( 'admin_css_foo', get_stylesheet_directory_uri() . '/admin/style.css', false, '1.1.0' );
}

// add_filter('woocommerce_get_price_html', function ($priceHtml, $product) {
	// if (!$priceHtml && is_singular('product')) {
		 // return '<a href="tel:0903018135" class="button primary" style="border-radius:99px; font-size: 18px"> <i class="icon-phone" aria-hidden="true"></i> <span>hotline Báo giá</span> </a>';
	// }
   
   // return $priceHtml;
// }, 20, 2);
