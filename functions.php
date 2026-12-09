<?php
/**
 * Odonto Maré: configuração do tema.
 *
 * @package odonto-mare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carrega o CSS extra do tema no site e no editor.
 */
function odonto_mare_setup() {
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'assets/tema.css' );
}
add_action( 'after_setup_theme', 'odonto_mare_setup' );

function odonto_mare_estilos() {
	wp_enqueue_style(
		'odonto-mare',
		get_theme_file_uri( 'assets/tema.css' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'odonto_mare_estilos' );

/**
 * Registra a categoria de padrões do tema.
 */
function odonto_mare_categoria_padroes() {
	register_block_pattern_category(
		'odonto-mare',
		array( 'label' => __( 'Odonto Maré', 'odonto-mare' ) )
	);
}
add_action( 'init', 'odonto_mare_categoria_padroes' );
