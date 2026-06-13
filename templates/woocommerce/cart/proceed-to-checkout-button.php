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
	<span class="woo-atikul-cart-checkout-arrow dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
</a>