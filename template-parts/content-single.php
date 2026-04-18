<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header>

	<div class="entry-meta">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
			<?php echo esc_html( get_the_date() ); ?>
		</time>
		<span class="byline">
			<?php esc_html_e( 'Por', 'base-theme' ); ?> <?php the_author_posts_link(); ?>
		</span>
	</div>

	<div class="entry-content">
		<?php the_content(); ?>
	</div>

	<footer class="entry-footer">
		<?php the_tags( '<span class="tags">', ', ', '</span>' ); ?>
	</footer>
</article>