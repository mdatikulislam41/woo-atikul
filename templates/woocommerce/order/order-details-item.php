<?php
/**
 * Order item row for the thank you page.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 5.2.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
	return;
}
?>
<div class="woo-atikul-thankyou-product <?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'woocommerce-table__line-item order_item', $item, $order ) ); ?>">

	<div class="woo-atikul-thankyou-product__thumb">
		<?php
		$thumbnail = $product ? apply_filters( 'woocommerce_order_item_thumbnail', $product->get_image(), $item ) : '';

		if ( ! $thumbnail ) {
			echo '<span class="woo-atikul-thankyou-product__placeholder">' . esc_html__( 'Item', 'woo-atikul' ) . '</span>';
		} else {
			echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</div>

	<div class="woo-atikul-thankyou-product__body">
		<strong>
			<?php
			$is_visible = $product && $product->is_visible();
			$product_permalink = apply_filters( 'woocommerce_order_item_permalink', $is_visible ? $product->get_permalink( $item ) : '', $item, $order );

			echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $product_permalink ? sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $item->get_name() ) : $item->get_name(), $item, $is_visible ) );
			?>
		</strong>
		<?php
		$qty          = $item->get_quantity();
		$refunded_qty = $order->get_qty_refunded_for_item( $item_id );

		if ( $refunded_qty ) {
			$qty_display = '<del>' . esc_html( $qty ) . '</del> <ins>' . esc_html( $qty - ( $refunded_qty * -1 ) ) . '</ins>';
		} else {
			$qty_display = esc_html( $qty );
		}

		echo apply_filters( 'woocommerce_order_item_quantity_html', ' <span class="product-quantity">&times;&nbsp;' . $qty_display . '</span>', $item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, false );

		wc_display_item_meta( $item );

		do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, false );
		?>
	</div>

	<div class="woo-atikul-thankyou-product__total">
		<?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?>
	</div>

</div>

<?php if ( $show_purchase_note && $purchase_note ) : ?>
	<div class="woo-atikul-thankyou-product__note">
		<?php echo wp_kses_post( wpautop( do_shortcode( $purchase_note ) ) ); ?>
	</div>
<?php endif; ?>
