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

/**
 * Set includes
 */
$files = array(
	// 'plugin/cron.php'		  => array(),
	'class-config.php'		  => array( 'OrderTipWoo\PayOrder\Config' ),
	'class-service.php'		  => array(),
	// 'class-courses.php'		  => array(),
	// 'class-rest-admin.php'	  => array( 'PS_Courses\REST_Admin' ),
	// 'class-rest-front.php'	  => array( 'PS_Courses\REST_Front' ),
	'class-admin.php'		  => array( 'OrderTipWoo\PayOrder\Admin' ),
	'class-woocommerce.php'	  => array( 'OrderTipWoo\PayOrder\WooCommerce' ),
	// 'class-gravityforms.php'  => array( 'PS_Courses\GravityForms' ),
	// 'class-shortcodes.php'	  => array( 'PS_Courses\Shortcodes' ),
);

/**
 * Include files
 */
foreach( $files as $file => $classes ) {

    require_once( __DIR__ . '/' . $file );
    if( $classes ) {
        foreach( $classes as $class ) {
            new $class;
        }
    }

}
?>
