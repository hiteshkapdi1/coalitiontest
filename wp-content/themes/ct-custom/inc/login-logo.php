<?php
/**
 * Login screen: show the site logo instead of the WordPress logo
 * and link it to the homepage.
 *
 * @package CT_Custom
 */

/**
 * Replace the WordPress logo with the logo from Theme Settings.
 * If no logo is set, the site name is shown as text.
 */
function ct_custom_login_logo() {
	$logo_id = (int) ct_custom_get_option( 'logo_id' );
	$logo    = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;

	if ( $logo ) {
		// Keep the image ratio, max 320px wide (the width of the login box).
		$width  = min( 320, (int) $logo[1] );
		$height = $logo[1] ? round( $width * $logo[2] / $logo[1] ) : 80;
		?>
		<style>
			#login h1 a,
			.login h1 a {
				width: <?php echo (int) $width; ?>px;
				height: <?php echo (int) $height; ?>px;
				max-width: 100%;
				background-image: url(<?php echo esc_url( $logo[0] ); ?>);
				background-size: contain;
				background-position: center;
				background-repeat: no-repeat;
			}
		</style>
		<?php
	} else {
		?>
		<style>
			#login h1 a,
			.login h1 a {
				width: auto;
				height: auto;
				background: none;
				text-indent: 0;
				font-size: 40px;
				font-weight: 700;
				line-height: 1.1;
				color: #333;
			}
		</style>
		<?php
	}
}
add_action( 'login_enqueue_scripts', 'ct_custom_login_logo' );

/**
 * Link the login logo to the homepage.
 *
 * @return string
 */
function ct_custom_login_logo_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'ct_custom_login_logo_url' );

/**
 * Use the site name as the logo link text.
 *
 * @return string
 */
function ct_custom_login_logo_text() {
	return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'ct_custom_login_logo_text' );
