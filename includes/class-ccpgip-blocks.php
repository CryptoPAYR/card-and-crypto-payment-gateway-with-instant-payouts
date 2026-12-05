<?php
/**
 * Block-based checkout support.
 *
 * @package CCPGIP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

/**
 * Registers the payment method with the Cart and Checkout blocks.
 */
final class CCPGIP_Blocks extends AbstractPaymentMethodType {

	/**
	 * Payment method id (the gateway id).
	 *
	 * @var string
	 */
	protected $name = 'ccpgip_pay';

	/**
	 * Load the gateway settings.
	 *
	 * @return void
	 */
	public function initialize() {
		$this->settings = get_option( 'woocommerce_ccpgip_pay_settings', array() );
	}

	/**
	 * Shown when the gateway itself would be offered.
	 *
	 * @return bool
	 */
	public function is_active() {
		$gateway = ccpgip_gateway();
		return $gateway ? $gateway->is_available() : false;
	}

	/**
	 * Script for the block checkout.
	 *
	 * @return string[]
	 */
	public function get_payment_method_script_handles() {
		wp_register_script(
			'ccpgip-blocks',
			plugins_url( 'assets/blocks.js', CCPGIP_FILE ),
			array( 'wc-blocks-registry', 'wp-element', 'wp-html-entities', 'wc-settings' ),
			CCPGIP_VERSION,
			true
		);
		return array( 'ccpgip-blocks' );
	}

	/**
	 * Data for the block checkout.
	 *
	 * @return array
	 */
	public function get_payment_method_data() {
		return array(
			'name'        => 'ccpgip_pay',
			'title'       => isset( $this->settings['title'] ) ? $this->settings['title'] : __( 'Card or crypto', 'card-and-crypto-payment-gateway-with-instant-payouts' ),
			'description' => isset( $this->settings['description'] ) ? $this->settings['description'] : __( 'Pay by card, Apple Pay, Google Pay or crypto. You\'ll be taken to a secure payment page.', 'card-and-crypto-payment-gateway-with-instant-payouts' ),
			'icon'        => plugins_url( 'assets/icon.svg', CCPGIP_FILE ),
			'supports'    => array( 'products' ),
		);
	}
}
