<?php
/**
 * Template part for displaying a single post.
 *
 * @package CT_Custom
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="page-heading entry-title">', '</h1>' ); ?>

		<ul class="entry-meta">
			<li class="entry-meta__date">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</li>
			<li class="entry-meta__author">
				<?php esc_html_e( 'By', 'ct-custom' ); ?>
				<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a>
			</li>
			<?php if ( has_category() ) : ?>
				<li class="entry-meta__cats"><?php the_category( ', ' ); ?></li>
			<?php endif; ?>
			<?php if ( comments_open() || get_comments_number() ) : ?>
				<li class="entry-meta__comments">
					<a href="#comments">
						<?php
						$ct_comment_count = (int) get_comments_number();
						/* translators: %s: number of comments. */
						printf( esc_html( _n( '%s Comment', '%s Comments', $ct_comment_count, 'ct-custom' ) ), esc_html( number_format_i18n( $ct_comment_count ) ) );
						?>
					</a>
				</li>
			<?php endif; ?>
		</ul><!-- .entry-meta -->
	</header><!-- .entry-header -->

	<?php ct_custom_post_thumbnail(); ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages( array(
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'ct-custom' ),
			'after'  => '</div>',
		) );
		?>
	</div><!-- .entry-content -->

	<?php if ( has_tag() || get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			the_tags( '<span class="tags-links"><span class="tags-links__label">' . esc_html__( 'Tags:', 'ct-custom' ) . '</span> ', ' ', '</span>' );

			edit_post_link( esc_html__( 'Edit post', 'ct-custom' ), '<span class="edit-link">', '</span>' );
			?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
