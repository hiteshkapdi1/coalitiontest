<?php
/**
 * The template for displaying comments
 *
 * Shows the list of comments for the current post and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package CT_Custom
 */

/*
 * If the post is password protected and the visitor has not entered
 * the password yet, do not show the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="section-title comments-title">
			<?php
			$ct_comment_count = (int) get_comments_number();
			/* translators: %s: number of comments. */
			printf( esc_html( _n( '%s Comment', '%s Comments', $ct_comment_count, 'ct-custom' ) ), esc_html( number_format_i18n( $ct_comment_count ) ) );
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 56,
			) );
			?>
		</ol><!-- .comment-list -->

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'ct-custom' ); ?></p>
			<?php
		endif;

	endif; // have_comments().

	comment_form( array(
		'title_reply_before' => '<h2 id="reply-title" class="section-title comment-reply-title">',
		'title_reply_after'  => '</h2>',
		'class_submit'       => 'submit ct-button',
		'label_submit'       => esc_html__( 'Post Comment', 'ct-custom' ),
	) );
	?>

</div><!-- #comments -->
