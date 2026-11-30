<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package CT_Custom
 */

get_header();

$ct_has_sidebar = is_active_sidebar( 'sidebar-1' );
?>

	<div class="container">
		<?php ct_custom_breadcrumb(); ?>

		<div class="content-layout<?php echo $ct_has_sidebar ? ' has-sidebar' : ''; ?>">
			<main id="main" class="site-main single-main">

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'single' );

				the_post_navigation( array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous post', 'ct-custom' ) . '</span><span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next post', 'ct-custom' ) . '</span><span class="nav-title">%title</span>',
				) );

				// If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;

			endwhile; // End of the loop.
			?>

			</main><!-- #main -->

			<?php get_sidebar(); ?>
		</div><!-- .content-layout -->
	</div><!-- .container -->

<?php
get_footer();
