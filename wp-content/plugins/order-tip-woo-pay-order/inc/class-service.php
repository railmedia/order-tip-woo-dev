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

class Service {

    public static function get_settings(): array {

        $settings = array(
            'wc_order_tip_pay_order_enabled',
            'wc_order_tip_pay_order_position'
        );

        foreach( $settings as $slug ) {
            $settings[ $slug ] = get_option( $slug );
        }

        return $settings;

    }

    public static function perform_tip_removal( \WC_Order $order ) {

        $removed = false;
                
        $order_fees = $order->get_fees();
        
        if( $order_fees ) {
            foreach( $order_fees as $i => $fee ) {
                $source = $fee->get_meta( '_source' );
                if( $source && 'pay_order' === $source ) {
                    $order->remove_item( $fee->get_id() );
                    if( ! $removed ) {
                        $removed = true;
                    }
                }
            }
        }

        if( $removed ) {
            $order->calculate_taxes();
            $order->calculate_totals();
            $order->save();
        }

        return $removed;

    }

}
?>