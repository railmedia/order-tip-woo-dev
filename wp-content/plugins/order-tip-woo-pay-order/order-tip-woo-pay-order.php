<?php
/*
* Plugin Name: Order Tip for WooCommerce - Pay order add-on
* Plugin URI: https://order-tip-for-woocommerce.tudorache.me/
* Description: Adds the tip form to the pay for order page that can be found in the My Account section of WooCommerce powered websites
* Version: 1.0.0
* Author: Adrian Emil Tudorache
* Author URI: https://www.tudorache.me
* Text Domain: order-tip-woo-pay-order
* Domain Path: /languages
* WC requires at least: 3.0.0
* WC tested up to: 8.6.1
* License: GPLv2 or later
*/

/**
* @package Order Tip for WooCommerce - Pay order add-on
* @author  Adrian Emil Tudorache
* @license GPL-2.0+
* @link    https://www.tudorache.me/
*/

namespace OrderTipWoo\PayOrder;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$plugin_data = get_file_data(__FILE__, array('Version' => 'Version'), false);

define( 'WOOTIPPYVER', $plugin_data['Version'] );
define( 'WOOOTIPPYPATH', plugin_dir_path( __FILE__ ) );
define( 'WOOOTIPPYBASE', plugin_basename( __FILE__ ) );
define( 'WOOOTIPPYURL', plugin_dir_url( __FILE__ ) );
// define( 'WOOOTIPSUB', in_array( 'woocommerce-subscriptions/woocommerce-subscriptions.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ? true : false );

load_plugin_textdomain( 'order-tip-woo-pay-order', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );

$active_plugins = get_option( 'active_plugins', array());

if ( 
    in_array( 'woocommerce/woocommerce.php', $active_plugins )
    && in_array( 'order-tip-woo/order-tip-for-woocommerce.php', $active_plugins ) 
) {
    require_once( __DIR__ . '/inc/init.php' );
    // if( is_admin() ) {
    //     require_once( __DIR__ . '/admin/init.php' );
    // }
}

// require_once( __DIR__ . '/global/uninstall.php' );

// function woootip_deactivate_uninstall() {
//     woootip_uninstall();
//     flush_rewrite_rules();
// }
// register_uninstall_hook( __FILE__, 'woootip_deactivate_uninstall' );

add_action( 'before_woocommerce_init', function() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );
?>
