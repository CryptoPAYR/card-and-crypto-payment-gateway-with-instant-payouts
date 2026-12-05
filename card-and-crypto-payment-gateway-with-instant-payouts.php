<?php
/**
 * Plugin Name:       Card and Crypto Payment Gateway with Instant Payouts
 * Plugin URI:        https://cryptopayr.com/docs-reseller#wordpress
 * Description:       Take card, Apple Pay, Google Pay and crypto payments in WooCommerce with no account and no approval. Every payment is paid out to your own wallet.
 * Version:           1.0.0
 * Author:            CryptoPayr
 * Author URI:        https://cryptopayr.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       card-and-crypto-payment-gateway-with-instant-payouts
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * WC tested up to:   11.3
 *
 * @package CCPGIP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CCPGIP_FILE', __FILE__ );
define( 'CCPGIP_VERSION', '1.0.0' );

require_once __DIR__ . '/includes/class-ccpgip-api.php';

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', CCPGIP_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', CCPGIP_FILE, true );
		}
	}
);

add_action( 'plugins_loaded', 'ccpgip_init', 11 );

/**
 * Load the gateway once WooCommerce is there.
 *
 * @return void
 */
function ccpgip_init() {
	if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
		return;
	}
	require_once __DIR__ . '/includes/class-ccpgip-gateway.php';
	add_filter( 'woocommerce_payment_gateways', 'ccpgip_register_gateway' );
}

/**
 * Add the gateway to WooCommerce.
 *
 * @param array $gateways Gateway class names.
 * @return array
 */
function ccpgip_register_gateway( $gateways ) {
	$gateways[] = 'CCPGIP_Gateway';
	return $gateways;
}

/**
 * The gateway instance WooCommerce made, or null.
 *
 * @return CCPGIP_Gateway|null
 */
function ccpgip_gateway() {
	if ( ! function_exists( 'WC' ) || ! class_exists( 'CCPGIP_Gateway' ) ) {
		return null;
	}
	$all = WC()->payment_gateways()->payment_gateways();
	return isset( $all['ccpgip_pay'] ) ? $all['ccpgip_pay'] : null;
}

add_action( 'woocommerce_blocks_loaded', 'ccpgip_blocks' );

/**
 * Register the payment method with the block-based checkout.
 *
 * @return void
 */
function ccpgip_blocks() {
	if ( ! class_exists( '\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' ) ) {
		return;
	}
	require_once __DIR__ . '/includes/class-ccpgip-blocks.php';
	add_action(
		'woocommerce_blocks_payment_method_type_registration',
		function ( $registry ) {
			$registry->register( new CCPGIP_Blocks() );
		}
	);
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'ccpgip_action_links' );

/**
 * "Settings" link on the Plugins screen.
 *
 * @param array $links Links.
 * @return array
 */
function ccpgip_action_links( $links ) {
	$url = admin_url( 'admin.php?page=wc-settings&tab=checkout&section=ccpgip_pay' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'card-and-crypto-payment-gateway-with-instant-payouts' ) . '</a>' );
	return $links;
}

/*
 * Backstop for payments whose confirmation never reached the store (a
 * firewall, a store on a private network): every 5 minutes, re-check the
 * store's unpaid orders of the last two days.
 */
add_filter( 'cron_schedules', 'ccpgip_cron_schedules' );

/**
 * A five-minute schedule.
 *
 * @param array $schedules Schedules.
 * @return array
 */
function ccpgip_cron_schedules( $schedules ) {
	if ( ! isset( $schedules['ccpgip_5min'] ) ) {
		$schedules['ccpgip_5min'] = array(
			'interval' => 300,
			'display'  => __( 'Every 5 minutes', 'card-and-crypto-payment-gateway-with-instant-payouts' ),
		);
	}
	return $schedules;
}

add_action( 'ccpgip_sync', 'ccpgip_run_sync' );

/**
 * Whether the store owner switched the payment method on.
 *
 * @return bool
 */
function ccpgip_enabled() {
	$settings = get_option( 'woocommerce_ccpgip_pay_settings', array() );
	return is_array( $settings ) && isset( $settings['enabled'] ) && 'yes' === $settings['enabled'];
}

/**
 * Re-check unpaid orders. Does nothing (and contacts nobody) unless the
 * payment method is switched on and set up.
 *
 * @return void
 */
function ccpgip_run_sync() {
	if ( ! ccpgip_enabled() ) {
		return;
	}
	$gateway = ccpgip_gateway();
	if ( $gateway && 'yes' === $gateway->enabled && $gateway->configured() ) {
		$gateway->sync_open_orders();
	}
}

add_action( 'init', 'ccpgip_schedule' );

/**
 * Run the re-check only while the payment method is switched on.
 *
 * @return void
 */
function ccpgip_schedule() {
	$next = wp_next_scheduled( 'ccpgip_sync' );
	if ( ! ccpgip_enabled() ) {
		if ( $next ) {
			wp_clear_scheduled_hook( 'ccpgip_sync' );
		}
		return;
	}
	if ( ! $next ) {
		wp_schedule_event( time() + 300, 'ccpgip_5min', 'ccpgip_sync' );
	}
}

register_deactivation_hook( __FILE__, 'ccpgip_deactivate' );

/**
 * Stop the re-check on deactivation.
 *
 * @return void
 */
function ccpgip_deactivate() {
	wp_clear_scheduled_hook( 'ccpgip_sync' );
}
