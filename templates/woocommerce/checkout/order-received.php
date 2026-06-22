<?php

/**
 * "Order received" message.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 8.8.0
 */

defined('ABSPATH') || exit;
?>
<section>
	<h2 class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received woo-atikul-thankyou-message">
		<?php
		/**
		 * Filter the message shown after a checkout is complete.
		 *
		 * @since 2.2.0
		 *
		 * @param string         $message The message.
		 * @param WC_Order|false $order   The order created during checkout, or false if order not found.
		 */
		$message = apply_filters(
			'woocommerce_thankyou_order_received_text',
			esc_html__('Thank you. Your order has been received.', 'woocommerce'),
			$order
		);

		echo esc_html($message);
		?>
	</h2>
</section>