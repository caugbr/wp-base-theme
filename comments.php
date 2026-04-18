<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Se o post exigir senha, não mostra comentários
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			if ( '1' === $comment_count ) {
				esc_html_e( 'Um comentário', 'base-theme' );
			} else {
				printf(
					esc_html( _nx( '%1$s comentário', '%1$s comentários', $comment_count, 'comments title', 'base-theme' ) ),
					number_format_i18n( $comment_count )
				);
			}
			?>
		</h2>

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>

		<?php the_comments_navigation(); ?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Os comentários estão encerrados.', 'base-theme' ); ?></p>
	<?php endif; ?>

	<?php comment_form( array(
		'title_reply'        => __( 'Deixe um comentário', 'base-theme' ),
		'title_reply_to'     => __( 'Responder a %s', 'base-theme' ),
		'cancel_reply_link'  => __( 'Cancelar resposta', 'base-theme' ),
		'label_submit'       => __( 'Enviar comentário', 'base-theme' ),
		'comment_notes_after' => '',
	) ); ?>
</div>