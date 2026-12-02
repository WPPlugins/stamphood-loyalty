<?php
/**
 * Plugin Name:       StampHood Loyalty for WooCommerce
 * Description:       Digital stamp cards and points for your WooCommerce store and your physical shop – one loyalty card in Apple Wallet and Google Wallet. Connects your store to your StampHood account.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            StampHood (Swetual AB)
 * Author URI:        https://stamphood.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       stamphood-loyalty
 * Domain Path:       /languages
 * WC requires at least: 7.0
 * WC tested up to:   10.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STAMPHOOD_LOYALTY_VERSION', '1.0.0' );
define( 'STAMPHOOD_LOYALTY_FILE', __FILE__ );
define( 'STAMPHOOD_LOYALTY_DIR', plugin_dir_path( __FILE__ ) );
define( 'STAMPHOOD_LOYALTY_URL', plugin_dir_url( __FILE__ ) );
define( 'STAMPHOOD_LOYALTY_SERVICE', 'https://stamphood.com' );

// Declare compatibility with WooCommerce High-Performance Order Storage and the Cart/Checkout blocks.
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

require_once STAMPHOOD_LOYALTY_DIR . 'includes/class-stamphood-loyalty-settings.php';
require_once STAMPHOOD_LOYALTY_DIR . 'includes/class-stamphood-loyalty-frontend.php';

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				function () {
					echo '<div class="notice notice-error"><p>' . esc_html__( 'StampHood Loyalty needs WooCommerce to be installed and active.', 'stamphood-loyalty' ) . '</p></div>';
				}
			);
			return;
		}
		StampHood_Loyalty_Settings::init();
		StampHood_Loyalty_Frontend::init();
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		$url = admin_url( 'admin.php?page=stamphood-loyalty' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'stamphood-loyalty' ) . '</a>' );
		return $links;
	}
);

register_activation_hook(
	__FILE__,
	function () {
		add_option( 'stamphood_loyalty_settings', StampHood_Loyalty_Settings::defaults() );
		// My Account endpoint for the loyalty card page.
		add_rewrite_endpoint( 'loyalty-card', EP_ROOT | EP_PAGES );
		flush_rewrite_rules();
	}
);

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
