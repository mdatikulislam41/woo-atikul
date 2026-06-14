<?php
/**
 * Downloads
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Woo_Atikul\Templates
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;

$downloads     = WC()->customer->get_downloadable_products();
$has_downloads = (bool) $downloads;

do_action( 'woocommerce_before_account_downloads', $has_downloads );
?>

<?php if ( $has_downloads ) : ?>

	<?php do_action( 'woocommerce_before_available_downloads' ); ?>

	<?php do_action( 'woocommerce_available_downloads', $downloads ); ?>

	<?php do_action( 'woocommerce_after_available_downloads' ); ?>

<?php else : ?>

	<div class="woo-atikul-account-downloads-empty">
		<span class="woo-atikul-account-downloads-empty__label"><?php esc_html_e( 'Downloads', 'woo-atikul' ); ?></span>
		<p class="woo-atikul-account-downloads-empty__message">
			<?php esc_html_e( 'You don\'t have any downloads available yet.', 'woo-atikul' ); ?>
		</p>
		<a class="woo-atikul-account-downloads-empty__btn" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
			<?php esc_html_e( 'Continue shopping', 'woo-atikul' ); ?>
		</a>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_account_downloads', $has_downloads ); ?>
