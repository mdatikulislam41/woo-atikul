<?php
/**
 * My Account dashboard.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$allowed_html = array(
	'a' => array(
		'href' => array(),
	),
);

$dashboard_cards = array(
	array(
		'label'       => __( 'Orders', 'woo-atikul' ),
		'title'       => __( 'Orders', 'woo-atikul' ),
		'description' => __( 'View your recent orders and track their status.', 'woo-atikul' ),
		'url'         => wc_get_endpoint_url( 'orders' ),
	),
	array(
		'label'       => __( 'Addresses', 'woo-atikul' ),
		'title'       => __( 'Addresses', 'woo-atikul' ),
		'description' => __( 'Manage your shipping and billing addresses.', 'woo-atikul' ),
		'url'         => wc_get_endpoint_url( 'edit-address' ),
	),
	array(
		'label'       => __( 'Account', 'woo-atikul' ),
		'title'       => __( 'Account details', 'woo-atikul' ),
		'description' => __( 'Edit your password and account details.', 'woo-atikul' ),
		'url'         => wc_get_endpoint_url( 'edit-account' ),
	),
);
?>
<div class="woo-atikul-account-dashboard">
	<div class="woo-atikul-account-dashboard__welcome">
		<p class="woo-atikul-account-dashboard__hello">
			<?php
			printf(
				wp_kses( __( 'Hello %1$s (not %1$s? %2$s)', 'woocommerce' ), $allowed_html ),
				'<strong>' . esc_html( $current_user->display_name ) . '</strong>',
				'<a href="' . esc_url( wc_logout_url() ) . '">' . esc_html__( 'Log out', 'woocommerce' ) . '</a>'
			);
			?>
		</p>

		<p class="woo-atikul-account-dashboard__intro">
			<?php esc_html_e( 'From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.', 'woo-atikul' ); ?>
		</p>
	</div>

	<div class="woo-atikul-account-dashboard__cards">
		<?php foreach ( $dashboard_cards as $card ) : ?>
			<a href="<?php echo esc_url( $card['url'] ); ?>" class="woo-atikul-account-card">
				<span class="woo-atikul-account-card__label"><?php echo esc_html( $card['label'] ); ?></span>
				<span class="woo-atikul-account-card__title"><?php echo esc_html( $card['title'] ); ?></span>
				<span class="woo-atikul-account-card__description"><?php echo esc_html( $card['description'] ); ?></span>
				<span class="woo-atikul-account-card__link"><?php esc_html_e( 'View', 'woo-atikul' ); ?> &rarr;</span>
			</a>
		<?php endforeach; ?>
	</div>
</div>

<?php
do_action( 'woocommerce_account_dashboard' );

do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
