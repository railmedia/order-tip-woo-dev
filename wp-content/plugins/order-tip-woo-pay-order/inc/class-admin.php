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

class Admin {

    protected $id;

    function __construct() {

        $this->id = 'order_tip_pay_order';

        add_filter( 'woocommerce_get_sections_order_tip', array( $this, 'settings_sections' ) );
		add_filter( 'woocommerce_get_settings_order_tip', array( $this, 'settings' ), 10, 2 );

        // add_filter( 'woocommerce_get_settings_pages', array( $this, 'admin_add_settings' ), 15 );
    }

    /**
	 * Extend base settings sections
	 * @since 1.0.0
	 * @return array
	 */
    function settings_sections( array $sections ): array {
        
        $sections['pay-order'] = esc_html__( 'Add-on - Pay order', 'order-tip-woo-pay-order' );

        return apply_filters( 'woocommerce_get_sections_' . $this->id, $sections );
    
    }

    function settings( array $settings, string $current_section ): array {

        switch( $current_section ) {

            case 'pay-order':

                $settings = apply_filters( 'wc_order_tip_pay_order_settings', array(

                    array(
                        'name' => esc_html__( 'Pay order', 'order-tip-woo-pay-order' ),
                        'type' => 'title',
                        'desc' => '',
                        'id'   => 'order_tip_pay_order_group',
                    ),

                    array(
                        'type'     => 'order_tip_pay_order_group',
                        'id'       => 'pay-order'
                    ),

                    array(
                        'name'     => esc_html__( 'Enabled on Pay order page', 'order-tip-woo-pay-order' ),
                        'type'     => 'select',
                        'desc'     => esc_html__( 'If checked, the tip form will appear on the pay order page. Please select its location from the dropdown below.', 'order-tip-woo-pay-order' ),
                        'desc_tip' => true,
                        'options'  => array(
                            'yes'  => esc_html__( 'Yes', 'order-tip-woo-pay-order' ),
                            'no'   => esc_html__( 'No', 'order-tip-woo-pay-order' )
                        ),
                        'label'    => esc_html__( 'Enable', 'order-tip-woo-pay-order' ),
                        'id'       => 'wc_order_tip_pay_order_enabled'
                    ),

                    array(
                        'name'     => esc_html__( 'Select position on the pay order page', 'order-tip-woo-pay-order' ),
                        'type'     => 'select',
                        'desc'     => esc_html__( 'Select the position on the cart page. Please make sure to enable the tip form using the dropdown above.', 'order-tip-woo-pay-order' ),
                        'desc_tip' => true,
                        'options'  => array(
                            'before_payment_form'  => esc_html__( 'Before payment form', 'order-tip-woo-pay-order' ),
                            'before_submit_button' => esc_html__( 'Before submit payment button', 'order-tip-woo-pay-order' ),
                            'after_submit_button'  => esc_html__( 'After submit payment button', 'order-tip-woo-pay-order' )
                        ),
                        'label'    => esc_html__( 'Enable', 'order-tip-woo-pay-order' ),
                        'id'       => 'wc_order_tip_pay_order_position'
                    ),

                    array(
                        'type' => 'sectionend',
                        'id'   => 'order_tip_pay_order_group'
                    ),

                ) );

            break;
        
        }

        /**
		 * Filter plugin Settings
		 *
		 * @since 1.0.0
		 * @param array $settings Array of the plugin settings
		 */
		return apply_filters( 'woocommerce_get_settings_' . $this->id, $settings, $current_section );
    
    }

}
?>