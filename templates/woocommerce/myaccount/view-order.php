<?php
/**
 * View Order
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 10.6.0
 */

defined( 'ABSPATH' ) || exit;

$notes = $order->get_customer_order_notes();
?>
<div class="woo-atikul-view-order">
	<a class="woo-atikul-view-order__back" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>">
		<?php esc_html_e( 'Back to orders', 'woo-atikul' ); ?>
	</a>

	<div class="woo-atikul-view-order__intro">
		<p class="woo-atikul-view-order__summary">
			<?php
			printf(
				/* translators: 1: order number 2: order date */
				esc_html__( 'Order #%1$s was placed on %2$s and is currently', 'woo-atikul' ),
				esc_html( $order->get_order_number() ),
				esc_html( wc_format_datetime( $order->get_date_created() ) )
			);
			?>
		</p>

		<span class="woo-atikul-thankyou-status woo-atikul-thankyou-status--<?php echo esc_attr( $order->get_status() ); ?>">
			<span class="woo-atikul-thankyou-status__dot" aria-hidden="true"></span>
			<?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
		</span>
	</div>

	<?php if ( $order->has_status( 'failed' ) ) : ?>
		<div class="woo-atikul-thankyou-notice woo-atikul-thankyou-notice--failed">
			<p><?php esc_html_e( 'Payment failed. Please try checking out again.', 'woo-atikul' ); ?></p>
		</div>
	<?php elseif ( $order->is_paid() && $order->get_date_paid() ) : ?>
		<div class="woo-atikul-thankyou-notice woo-atikul-thankyou-notice--paid">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: customer name 2: payment date 3: payment method */
					__( 'Payment completed by %1$s on %2$s via %3$s.', 'woo-atikul' ),
					$order->get_formatted_billing_full_name(),
					wc_format_datetime( $order->get_date_paid() ),
					$order->get_payment_method_title()
				)
			);
			?>
		</div>
	<?php else : ?>
		<?php
		$pending_instruction = apply_filters( 'woo_atikul_pending_payment_instruction', '', $order );
		if ( $pending_instruction ) :
			?>
			<div class="woo-atikul-thankyou-notice woo-atikul-thankyou-notice--awaiting">
				<p><?php echo esc_html( $pending_instruction ); ?></p>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( $notes ) : ?>
		<div class="woo-atikul-view-order__updates">
			<h2><?php esc_html_e( 'Order updates', 'woocommerce' ); ?></h2>
			<ol class="woocommerce-OrderUpdates commentlist notes">
				<?php foreach ( $notes as $note ) : ?>
					<li class="woocommerce-OrderUpdate comment note">
						<div class="woocommerce-OrderUpdate-inner comment_container">
							<div class="woocommerce-OrderUpdate-text comment-text">
								<p class="woocommerce-OrderUpdate-meta meta"><?php echo esc_html( date_i18n( esc_html__( 'l jS \o\f F Y, h:ia', 'woocommerce' ), strtotime( $note->comment_date ) ) ); ?></p>
								<div class="woocommerce-OrderUpdate-description description">
									<?php echo wp_kses_post( wpautop( wptexturize( $note->comment_content ) ) ); ?>
								</div>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_view_order', $order_id ); ?>
</div>
