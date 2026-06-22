<?php

/**
 * Thankyou page
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 8.1.0
 */

defined('ABSPATH') || exit;

remove_action('woocommerce_thankyou', 'woocommerce_order_details_table_customer_details', 20);
?>

<div class="woocommerce-order woo-atikul-thankyou">
	<div class="woo-atikul-thankyou-header__divider">
		<header class="woo-atikul-thankyou-header">
			<span class="woo-atikul-thankyou-header__label"><?php esc_html_e('Checkout', 'woo-atikul'); ?></span>
			<h1 class="woo-atikul-thankyou-header__title"><?php esc_html_e('Order received', 'woo-atikul'); ?></h1>
			<!-- <hr class="woo-atikul-thankyou-header__divider"> -->
		</header>
	</div>

	<?php
	if ($order) :

		do_action('woocommerce_before_thankyou', $order->get_id());
	?>

		<?php
		$pending_instruction = '';
		wc_get_template('checkout/order-received.php', array('order' => $order));
		?>

		<?php if ($order->has_status('failed')) : ?>
			<div class="woo-atikul-thankyou-notice woo-atikul-thankyou-notice--failed">
				<span><?php esc_html_e('Payment failed. Please try checking out again.', 'woo-atikul'); ?></span>
			</div>
		<?php else : ?>
			<?php
			$pending_instruction = apply_filters('woo_atikul_pending_payment_instruction', '', $order);
			if ($pending_instruction) :
			?>
				<div class="woo-atikul-thankyou-notice woo-atikul-thankyou-notice--awaiting">
					<span><?php echo esc_html($pending_instruction); ?></span>
				</div>
			<?php elseif ($order->is_paid()) : ?>
				<div class="woo-atikul-thankyou-notice woo-atikul-thankyou-notice--paid">
					<span>
						<?php esc_html_e('Payment received. You\'ll get a confirmation by email.', 'woo-atikul'); ?>
					</span>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<section>
			<div class="woo-atikul-thankyou-summary">
				<ul class="woocommerce-order-overview woo-atikul-thankyou-overview order_details">

					<li class="woocommerce-order-overview__order order">
						<span class="woo-atikul-thankyou-overview__label"><?php esc_html_e('Order number', 'woo-atikul'); ?></span>
						<strong class="woo-atikul-thankyou-overview__value">#<?php echo esc_html($order->get_order_number()); ?></strong>
					</li>

					<li class="woocommerce-order-overview__date date">
						<span class="woo-atikul-thankyou-overview__label"><?php esc_html_e('Date', 'woo-atikul'); ?></span>
						<strong class="woo-atikul-thankyou-overview__value"><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></strong>
					</li>

					<li class="woocommerce-order-overview__total total">
						<span class="woo-atikul-thankyou-overview__label"><?php esc_html_e('Total', 'woo-atikul'); ?></span>
						<strong class="woo-atikul-thankyou-overview__value"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></strong>
					</li>

					<?php if ($order->get_payment_method_title()) : ?>
						<li class="woocommerce-order-overview__payment-method method">
							<span class="woo-atikul-thankyou-overview__label"><?php esc_html_e('Payment method', 'woo-atikul'); ?></span>
							<strong class="woo-atikul-thankyou-overview__value"><?php echo wp_kses_post($order->get_payment_method_title()); ?></strong>
						</li>
					<?php endif; ?>

				</ul>

				<div class="woo-atikul-thankyou-summary__footer">
					<span class="woo-atikul-thankyou-status woo-atikul-thankyou-status--<?php echo esc_attr($order->get_status()); ?>">
						<span class="woo-atikul-thankyou-status__dot" aria-hidden="true"></span>
						<?php echo esc_html(wc_get_order_status_name($order->get_status())); ?>
					</span>
				</div>
			</div>
		</section>

		<?php if (! $order->has_status('failed') && empty($pending_instruction)) : ?>
			<div class="woo-atikul-thankyou-payment-info">
				<?php do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id()); ?>
			</div>
		<?php endif; ?>

		<?php do_action('woocommerce_thankyou', $order->get_id()); ?>

		<?php if (! $order->has_status('failed')) : ?>
			<?php wc_get_template('order/order-details-customer.php', array('order' => $order)); ?>
		<?php endif; ?>

		<div class="woo-atikul-thankyou-actions">
			<a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="woo-atikul-thankyou-actions__btn woo-atikul-thankyou-actions__btn--primary">
				<?php esc_html_e('View your order', 'woo-atikul'); ?>
			</a>
			<a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="woo-atikul-thankyou-actions__btn woo-atikul-thankyou-actions__btn--secondary">
				<?php esc_html_e('Continue shopping', 'woo-atikul'); ?>
			</a>
			<?php if ($order->has_status('failed')) : ?>
				<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="woo-atikul-thankyou-actions__btn woo-atikul-thankyou-actions__btn--primary">
					<?php esc_html_e('Check out again', 'woo-atikul'); ?>
				</a>
			<?php endif; ?>
		</div>

	<?php else : ?>

		<?php wc_get_template('checkout/order-received.php', array('order' => false)); ?>

	<?php endif; ?>

</div>