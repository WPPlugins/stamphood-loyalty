<?php
/**
 * Removes the plugin's settings when it is deleted.
 *
 * @package StampHood_Loyalty
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'stamphood_loyalty_settings' );
