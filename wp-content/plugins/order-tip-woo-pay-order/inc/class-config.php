<?php
/**
* @package Order Tip for WooCommerce - Pay order add-on
* @author  Adrian Emil Tudorache
* @license GPL-2.0+
* @link    https://www.tudorache.me/
*/

namespace OrderTipWoo\PayOrder;

if ( ! defined( 'ABSPATH' ) ) {
	header( 'Status: 403 Forbidden' );
	header( 'HTTP/1.1 403 Forbidden' );
	exit;
}

class Config {

    function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'scripts' ) );
    }

    function scripts() {

        $session_tip = isset( $_SESSION['tip'] ) && $_SESSION['tip'] ? unserialize( $_SESSION['tip'] ) : array();

        $wc_session = WC()->session;
        if( ! $session_tip ) {
            $session_tip = $wc_session->get('tip');
        }

        if( is_wc_endpoint_url( 'order-pay' ) ) {
        // wp_enqueue_script( 'woot-pay-order-js', WOOOTIPPYURL . 'assets/js/woo-order-tip-pay-order.js', array('jquery'), WOOTIPPYVER, true );
            wp_enqueue_script( 'woot-pay-order-js', WOOOTIPPYURL . 'assets/js/woo-order-tip-pay-order.js', array('jquery'), null, true );
            wp_localize_script( 'woot-pay-order-js', 'wootippy', array(
                'au' => admin_url( 'admin-ajax.php' ),
                'n3' => wp_create_nonce('apply_order_tip_existing_order'),
                'n4' => wp_create_nonce('remove_tip_existing_order'),
                'oid'  => is_wc_endpoint_url( 'order-pay' ) ? absint( get_query_var( 'order-pay' ) ) : 0,
                'stip' => $session_tip,
                // 'security' => wp_create_nonce( 'wootippy-nonce' ),
                // 'iop' => is_wc_endpoint_url( 'order-pay' ),
            ) );

        }
    }

}
?>