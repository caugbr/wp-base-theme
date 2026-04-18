<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<section class="no-results">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Nada encontrado', 'base-theme' ); ?></h1>
	</header>
	<div class="page-content">
		<p><?php esc_html_e( 'Desculpe, mas nenhum conteúdo corresponde à sua busca ou seleção.', 'base-theme' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>