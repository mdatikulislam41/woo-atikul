<?php

/**
 * Empty cart page
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 7.0.1
 */

defined('ABSPATH') || exit;
?>
<?php
/*
	 * @hooked wc_empty_cart_message - 10
	 */
do_action('woocommerce_cart_is_empty_atikul');
?>
<div class="woo-atikul-empty-cart">
	<?php
	/*
	 * @hooked wc_empty_cart_message - 10
	 */
	do_action('woocommerce_cart_is_empty');
	?>

	<?php if (wc_get_page_id('shop') > 0) : ?>
		<span class="return-to-shop">
			<a class="button wc-backward<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>">
				<?php echo esc_html(apply_filters('woocommerce_return_to_shop_text', __('Continue shopping', 'woocommerce'))); ?>
			</a>
		</span>
	<?php endif; ?>
</div>