<?php
/**
 * Outputs the page's block content inside the site container. All content
 * (headings, contact form shortcode, address, social icons) is edited with
 * the block editor.
 *
 * @package CT_Custom
 */

get_header();
?>

<main id="main" class="site-main gutenberg-page">
	<div class="container entry-content">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();