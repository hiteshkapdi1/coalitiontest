<?php
/**
 * The header for our theme
 *
 * Displays the <head> section, the top bar, the logo and the main navigation,
 * up to the opening of <div id="content">.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package CT_Custom
 */

$ct_phone = ct_custom_get_option( 'phone' );
$ct_logo  = (int) ct_custom_get_option( 'logo_id' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'ct-custom' ); ?></a>

	<div class="topbar">
		<div class="container">
			<div class="topbar__call">
				<?php if ( $ct_phone ) : ?>
					<span><?php esc_html_e( 'Call us now!', 'ct-custom' ); ?></span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $ct_phone ) ); ?>"><?php echo esc_html( $ct_phone ); ?></a>
				<?php endif; ?>
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'topbar',
					'container'      => 'nav',
					'container_class' => 'topbar-navigation',
					'container_aria_label' => esc_attr__( 'Account', 'ct-custom' ),
					'menu_class'     => 'topbar-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div><!-- .topbar -->

	<header id="masthead" class="site-header">
		<div class="container">
			<div class="site-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php
					if ( $ct_logo ) {
						echo wp_get_attachment_image( $ct_logo, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
					} else {
						echo 'YOUR<span>LOGO</span>';
					}
					?>
				</a>
			</div><!-- .site-logo -->

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'ct-custom' ); ?>">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
					<span class="menu-toggle__bars" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Primary Menu', 'ct-custom' ); ?></span>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav><!-- #site-navigation -->
		</div>
	</header><!-- #masthead -->

	<div id="content" class="site-content">