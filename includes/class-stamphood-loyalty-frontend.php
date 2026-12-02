<?php
/**
 * Storefront: checkout information and the "My loyalty card" account page.
 *
 * @package StampHood_Loyalty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class StampHood_Loyalty_Frontend {

	const ENDPOINT = 'loyalty-card';

	public static function init() {
		if ( 'yes' === StampHood_Loyalty_Settings::get( 'show_notice' ) ) {
			add_action( 'woocommerce_review_order_before_submit', array( __CLASS__, 'print_notice' ) );
			add_filter( 'render_block_woocommerce/checkout-actions-block', array( __CLASS__, 'prepend_notice' ) );
		}
		if ( 'yes' === StampHood_Loyalty_Settings::get( 'show_card_link' ) ) {
			add_action( 'init', array( __CLASS__, 'add_endpoint' ) );
			add_filter( 'woocommerce_get_query_vars', array( __CLASS__, 'query_vars' ) );
			add_filter( 'woocommerce_account_menu_items', array( __CLASS__, 'menu_item' ) );
			add_action( 'woocommerce_account_' . self::ENDPOINT . '_endpoint', array( __CLASS__, 'card_page' ) );
		}
	}

	public static function notice_html() {
		$text = StampHood_Loyalty_Settings::get( 'notice_text' );
		if ( '' === trim( $text ) ) {
			$text = StampHood_Loyalty_Settings::default_notice();
		}
		return '<p class="stamphood-loyalty-notice" style="font-size:13px;line-height:1.45;margin:10px 0;padding:10px 12px;background:#F1F7F3;border-radius:8px">🎁 ' . esc_html( $text ) . '</p>';
	}

	public static function print_notice() {
		echo wp_kses_post( self::notice_html() );
	}

	public static function prepend_notice( $content ) {
		return wp_kses_post( self::notice_html() ) . $content;
	}

	public static function add_endpoint() {
		add_rewrite_endpoint( self::ENDPOINT, EP_ROOT | EP_PAGES );
	}

	public static function query_vars( $vars ) {
		$vars[ self::ENDPOINT ] = self::ENDPOINT;
		return $vars;
	}

	public static function menu_item( $items ) {
		$new = array();
		foreach ( $items as $key => $label ) {
			if ( 'customer-logout' === $key ) {
				$new[ self::ENDPOINT ] = __( 'My loyalty card', 'stamphood-loyalty' );
			}
			$new[ $key ] = $label;
		}
		if ( ! isset( $new[ self::ENDPOINT ] ) ) {
			$new[ self::ENDPOINT ] = __( 'My loyalty card', 'stamphood-loyalty' );
		}
		return $new;
	}

	public static function card_url() {
		$slug = StampHood_Loyalty_Settings::get( 'shop_slug' );
		if ( '' !== $slug ) {
			return STAMPHOOD_LOYALTY_SERVICE . '/b/' . rawurlencode( $slug );
		}
		return STAMPHOOD_LOYALTY_SERVICE . '/mina-kort';
	}

	public static function card_page() {
		echo '<h3>' . esc_html__( 'My loyalty card', 'stamphood-loyalty' ) . '</h3>';
		echo '<p>' . esc_html__( 'Your stamps and points are saved on your digital loyalty card. Open it to see your balance and add it to Apple Wallet or Google Wallet. Use the same card in our physical shop.', 'stamphood-loyalty' ) . '</p>';
		echo '<p><a class="button" href="' . esc_url( self::card_url() ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Open my loyalty card', 'stamphood-loyalty' ) . '</a></p>';
	}
}
