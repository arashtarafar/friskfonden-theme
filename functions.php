<?php
/**
 * Friskfonden child theme.
 *
 * A standalone block theme (no parent), so the editor offers only this
 * site's designs. The theme only holds what is specific to this client: tokens (theme.json),
 * patterns, template parts and a little CSS. Reusable behaviour lives in the
 * The Art: Set plugin (art-set).
 *
 * @package Friskfonden
 */

namespace Friskfonden;

defined( 'ABSPATH' ) || exit;

/**
 * Theme setup: editor styles and hiding what staff should not pick from.
 */
function setup(): void {
	add_editor_style( 'assets/css/theme.css' );

	// Core and remote (wordpress.org directory) patterns would mix foreign designs into the inserter.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup', 20 );

require_once __DIR__ . '/inc/markup.php';

add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Front-end stylesheet.
 */
function enqueue(): void {
	$path = get_theme_file_path( 'assets/css/theme.css' );
	wp_enqueue_style(
		'friskfonden',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		(string) filemtime( $path )
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue' );

/**
 * Pattern category for everything this theme ships.
 */
function register_pattern_categories(): void {
	register_block_pattern_category(
		'friskfonden',
		array(
			'label'       => 'Friskfonden',
			'description' => 'Sektioner för Friskfondens webbplats.',
		)
	);
	register_block_pattern_category(
		'friskfonden-pages',
		array(
			'label'       => 'Friskfonden: hela sidor',
			'description' => 'Färdiga sidor med innehåll från prototypen.',
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_categories', 9 );
