<?php
/**
 * Template Name: Homepage
 *
 * The homepage template. The intro text is the page content; headings and the
 * contact form shortcode come from the "Homepage Content" meta box; address,
 * phone, fax and social links come from Theme Settings.
 *
 * @package CT_Custom
 */

get_header();

while ( have_posts() ) :
	the_post();

	$ct_id            = get_the_ID();
	$ct_breadcrumb    = ct_custom_page_meta( $ct_id, '_ct_breadcrumb_mid', 'Who we are' );
	$ct_heading       = ct_custom_page_meta( $ct_id, '_ct_heading', get_the_title() );
	$ct_contact_title = ct_custom_page_meta( $ct_id, '_ct_contact_title', 'Contact us' );
	$ct_reach_title   = ct_custom_page_meta( $ct_id, '_ct_reach_title', 'Reach us' );
	$ct_form          = ct_custom_page_meta( $ct_id, '_ct_form_shortcode', '' );

	$ct_address_lines = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) ct_custom_get_option( 'address' ) ) ) ) );
	$ct_name          = $ct_address_lines ? array_shift( $ct_address_lines ) : '';
	$ct_phone         = ct_custom_get_option( 'phone' );
	$ct_fax           = ct_custom_get_option( 'fax' );
	?>

	<main id="main" class="site-main homepage">
		<div class="container">

			<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ct-custom' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ct-custom' ); ?></a> /
				<span><?php echo esc_html( $ct_breadcrumb ); ?></span> /
				<span class="current"><?php echo esc_html( $ct_heading ); ?></span>
			</nav>

			<h1 class="page-heading"><?php echo esc_html( $ct_heading ); ?></h1>

			<div class="page-intro">
				<?php the_content(); ?>
			</div>

			<div class="contact-grid">

				<section class="contact-box">
					<h2 class="section-title"><?php echo esc_html( $ct_contact_title ); ?></h2>
					<div class="ct-form">
						<?php echo do_shortcode( $ct_form ); ?>
					</div>
				</section>

				<section class="reach-box">
					<h2 class="section-title"><?php echo esc_html( $ct_reach_title ); ?></h2>
					<div class="reach-details">
						<?php if ( $ct_name ) : ?>
							<strong class="reach-name"><?php echo esc_html( $ct_name ); ?></strong>
						<?php endif; ?>

						<?php if ( $ct_address_lines ) : ?>
							<p class="reach-address"><?php echo wp_kses( implode( '<br>', array_map( 'esc_html', $ct_address_lines ) ), array( 'br' => array() ) ); ?></p>
						<?php endif; ?>

						<?php if ( $ct_phone || $ct_fax ) : ?>
							<p class="reach-contact">
								<?php if ( $ct_phone ) : ?>
									<?php esc_html_e( 'Phone:', 'ct-custom' ); ?> <?php echo esc_html( $ct_phone ); ?><br>
								<?php endif; ?>
								<?php if ( $ct_fax ) : ?>
									<?php esc_html_e( 'Fax:', 'ct-custom' ); ?> <?php echo esc_html( $ct_fax ); ?>
								<?php endif; ?>
							</p>
						<?php endif; ?>
					</div>

					<?php
					$ct_links = array();
					foreach ( ct_custom_social_networks() as $ct_key => $ct_label ) {
						$ct_url = ct_custom_get_option( $ct_key );
						if ( $ct_url ) {
							$ct_links[ $ct_key ] = array( $ct_label, $ct_url );
						}
					}
					if ( $ct_links ) :
						?>
						<ul class="social-links">
							<?php foreach ( $ct_links as $ct_key => $ct_item ) : ?>
								<li>
									<a class="social-<?php echo esc_attr( $ct_key ); ?>" href="<?php echo esc_url( $ct_item[1] ); ?>" target="_blank" rel="noopener noreferrer">
										<?php echo ct_custom_social_icon( $ct_key ); ?>
										<span class="screen-reader-text"><?php echo esc_html( $ct_item[0] ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</section>

			</div><!-- .contact-grid -->

		</div><!-- .container -->
	</main><!-- #main -->

	<?php
endwhile;

get_footer();