<?php
/**
 * Remove the plugin's settings and cached data. Orders keep their notes and
 * payment references.
 *
 * @package CCPGIP
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'woocommerce_ccpgip_pay_settings' );
delete_transient( 'ccpgip_payout_pairs' );
wp_clear_scheduled_hook( 'ccpgip_sync' );
