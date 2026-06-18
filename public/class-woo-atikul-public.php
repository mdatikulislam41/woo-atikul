<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://#
 * @since      1.0.0
 *
 * @package    Woo_Atikul
 * @subpackage Woo_Atikul/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Woo_Atikul
 * @subpackage Woo_Atikul/public
 * @author     Atikul Islam <mdatikulislam41@gmail.com>
 */
class Woo_Atikul_Public
{

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Whether the checkout summary error has already been added this request.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      bool
	 */
	private $checkout_error_notice_added = false;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version)
	{

		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Woo_Atikul_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Woo_Atikul_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_register_style(
			$this->plugin_name . '-main-base',
			plugin_dir_url(__FILE__) . 'css/main-base.css',
			array(),
			$this->version,
			'all'
		);
		wp_enqueue_style($this->plugin_name . '-main-base');

		if (function_exists('is_order_received_page') && is_order_received_page()) {
			wp_enqueue_style(
				$this->plugin_name . '-thankyou',
				plugin_dir_url(__FILE__) . 'css/woo-atikul-thankyou.css',
				array(),
				$this->version,
				'all'
			);
			return;
		}

		if (function_exists('is_account_page') && is_account_page() && ! is_user_logged_in()) {
			wp_enqueue_style(
				$this->plugin_name . '-myaccount',
				plugin_dir_url(__FILE__) . 'css/woo-atikul-myaccount.css',
				array(),
				$this->version,
				'all'
			);
			return;
		}

		if (function_exists('is_account_page') && is_account_page() && is_user_logged_in()) {
			wp_enqueue_style(
				$this->plugin_name . '-myaccount-dashboard',
				plugin_dir_url(__FILE__) . 'css/woo-atikul-myaccount-dashboard.css',
				array(),
				$this->version,
				'all'
			);

			if (function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('view-order')) {
				wp_enqueue_style(
					$this->plugin_name . '-thankyou',
					plugin_dir_url(__FILE__) . 'css/woo-atikul-thankyou.css',
					array($this->plugin_name . '-myaccount-dashboard'),
					$this->version,
					'all'
				);
			}

			return;
		}

		if (function_exists('is_cart') && (is_cart() || is_checkout())) {
			wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/woo-atikul-public.css', array(), $this->version, 'all');
		}
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Woo_Atikul_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Woo_Atikul_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		if (function_exists('is_order_received_page') && is_order_received_page()) {
			return;
		}

		if (function_exists('is_account_page') && is_account_page() && ! is_user_logged_in()) {
			return;
		}

		if (function_exists('is_account_page') && is_account_page() && is_user_logged_in()) {
			return;
		}

		if (function_exists('is_cart') && (is_cart() || is_checkout())) {
			wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/woo-atikul-public.js', array('jquery'), $this->version, true);
		}
	}

	/**
	 * Load selected WooCommerce templates from this plugin.
	 *
	 * @since    1.0.0
	 * @param    string $template      Located template path.
	 * @param    string $template_name WooCommerce template name.
	 * @param    string $template_path WooCommerce template path.
	 * @return   string
	 */
	public function locate_woocommerce_template($template, $template_name, $template_path)
	{

		$plugin_template = plugin_dir_path(dirname(__FILE__)) . 'templates/' . $template_path . $template_name;

		if (file_exists($plugin_template)) {
			return $plugin_template;
		}

		return $template;
	}

	/**
	 * Display a title before the payment methods on checkout.
	 *
	 * @since    1.0.0
	 */
	public function display_payment_method_title()
	{
		echo '<h3 class="woo-atikul-payment-title woo-title">' . esc_html__('Payment Method', 'woo-atikul') . '</h3>';
	}

	/**
	 * Replace checkout's long validation error list with one summary line.
	 *
	 * @since    1.0.0
	 * @param    string $message WooCommerce error message.
	 * @return   string
	 */


	/**
	 * Customize the checkout submit button text.
	 *
	 * @since    1.0.0
	 * @return   string
	 */
	public function checkout_order_button_text()
	{

		return __('Place order and pay', 'woo-atikul');
	}

	/**
	 * Customize the thank you page message for unpaid orders.
	 *
	 * @since    1.0.0
	 * @param    string         $message Default thank you message.
	 * @param    WC_Order|false $order   Order object or false.
	 * @return   string
	 */
	public function thankyou_order_received_text($message, $order)
	{
		if (! $order instanceof WC_Order) {
			return $message;
		}

		if ($order->has_status('failed')) {
			return __('Unfortunately, your payment failed', 'woo-atikul');
		}

		if ($order->needs_payment() && ! $order->is_paid()) {
			return __('Your order has been received and is awaiting payment.', 'woo-atikul');
		}

		return $message;
	}

	/**
	 * Build the compact awaiting-payment instruction shown below the heading.
	 *
	 * @since    1.0.0
	 * @param    string         $instruction Default instruction.
	 * @param    WC_Order|false $order       Order object or false.
	 * @return   string
	 */
	public function pending_payment_instruction($instruction, $order)
	{
		if (! $order instanceof WC_Order || ! $order->needs_payment() || $order->is_paid() || $order->has_status('failed')) {
			return $instruction;
		}

		$amount       = wp_strip_all_tags($order->get_formatted_order_total());
		$order_number = $order->get_order_number();

		if ('bacs' === $order->get_payment_method()) {
			$bank_account = $this->get_bacs_bank_account_reference($order);

			if ($bank_account) {
				return sprintf(
					/* translators: 1: order total, 2: IBAN or account number, 3: order number */
					__('Awaiting payment. Transfer %1$s to IBAN %2$s, quoting order number %3$s.', 'woo-atikul'),
					$amount,
					$bank_account,
					$order_number
				);
			}
		}

		return sprintf(
			/* translators: 1: order total, 2: order number */
			__('Awaiting payment. Please pay %1$s, quoting order number %2$s.', 'woo-atikul'),
			$amount,
			$order_number
		);
	}

	/**
	 * Hide default gateway thank-you output when using the compact pending layout.
	 *
	 * @since    1.0.0
	 * @param    int $order_id Order ID.
	 */
	public function suppress_default_pending_payment_output($order_id)
	{
		$order = wc_get_order($order_id);

		if (! $order instanceof WC_Order || ! $order->needs_payment() || $order->is_paid() || $order->has_status('failed')) {
			return;
		}

		$gateways = WC()->payment_gateways()->payment_gateways();
		$method   = $order->get_payment_method();

		if (empty($gateways[$method])) {
			return;
		}

		remove_action('woocommerce_thankyou_' . $method, array($gateways[$method], 'thankyou_page'));
	}

	/**
	 * Get the first configured BACS IBAN or account number.
	 *
	 * @since    1.0.0
	 * @param    WC_Order $order Order object.
	 * @return   string
	 */
	private function get_bacs_bank_account_reference(WC_Order $order)
	{
		$gateways = WC()->payment_gateways()->payment_gateways();

		if (empty($gateways['bacs']) || empty($gateways['bacs']->account_details) || ! is_array($gateways['bacs']->account_details)) {
			return '';
		}

		foreach ($gateways['bacs']->account_details as $account) {
			if (! empty($account['iban'])) {
				return $account['iban'];
			}
		}

		$account = reset($gateways['bacs']->account_details);

		return ! empty($account['account_number']) ? $account['account_number'] : '';
	}

	/**
	 * Cart breadcrumb and page heading.
	 *
	 * @since    1.0.0
	 */
	public function render_cart_page_header()
	{
		static $rendered = false;

		if ($rendered || ! is_cart()) {
			return;
		}

		$rendered = true;
?>
		<div>
			<nav class="woo-atikul-cart-breadcrumb geist-mono" aria-label="<?php esc_attr_e('Breadcrumb', 'woo-atikul'); ?>">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'woo-atikul'); ?></a>
				<span class="woo-atikul-cart-breadcrumb__sep" aria-hidden="true">/</span>
				<span class="woo-atikul-cart-breadcrumb__current"><?php esc_html_e('Cart', 'woo-atikul'); ?></span>
			</nav>
		</div>
		<div class="woo-atikul-cart-header__divider geist">
			<header class="woo-atikul-cart-header">
				<span class="woo-atikul-cart-header__label"><?php esc_html_e('Cart', 'woo-atikul'); ?></span>
				<h1 class="woo-atikul-cart-header__title"><?php esc_html_e('Cart', 'woo-atikul'); ?></h1>
			</header>
		</div>
	<?php
	}

	/**
	 * Checkout breadcrumb and page heading.
	 *
	 * @since    1.0.0
	 */
	public function render_checkout_page_header()
	{
		if (is_order_received_page()) {
			return;
		}
	?>
		<nav class="woo-atikul-checkout-breadcrumb geist-mono" aria-label="<?php esc_attr_e('Breadcrumb', 'woo-atikul'); ?>">
			<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'woo-atikul'); ?></a>
			<span class="woo-atikul-checkout-breadcrumb__sep" aria-hidden="true">/</span>
			<a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php esc_html_e('Cart', 'woo-atikul'); ?></a>
			<span class="woo-atikul-checkout-breadcrumb__sep" aria-hidden="true">/</span>
			<span class="woo-atikul-checkout-breadcrumb__current"><?php esc_html_e('Checkout', 'woo-atikul'); ?></span>
		</nav>
		<div class="woo-atikul-cart-header__divider geist">
			<header class="woo-atikul-checkout-header">
				<span class="woo-atikul-checkout-header__label"><?php esc_html_e('Checkout', 'woo-atikul'); ?></span>
				<h1 class="woo-atikul-checkout-header__title"><?php esc_html_e('Checkout', 'woo-atikul'); ?></h1>
			</header>
		</div>
	<?php
	}

	/**
	 * My Account page breadcrumb and page heading.
	 *
	 * @since    1.0.0
	 */
	public function render_myaccount_page_header_login()
	{
		if (! is_account_page() || is_user_logged_in()) {
			return;
		}
	?>
		<div>
			<nav class="woo-atikul-myaccount-breadcrumb geist-mono" aria-label="<?php esc_attr_e('Breadcrumb', 'woo-atikul'); ?>">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'woo-atikul'); ?></a>
				<span class="woo-atikul-myaccount-breadcrumb__sep" aria-hidden="true">/</span>
				<span class="woo-atikul-myaccount-breadcrumb__current"><?php esc_html_e('My Account', 'woo-atikul'); ?></span>
			</nav>
		</div>

		<div class="woo-atikul-my-account-header__divider geist">
			<header class="woo-atikul-my-account-header">
				<span class="woo-atikul-my-account-header__label"><?php esc_html_e('Account', 'woo-atikul'); ?></span>
				<h1 class="woo-atikul-my-account-header__title"><?php esc_html_e('My Account', 'woo-atikul'); ?></h1>
				<p><?php esc_html_e("You're not logged in. Log in or create an account.", 'woo-atikul'); ?></p>
			</header>
		</div>
	<?php
	}

	/**
	 * Back link on the edit billing/shipping address form.
	 *
	 * @since    1.0.0
	 */
	public function render_back_to_addresses_link()
	{
		global $wp;

		if (empty($wp->query_vars['edit-address'])) {
			return;
		}

		printf(
			'<a href="%s" class="woo-back-to-addresses">%s</a>',
			esc_url(wc_get_account_endpoint_url('edit-address')),
			esc_html__('Back to addresses', 'woo-atikul')
		);
	}
	public function render_myaccount_page_header_logged()
	{
		if (! is_account_page() || ! is_user_logged_in()) {
			return;
		}
	?>
		<div>
			<nav class="woo-atikul-myaccount-breadcrumb geist-mono" aria-label="<?php esc_attr_e('Breadcrumb', 'woo-atikul'); ?>">
				<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'woo-atikul'); ?></a>
				<span class="woo-atikul-myaccount-breadcrumb__sep" aria-hidden="true">/</span>
				<span class="woo-atikul-myaccount-breadcrumb__current"><?php esc_html_e('My Account', 'woo-atikul'); ?></span>
			</nav>
		</div>
		<div class="woo-atikul-my-account-header__divider geist">
			<header class="woo-atikul-my-account-header">
				<span class="woo-atikul-my-account-header__label"><?php esc_html_e('Account', 'woo-atikul'); ?></span>
				<h1 class="woo-atikul-checkout-header__title"><?php esc_html_e('My Account', 'woo-atikul'); ?></h1>
			</header>
		</div>
<?php
	}
}
