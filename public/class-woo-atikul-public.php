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
		echo '<h3 class="woo-atikul-payment-title">' . esc_html__('Payment Method', 'woo-atikul') . '</h3>';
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
}
