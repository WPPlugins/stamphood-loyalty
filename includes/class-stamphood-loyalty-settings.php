<?php
/**
 * Settings page: WooCommerce → StampHood.
 *
 * @package StampHood_Loyalty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class StampHood_Loyalty_Settings {

	const OPTION = 'stamphood_loyalty_settings';

	public static function defaults() {
		return array(
			'shop_slug'       => '',
			'show_notice'     => 'yes',
			'notice_text'     => '',
			'show_card_link'  => 'yes',
		);
	}

	public static function get( $key ) {
		$opts = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		return isset( $opts[ $key ] ) ? $opts[ $key ] : '';
	}

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function menu() {
		add_submenu_page(
			'woocommerce',
			__( 'StampHood Loyalty', 'stamphood-loyalty' ),
			__( 'StampHood', 'stamphood-loyalty' ),
			'manage_woocommerce',
			'stamphood-loyalty',
			array( __CLASS__, 'render' )
		);
	}

	public static function register() {
		register_setting(
			'stamphood_loyalty',
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);
	}

	public static function sanitize( $input ) {
		$input = (array) $input;
		$out   = self::defaults();
		$out['shop_slug']      = isset( $input['shop_slug'] ) ? sanitize_title( wp_unslash( $input['shop_slug'] ) ) : '';
		$out['show_notice']    = ( isset( $input['show_notice'] ) && 'yes' === $input['show_notice'] ) ? 'yes' : 'no';
		$out['notice_text']    = isset( $input['notice_text'] ) ? sanitize_textarea_field( wp_unslash( $input['notice_text'] ) ) : '';
		$out['show_card_link'] = ( isset( $input['show_card_link'] ) && 'yes' === $input['show_card_link'] ) ? 'yes' : 'no';
		if ( $out['show_card_link'] !== self::get( 'show_card_link' ) ) {
			// The My Account endpoint changes, so refresh permalinks once.
			add_action( 'shutdown', 'flush_rewrite_rules' );
		}
		return $out;
	}

	public static function default_notice() {
		/* translators: %s: store name. */
		return sprintf( __( 'As a customer of %s you automatically collect loyalty points on your purchases, in the shop and online. You can opt out at any time via the link in the email.', 'stamphood-loyalty' ), get_bloginfo( 'name' ) );
	}

	public static function render() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$site     = home_url();
		$connect  = STAMPHOOD_LOYALTY_SERVICE . '/panel/installningar';
		$register = STAMPHOOD_LOYALTY_SERVICE . '/registrera';
		$opts     = wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'StampHood Loyalty', 'stamphood-loyalty' ); ?></h1>
			<p><?php esc_html_e( 'Give your customers one digital loyalty card – stamps or points – that works both in your physical shop and in this online store, saved in Apple Wallet or Google Wallet. No app for your customers to download.', 'stamphood-loyalty' ); ?></p>

			<h2><?php esc_html_e( 'Get started in 3 steps', 'stamphood-loyalty' ); ?></h2>
			<ol>
				<li>
					<?php esc_html_e( 'Create your StampHood account and choose your reward (for example “every 10th purchase free” or points).', 'stamphood-loyalty' ); ?>
					<a class="button" href="<?php echo esc_url( $register ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Create account', 'stamphood-loyalty' ); ?></a>
				</li>
				<li>
					<?php esc_html_e( 'Connect this store: in your StampHood dashboard, open Settings → Online store, choose WooCommerce and enter this address:', 'stamphood-loyalty' ); ?>
					<code><?php echo esc_html( $site ); ?></code>
					<a class="button button-primary" href="<?php echo esc_url( $connect ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open StampHood settings', 'stamphood-loyalty' ); ?></a>
					<br /><span class="description"><?php esc_html_e( 'WooCommerce then asks you to approve the connection. After that, StampHood gives points automatically when an order is completed.', 'stamphood-loyalty' ); ?></span>
				</li>
				<li><?php esc_html_e( 'Enter your shop ID below and choose what your customers see.', 'stamphood-loyalty' ); ?></li>
			</ol>

			<form method="post" action="options.php">
				<?php settings_fields( 'stamphood_loyalty' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="sh_slug"><?php esc_html_e( 'Shop ID', 'stamphood-loyalty' ); ?></label></th>
						<td>
							<input id="sh_slug" type="text" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[shop_slug]" value="<?php echo esc_attr( $opts['shop_slug'] ); ?>" />
							<p class="description"><?php esc_html_e( 'Shown in your StampHood dashboard under Settings. Used for the “My loyalty card” link.', 'stamphood-loyalty' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Checkout information', 'stamphood-loyalty' ); ?></th>
						<td>
							<label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[show_notice]" value="yes" <?php checked( 'yes', $opts['show_notice'] ); ?> /> <?php esc_html_e( 'Tell customers at checkout that they collect loyalty points', 'stamphood-loyalty' ); ?></label>
							<p class="description"><?php esc_html_e( 'Recommended: customers who order are added to your loyalty programme automatically, so they should be informed.', 'stamphood-loyalty' ); ?></p>
							<textarea name="<?php echo esc_attr( self::OPTION ); ?>[notice_text]" rows="3" class="large-text" placeholder="<?php echo esc_attr( self::default_notice() ); ?>"><?php echo esc_textarea( $opts['notice_text'] ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'My Account', 'stamphood-loyalty' ); ?></th>
						<td>
							<label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[show_card_link]" value="yes" <?php checked( 'yes', $opts['show_card_link'] ); ?> /> <?php esc_html_e( 'Add a “My loyalty card” page to the customer’s account', 'stamphood-loyalty' ); ?></label>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<p><small>
				<?php
				printf(
					/* translators: 1: terms link, 2: privacy link. */
					esc_html__( 'This plugin connects your store to the StampHood service (operated by Swetual AB). See the %1$s and %2$s.', 'stamphood-loyalty' ),
					'<a href="' . esc_url( STAMPHOOD_LOYALTY_SERVICE . '/stamphood/terms/' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Terms', 'stamphood-loyalty' ) . '</a>',
					'<a href="' . esc_url( STAMPHOOD_LOYALTY_SERVICE . '/stamphood/privacy/' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Privacy Policy', 'stamphood-loyalty' ) . '</a>'
				);
				?>
			</small></p>
		</div>
		<?php
	}
}
