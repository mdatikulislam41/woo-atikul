<?php

/**
 * Proceed to checkout button
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 7.0.1
 */

defined('ABSPATH') || exit;
?>

<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="atik_checkout_button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>">
	<?php esc_html_e('Proceed to checkout', 'woocommerce'); ?>
	<!-- <span class="woo-atikul-cart-checkout-arrow dashicons dashicons-arrow-right-alt" aria-hidden="true"> -->

	</span>
	<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-icon lucide-arrow-right woo-atikul-cart-checkout-arrow">
		<path d="M5 12h14" />
		<path d="m12 5 7 7-7 7" />
	</svg>
</a>