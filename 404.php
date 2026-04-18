<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header(); ?>

<div class="content-wrapper">
	<section class="error-404">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Página não encontrada', 'base-theme' ); ?></h1>
		</header>

		<div class="page-content">
			<p><?php esc_html_e( 'O conteúdo que você procura não existe ou foi removido.', 'base-theme' ); ?></p>
			<?php get_search_form(); ?>
			<p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Voltar para a página inicial &rarr;', 'base-theme' ); ?>
				</a>
			</p>
		</div>
	</section>
</div>

<?php get_footer(); ?>