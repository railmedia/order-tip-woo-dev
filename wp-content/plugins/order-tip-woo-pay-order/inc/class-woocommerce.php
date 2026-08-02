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

class WooCommerce {

    function __construct() {

        $settings = Service::get_settings();
        
        if( $settings['wc_order_tip_pay_order_enabled'] == 'yes' && $settings['wc_order_tip_pay_order_position'] ) {
            switch( $settings['wc_order_tip_pay_order_position'] ) {
                case 'before_payment_form':
                    add_action( 'woocommerce_pay_order_before_payment', array( 'WOO_Order_Tip_Service', 'tip_form' ) );
                break;
                case 'before_submit_button':
                    add_action( 'woocommerce_pay_order_before_submit', array( 'WOO_Order_Tip_Service', 'tip_form' ) );
                break;
                case 'after_submit_button':
                    add_action( 'woocommerce_pay_order_after_submit', array( 'WOO_Order_Tip_Service', 'tip_form' ) );
                break;
                case 'custom': default:
                break;
            }
        }

        add_action( 'wp_ajax_apply_tip_existing_order', array( $this, 'add_tip_to_existing_order' ) );
        add_action( 'wp_ajax_nopriv_apply_tip_existing_order', array( $this, 'add_tip_to_existing_order' ) );

        add_action( 'wp_ajax_remove_tip_existing_order', array( $this, 'remove_tip_existing_order' ) );
        add_action( 'wp_ajax_nopriv_remove_tip_existing_order', array( $this, 'remove_tip_existing_order' ) );

        add_action( 'before_order_tip_form', array( $this, 'add_subtotal_to_order_pay' ) );

        // add_action( 'woocommerce_after_pay_action', array( 'WOO_Order_Tip_Service', 'remove_tip_on_order_placed' ) );
        // add_action( 'woocommerce_before_pay_action', array( $this, 'test_after_pay' ) );

    }

    function add_subtotal_to_order_pay() {

        if( is_wc_endpoint_url( 'order-pay' ) ) {
            $order_id = get_query_var('order-pay');
            if( $order_id ) {
                $order = wc_get_order( $order_id );
                $subtotal = $order->get_subtotal();
            }
        }

    }

    function add_tip_to_existing_order() {

        check_ajax_referer( 'apply_order_tip_existing_order', 'security' );

        $session_tip = isset( $_SESSION['tip'] ) && $_SESSION['tip'] ? unserialize( $_SESSION['tip'] ) : array();

        $wc_session = WC()->session;
        if( ! $session_tip ) {
            $session_tip = $wc_session->get('tip');
        }

        $order_id = sanitize_text_field( $_POST['orderId'] );
        if( $order_id ) {
            $order = wc_get_order( $order_id );
            
            if( $order ) {
               
                $remove_tip = Service::perform_tip_removal( $order );

                $tip_data = \WOO_Order_Tip_Service::get_tip_data( $order );
                if( 
                    isset( $tip_data['tip_amount'] )
                    && ( 
                        ! isset( $session_tip['active_tip_amount'] ) 
                        || ( $tip_data['tip_amount'] != $session_tip['active_tip_amount'] )
                    ) 
                ) {
                    
                    $fee = new \stdClass();
                    $fee->name = $tip_data['tip_label'];
                    $fee->amount = $tip_data['tip_amount'] ? floatval( $tip_data['tip_amount'] ) : 0;
                    $fee->tax_class = 0;
                    $fee_id = $order->add_fee( $fee );

                    if( $fee_id ) {

                        $order_fees = $order->get_fees();
                        if( $order_fees ) {
                            foreach( $order_fees as $fee ) {
                                if( $fee_id === $fee->get_id() ) {
                                    $fee->update_meta_data( '_source', 'pay_order' );
                                }
                            }
                        }
                        $order->calculate_taxes();
                        $order->calculate_totals();
                        $order->save();

                        //Update session
                        $session_tip['active_tip_id'] = $fee_id;
                        $session_tip['active_tip_amount'] = floatval( $tip_data['tip_amount'] );

                        $_SESSION['tip'] = serialize( $session_tip );
                        $wc_session->set( 'tip', $session_tip );

                        // wc_get_template(
                        //     'checkout/form-pay.php',
                        //     array(
                        //         'order'              => $order,
                        //         'available_gateways' => WC()->payment_gateways->get_available_payment_gateways(),
                        //         'order_button_text'  => apply_filters( 'woocommerce_pay_order_button_text', __( 'Pay for order', 'woocommerce' ) )
                        //     )
                        // );

                    }
                    
                }
            }
        }

        wp_die();

    }

    function remove_tip_existing_order() {

        check_ajax_referer( 'remove_tip_existing_order', 'security' );

        $order_id = sanitize_text_field( $_POST['orderId'] );
        if( $order_id ) {
            $order = wc_get_order( $order_id );
            
            if( $order ) {
                $remove_tip = Service::perform_tip_removal( $order );
            }

        }

        wp_die();

    }

}
?>