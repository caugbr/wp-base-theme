<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div class="content-wrapper">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<!-- 
				get_post_type() retorna 'post' para artigos padrão. 
				Se 'template-parts/content-post.php' não existir, 
				o WP carrega automaticamente 'template-parts/content.php' (fallback).
			-->
			<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
		<?php endwhile; ?>

		<?php the_posts_pagination( array(
			'prev_text' => __( '&larr; Anterior', 'base-theme' ),
			'next_text' => __( 'Próximo &rarr;', 'base-theme' ),
		) ); ?>

	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>

<?php get_footer(); ?>