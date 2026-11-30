<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package CT_Custom
 */

get_header();

$ct_recent_posts = get_posts( array(
	'numberposts'         => 5,
	'ignore_sticky_posts' => true,
) );
?>

	<div class="container">
		<?php ct_custom_breadcrumb(); ?>

		<main id="main" class="site-main error-404 not-found">

			<section class="error-404__intro">
				<p class="error-404__code" aria-hidden="true">404</p>
				<h1 class="page-heading"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'ct-custom' ); ?></h1>
				<p class="page-intro"><?php esc_html_e( 'The page you are looking for might have been removed, had its name changed or is temporarily unavailable. Try a search or go back to the homepage.', 'ct-custom' ); ?></p>

				<div class="error-404__actions">
					<?php get_search_form(); ?>
					<a class="ct-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'ct-custom' ); ?></a>
				</div>
			</section>

			<div class="error-404__links">
				<?php if ( $ct_recent_posts ) : ?>
					<section class="error-404__col">
						<h2 class="section-title"><?php esc_html_e( 'Recent Posts', 'ct-custom' ); ?></h2>
						<ul class="link-list">
							<?php foreach ( $ct_recent_posts as $ct_recent_post ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $ct_recent_post ) ); ?>"><?php echo esc_html( get_the_title( $ct_recent_post ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<section class="error-404__col">
					<h2 class="section-title"><?php esc_html_e( 'Categories', 'ct-custom' ); ?></h2>
					<ul class="link-list">
						<?php
						wp_list_categories( array(
							'orderby'    => 'count',
							'order'      => 'DESC',
							'show_count' => true,
							'title_li'   => '',
							'number'     => 5,
						) );
						?>
					</ul>
				</section>
			</div><!-- .error-404__links -->

		</main><!-- #main -->
	</div><!-- .container -->

<?php
get_footer();
