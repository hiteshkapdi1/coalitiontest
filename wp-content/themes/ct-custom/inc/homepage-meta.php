<?php
/**
 * @package CT_Custom
 */

/**
 * @param int    $post_id Page ID.
 * @param string $key     Meta key.
 * @param string $default Fallback.
 * @return string
 */
function ct_custom_page_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, $key, true );
	return ( '' !== $value && false !== $value ) ? $value : $default;
}

/**
 * Register the meta box for Homepage template.
 *
 * @param WP_Post $post Current post.
 */
function ct_custom_homepage_metabox( $post ) {
	if ( 'homepage.php' !== get_page_template_slug( $post ) ) {
		return;
	}
	add_meta_box( 'ct-homepage-fields', __( 'Homepage Content', 'ct-custom' ), 'ct_custom_homepage_metabox_html', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'ct_custom_homepage_metabox' );

/**
 * Meta box fields.
 *
 * @param WP_Post $post Current post.
 */
function ct_custom_homepage_metabox_html( $post ) {
	wp_nonce_field( 'ct_custom_homepage_save', 'ct_custom_homepage_nonce' );

	$fields = array(
		'_ct_breadcrumb_mid' => array( __( 'Breadcrumb middle label', 'ct-custom' ), 'Who we are' ),
		'_ct_heading'        => array( __( 'Page heading (orange title)', 'ct-custom' ), get_the_title( $post ) ),
		'_ct_contact_title'  => array( __( 'Left box title', 'ct-custom' ), 'Contact us' ),
		'_ct_reach_title'    => array( __( 'Right box title', 'ct-custom' ), 'Reach us' ),
		'_ct_form_shortcode' => array( __( 'Contact Form 7 shortcode', 'ct-custom' ), '' ),
	);

	echo '<p class="description">' . esc_html__( 'The intro paragraph is the normal page content above. Address, phone, fax and social links come from Theme Settings.', 'ct-custom' ) . '</p>';
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $key => $field ) {
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" class="large-text" id="%1$s" name="%1$s" value="%3$s" placeholder="%4$s"></td></tr>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( get_post_meta( $post->ID, $key, true ) ),
			esc_attr( $field[1] )
		);
	}
	echo '</table>';
}

/**
 * Save the meta box.
 *
 * @param int $post_id Page ID.
 */
function ct_custom_homepage_save( $post_id ) {
	if ( ! isset( $_POST['ct_custom_homepage_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ct_custom_homepage_nonce'] ) ), 'ct_custom_homepage_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	foreach ( array( '_ct_breadcrumb_mid', '_ct_heading', '_ct_contact_title', '_ct_reach_title', '_ct_form_shortcode' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_page', 'ct_custom_homepage_save' );