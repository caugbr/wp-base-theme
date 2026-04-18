<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Impede acesso direto ao arquivo
}

/**
 * Configuração inicial do tema.
 * Hook: after_setup_theme
 */
function base_theme_setup() {
	// Permite que o WP gerencie <title> automaticamente
	add_theme_support( 'title-tag' );

	// Habilita imagens destacadas nos posts/páginas
	add_theme_support( 'post-thumbnails' );

	// Adiciona links automáticos para RSS/Atom no <head>
	add_theme_support( 'automatic-feed-links' );

	// Usa marcação HTML5 em formulários, listas de comentários, etc.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Prepara o tema para tradução (domínio: base-theme)
	load_theme_textdomain( 'base-theme', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'base_theme_setup' );

/**
 * Carregamento de CSS e JS.
 * Hook: wp_enqueue_scripts
 */
function base_theme_assets() {
	// CSS principal de layout
	wp_enqueue_style(
		'base-theme-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		wp_get_theme()->get( 'Version' ) // Usa a versão do style.css automaticamente
	);

	// JS principal (carrega no footer)
	wp_enqueue_script(
		'base-theme-main',
		get_template_directory_uri() . '/assets/js/main.js',
		[],
		wp_get_theme()->get( 'Version' ),
		true // true = carrega antes de </body>
	);
}
add_action( 'wp_enqueue_scripts', 'base_theme_assets' );