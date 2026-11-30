<?php
/**
 * Theme Settings page (built without any plugin).
 *
 * Stores everything in one option: ct_custom_options.
 *
 * @package CT_Custom
 */

/**
 * Default values for every theme setting.
 *
 * @return array
 */
function ct_custom_default_options() {
	return array(
		'logo_id'   => 0,
		'phone'     => '',
		'address'   => '',
		'fax'       => '',
		'facebook'  => '',
		'twitter'   => '',
		'linkedin'  => '',
		'pinterest' => '',
	);
}

/**
 * Get a single theme setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function ct_custom_get_option( $key ) {
	$options = wp_parse_args( get_option( 'ct_custom_options', array() ), ct_custom_default_options() );
	return isset( $options[ $key ] ) ? $options[ $key ] : '';
}

/**
 * Social networks shown in the settings page and on the front end.
 *
 * @return array key => label
 */
function ct_custom_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'twitter'   => 'Twitter',
		'linkedin'  => 'LinkedIn',
		'pinterest' => 'Pinterest',
	);
}

/**
 * Inline SVG icon for a social network.
 *
 * @param string $network Network key.
 * @return string
 */
function ct_custom_social_icon( $network ) {
	$paths = array(
		'facebook'  => 'M14 8V6.5c0-.7.2-1 1.2-1H17V2.2C16.6 2.1 15.5 2 14.3 2 11.7 2 10 3.6 10 6.3V8H7v3.6h3V22h4V11.6h2.8L17.3 8H14z',
		'twitter'   => 'M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z',
		'linkedin'  => 'M4.98 3.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0zM.22 8.98h4.5V23.5H.22zM8.12 8.98h4.31v1.98h.06c.6-1.14 2.07-2.34 4.26-2.34 4.55 0 5.39 3 5.39 6.89v8H17.6v-7.09c0-1.69-.03-3.87-2.36-3.87-2.36 0-2.72 1.84-2.72 3.75v7.21H8.12z',
		'pinterest' => 'M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z',
	);

	if ( ! isset( $paths[ $network ] ) ) {
		return '';
	}

	return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $paths[ $network ] ) . '"/></svg>';
}

/**
 * Add the top-level admin menu item.
 */
function ct_custom_settings_menu() {
	add_menu_page(
		__( 'Theme Settings', 'ct-custom' ),
		__( 'Theme Settings', 'ct-custom' ),
		'manage_options',
		'ct-theme-settings',
		'ct_custom_settings_page',
		'dashicons-admin-generic',
		59
	);
}
add_action( 'admin_menu', 'ct_custom_settings_menu' );

/**
 * Register the option with the Settings API.
 */
function ct_custom_register_settings() {
	register_setting(
		'ct_custom_options_group',
		'ct_custom_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ct_custom_sanitize_options',
			'default'           => ct_custom_default_options(),
		)
	);
}
add_action( 'admin_init', 'ct_custom_register_settings' );

/**
 * Sanitize submitted settings.
 *
 * @param array $input Raw input.
 * @return array
 */
function ct_custom_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = ct_custom_default_options();

	$clean['logo_id'] = isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0;
	$clean['phone']   = isset( $input['phone'] ) ? sanitize_text_field( $input['phone'] ) : '';
	$clean['fax']     = isset( $input['fax'] ) ? sanitize_text_field( $input['fax'] ) : '';
	$clean['address'] = isset( $input['address'] ) ? sanitize_textarea_field( $input['address'] ) : '';

	foreach ( array_keys( ct_custom_social_networks() ) as $network ) {
		$clean[ $network ] = isset( $input[ $network ] ) ? esc_url_raw( trim( $input[ $network ] ) ) : '';
	}

	return $clean;
}

/**
 * Load the media uploader on the settings screen only.
 *
 * @param string $hook Current admin page hook.
 */
function ct_custom_settings_assets( $hook ) {
	if ( 'toplevel_page_ct-theme-settings' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'ct-custom-admin-settings', get_template_directory_uri() . '/js/admin-settings.js', array( 'jquery' ), '1.1.0', true );
}
add_action( 'admin_enqueue_scripts', 'ct_custom_settings_assets' );

/**
 * Render the settings page.
 */
function ct_custom_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$logo_id  = (int) ct_custom_get_option( 'logo_id' );
	$logo_src = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Settings', 'ct-custom' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'ct_custom_options_group' ); ?>
			<h2 class="title"><?php esc_html_e( 'Branding', 'ct-custom' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Logo', 'ct-custom' ); ?></th>
					<td>
						<div id="ct-logo-preview"><?php if ( $logo_src ) : ?><img src="<?php echo esc_url( $logo_src ); ?>" style="max-width:250px;height:auto;display:block;margin-bottom:10px" alt=""><?php endif; ?></div>
						<input type="hidden" id="ct-logo-id" name="ct_custom_options[logo_id]" value="<?php echo esc_attr( $logo_id ); ?>">
						<button type="button" class="button" id="ct-logo-select"><?php esc_html_e( 'Select / Upload Logo', 'ct-custom' ); ?></button>
						<button type="button" class="button" id="ct-logo-remove" <?php echo $logo_id ? '' : 'style="display:none"'; ?>><?php esc_html_e( 'Remove', 'ct-custom' ); ?></button>
						<p class="description"><?php esc_html_e( 'Shown in the site header. A text placeholder is used until a logo is set.', 'ct-custom' ); ?></p>
					</td>
				</tr>
			</table>

			<h2 class="title"><?php esc_html_e( 'Contact Information', 'ct-custom' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="ct-phone"><?php esc_html_e( 'Phone Number', 'ct-custom' ); ?></label></th>
					<td><input type="text" id="ct-phone" class="regular-text" name="ct_custom_options[phone]" value="<?php echo esc_attr( ct_custom_get_option( 'phone' ) ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="ct-address"><?php esc_html_e( 'Address Information', 'ct-custom' ); ?></label></th>
					<td>
						<textarea id="ct-address" class="large-text" rows="4" name="ct_custom_options[address]"><?php echo esc_textarea( ct_custom_get_option( 'address' ) ); ?></textarea>
						<p class="description"><?php esc_html_e( 'One line per row. The first line is displayed as the heading of the Reach Us box.', 'ct-custom' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ct-fax"><?php esc_html_e( 'Fax Number', 'ct-custom' ); ?></label></th>
					<td><input type="text" id="ct-fax" class="regular-text" name="ct_custom_options[fax]" value="<?php echo esc_attr( ct_custom_get_option( 'fax' ) ); ?>"></td>
				</tr>
			</table>

			<h2 class="title"><?php esc_html_e( 'Social Media Links', 'ct-custom' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php foreach ( ct_custom_social_networks() as $key => $label ) : ?>
					<tr>
						<th scope="row"><label for="ct-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td><input type="url" id="ct-<?php echo esc_attr( $key ); ?>" class="regular-text code" placeholder="https://" name="ct_custom_options[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( ct_custom_get_option( $key ) ); ?>"></td>
					</tr>
				<?php endforeach; ?>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}