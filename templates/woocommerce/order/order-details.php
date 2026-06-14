<?php
/**
 * Order details table shown on the thank you page.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 9.8.0
 */

defined( 'ABSPATH' ) || exit;

$order = wc_get_order( $order_id );

if ( ! $order ) {
	return;
}

$order_items        = $order->get_items( apply_filters( 'woocommerce_purchase_order_item_types', 'line_item' ) );
$show_purchase_note = $order->has_status( apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) ) );
$show_downloads     = $order->has_downloadable_item() && $order->is_download_permitted();
$downloads          = $order->get_downloadable_items();
$actions            = array_filter(
	wc_get_account_orders_actions( $order ),
	function ( $action ) {
		return 'pay' !== $action['url'] && 'cancel' !== $action['url'];
	}
);

if ( $show_downloads ) {
	wc_get_template(
		'order/order-downloads.php',
		array(
			'downloads'  => $downloads,
			'show_title' => true,
		)
	);
}
?>
<section class="woocommerce-order-details woo-atikul-thankyou-details">
	<?php do_action( 'woocommerce_order_details_before_order_table', $order ); ?>

	<h2 class="woocommerce-order-details__title"><?php esc_html_e( 'Order details', 'woocommerce' ); ?></h2>

	<div class="woo-atikul-thankyou-details__products">
		<div class="woo-atikul-thankyou-products__head">
			<span><?php esc_html_e( 'Product', 'woocommerce' ); ?></span>
			<span><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></span>
		</div>

		<?php
		do_action( 'woocommerce_order_details_before_order_table_items', $order );

		foreach ( $order_items as $item_id => $item ) {
			$product = $item->get_product();

			wc_get_template(
				'order/order-details-item.php',
				array(
					'order'              => $order,
					'item_id'            => $item_id,
					'item'               => $item,
					'show_purchase_note' => $show_purchase_note,
					'purchase_note'      => $product ? $product->get_purchase_note() : '',
					'product'            => $product,
				)
			);
		}

		do_action( 'woocommerce_order_details_after_order_table_items', $order );
		?>
	</div>

	<div class="woo-atikul-thankyou-totals order_details">
			<div class="woo-atikul-thankyou-totals__title"><?php esc_html_e( 'Totals', 'woocommerce' ); ?></div>

			<?php
			foreach ( $order->get_order_item_totals() as $key => $total ) {
				$label = rtrim( wp_strip_all_tags( $total['label'] ), " \t\n\r\0\x0B:" );
				?>
				<div class="woo-atikul-thankyou-totals__row woo-atikul-thankyou-totals__row--<?php echo esc_attr( $key ); ?>">
					<span class="woo-atikul-thankyou-totals__label"><?php echo esc_html( $label ); ?></span>
					<span class="woo-atikul-thankyou-totals__value"><?php echo wp_kses_post( $total['value'] ); ?></span>
				</div>
				<?php
			}
			?>

			<?php if ( $order->get_customer_note() ) : ?>
				<div class="woo-atikul-thankyou-totals__row woo-atikul-thankyou-totals__row--customer-note">
					<span class="woo-atikul-thankyou-totals__label"><?php esc_html_e( 'Note', 'woocommerce' ); ?></span>
					<span class="woo-atikul-thankyou-totals__value"><?php echo wp_kses( nl2br( wptexturize( $order->get_customer_note() ) ), array( 'br' => array() ) ); ?></span>
				</div>
			<?php endif; ?>
		</div>

	<?php do_action( 'woocommerce_order_details_after_order_table', $order ); ?>
</section>

<?php
if ( ! empty( $actions ) ) :
	?>
	<section class="woocommerce-customer-details woo-atikul-thankyou-order-actions">
		<h2><?php esc_html_e( 'Actions', 'woocommerce' ); ?></h2>
		<?php
		foreach ( $actions as $key => $action ) {
			if ( empty( $action['aria-label'] ) ) {
				$action_aria_label = sprintf( __( '%1$s order number %2$s', 'woocommerce' ), $action['name'], $order->get_order_number() );
			} else {
				$action_aria_label = $action['aria-label'];
			}
			echo '<a href="' . esc_url( $action['url'] ) . '" class="woocommerce-button button ' . esc_attr( $key ) . '" aria-label="' . esc_attr( $action_aria_label ) . '">' . esc_html( $action['name'] ) . '</a>';
		}
		?>
	</section>
	<?php
endif;

do_action( 'woocommerce_after_order_details', $order );

if ( ! is_order_received_page() ) {
	$show_customer_details = $order->get_user_id() === get_current_user_id();

	if ( $show_customer_details ) {
		wc_get_template( 'order/order-details-customer.php', array( 'order' => $order ) );
	}
}
