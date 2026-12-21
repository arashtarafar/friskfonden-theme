<?php
/**
 * Block markup helpers for the theme's patterns.
 *
 * Patterns call these instead of repeating raw block markup, so every section
 * type is written (and kept valid) in one place. Each helper returns the
 * serialized block markup the editor expects.
 *
 * @package Friskfonden
 */

namespace Friskfonden\Markup;

defined( 'ABSPATH' ) || exit;

/**
 * Serialize one block: comment delimiters around inner HTML.
 *
 * @param string $name  Block name without the core/ prefix for core blocks.
 * @param array  $attrs Block attributes for the comment.
 * @param string $inner Inner HTML, or null for a self-closing block.
 */
function block( string $name, array $attrs = array(), ?string $inner = null ): string {
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
	if ( null === $inner ) {
		return "<!-- wp:{$name}{$json} /-->\n";
	}
	return "<!-- wp:{$name}{$json} -->\n{$inner}\n<!-- /wp:{$name} -->\n";
}

/** Build a class attribute value from a list, skipping empty entries. */
function classes( array $list ): string {
	return trim( implode( ' ', array_filter( $list ) ) );
}

/** Theme image URL. */
function img_url( string $file ): string {
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/** Paragraph. $html may contain inline markup (links, strong, em). */
function p( string $html, string $style = '', array $attrs = array() ): string {
	if ( $style ) {
		$attrs['className'] = 'is-style-' . $style;
	}
	$class = isset( $attrs['className'] ) ? ' class="' . esc_attr( $attrs['className'] ) . '"' : '';
	return block( 'paragraph', $attrs, "<p{$class}>{$html}</p>" );
}

function eyebrow( string $text ): string {
	return p( esc_html( $text ), 'eyebrow' );
}

function lead( string $html ): string {
	return p( $html, 'lead' );
}

/** Paragraph holding a single text link. */
function link_p( string $text, string $url ): string {
	return p( '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>' );
}

/** Heading. $html may contain inline markup. */
function h( string $html, int $level = 2, array $attrs = array() ): string {
	if ( 2 !== $level ) {
		$attrs = array( 'level' => $level ) + $attrs;
	}
	$class = classes( array( 'wp-block-heading', $attrs['className'] ?? '' ) );
	$id    = isset( $attrs['anchor'] ) ? ' id="' . esc_attr( $attrs['anchor'] ) . '"' : '';
	return block( 'heading', $attrs, "<h{$level}{$id} class=\"{$class}\">{$html}</h{$level}>" );
}

/**
 * Buttons row.
 *
 * @param array $buttons List of [ text, url, style ] where style is '', 'outline' or 'light'.
 */
function buttons( array $buttons ): string {
	$inner = '';
	foreach ( $buttons as $b ) {
		$style  = $b[2] ?? '';
		$attrs  = $style ? array( 'className' => 'is-style-' . $style ) : array();
		$class  = classes( array( 'wp-block-button', $style ? 'is-style-' . $style : '' ) );
		$inner .= block(
			'button',
			$attrs,
			'<div class="' . $class . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $b[1] ) . '">' . esc_html( $b[0] ) . '</a></div>'
		);
	}
	return block( 'buttons', array(), '<div class="wp-block-buttons">' . "\n" . $inner . '</div>' );
}

/** Image with a theme asset as source. */
function image( string $file, string $alt = '' ): string {
	return block( 'image', array(), '<figure class="wp-block-image"><img src="' . img_url( $file ) . '" alt="' . esc_attr( $alt ) . '"/></figure>' );
}

/**
 * Generic group.
 *
 * @param string $inner Inner blocks markup.
 * @param array  $attrs Group attributes (className, align, layout, style…).
 * @param string $tag   HTML tag.
 */
function group( string $inner, array $attrs = array(), string $tag = 'div' ): string {
	if ( 'div' !== $tag ) {
		$attrs = array( 'tagName' => $tag ) + $attrs;
	}
	if ( ! isset( $attrs['layout'] ) ) {
		$attrs['layout'] = array( 'type' => 'constrained' );
	}
	$class = classes(
		array(
			'wp-block-group',
			isset( $attrs['align'] ) ? 'align' . $attrs['align'] : '',
			$attrs['className'] ?? '',
		)
	);
	$style = '';
	if ( isset( $attrs['style']['spacing']['padding'] ) ) {
		$parts = array();
		foreach ( $attrs['style']['spacing']['padding'] as $side => $value ) {
			$parts[] = 'padding-' . $side . ':' . preset_css( $value );
		}
		$style = ' style="' . implode( ';', $parts ) . '"';
	}
	return block( 'group', $attrs, "<{$tag} class=\"{$class}\"{$style}>\n{$inner}</{$tag}>" );
}

/** Turn "var:preset|spacing|60" into the CSS custom property the editor writes. */
function preset_css( string $value ): string {
	if ( str_starts_with( $value, 'var:preset|' ) ) {
		$bits = explode( '|', substr( $value, 4 ) );
		return 'var(--wp--' . implode( '--', $bits ) . ')';
	}
	return $value;
}

/**
 * Full-width page section with vertical padding and an optional section style.
 *
 * @param string $inner Inner markup.
 * @param string $style Section style slug: section-wash, section-hero, section-green, section-dark or ''.
 */
function section( string $inner, string $style = '', array $extra = array() ): string {
	$attrs = array(
		'align' => 'full',
	);
	if ( $style ) {
		$attrs['className'] = 'is-style-' . $style;
	}
	$attrs['style']  = array(
		'spacing' => array(
			'padding' => array(
				'top'    => 'var:preset|spacing|60',
				'bottom' => 'var:preset|spacing|60',
			),
		),
	);
	// Sections align their content to the wide (1180px) container, like the prototype.
	$attrs['layout'] = array(
		'type'        => 'constrained',
		'contentSize' => '1180px',
	);
	return group( $inner, array_replace_recursive( $attrs, $extra ) );
}

/**
 * Wide columns.
 *
 * @param array $cols   Inner markup per column.
 * @param array $widths Optional flex-basis per column, e.g. [ '45%', '55%' ].
 */
function columns( array $cols, array $widths = array(), array $extra = array() ): string {
	$inner = '';
	foreach ( $cols as $i => $col ) {
		$w      = $widths[ $i ] ?? '';
		$attrs  = $w ? array( 'width' => $w ) : array();
		$style  = $w ? ' style="flex-basis:' . $w . '"' : '';
		$inner .= block( 'column', $attrs, '<div class="wp-block-column"' . $style . ">\n" . $col . '</div>' );
	}
	$attrs = array_replace_recursive( array( 'align' => 'wide' ), $extra );
	$class = classes(
		array(
			'wp-block-columns',
			'alignwide',
			isset( $attrs['verticalAlignment'] ) ? 'are-vertically-aligned-' . $attrs['verticalAlignment'] : '',
			$attrs['className'] ?? '',
		)
	);
	return block( 'columns', $attrs, '<div class="' . $class . "\">\n" . $inner . '</div>' );
}

/**
 * Responsive grid: a fixed column count that collapses below a minimum width.
 */
function grid( string $inner, int $count = 2, string $min = '18rem', array $extra = array() ): string {
	return group(
		$inner,
		array_replace_recursive(
			array(
				'align'  => 'wide',
				'layout' => array(
					'type'               => 'grid',
					'columnCount'        => $count,
					'minimumColumnWidth' => $min,
				),
			),
			$extra
		)
	);
}

/** Topic card: top rule, serif h3, short text. */
function topic( string $title, string $text ): string {
	return group(
		h( esc_html( $title ), 3 ) . p( esc_html( $text ) ),
		array(
			'className' => 'is-style-topic',
			'layout'    => array( 'type' => 'default' ),
		)
	);
}

/** Notice box: optional heading, then paragraphs (already serialized). */
function notice( string $title, string $inner ): string {
	$head = $title ? h( esc_html( $title ), 3 ) : '';
	return group(
		$head . $inner,
		array(
			'className' => 'is-style-notice',
			'layout'    => array( 'type' => 'default' ),
		)
	);
}

/**
 * FAQ accordion.
 *
 * @param array $items List of [ question, answer ].
 */
function accordion( array $items ): string {
	$inner = '';
	foreach ( $items as $qa ) {
		$heading = block(
			'accordion-heading',
			array(),
			'<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">' . esc_html( $qa[0] ) . '</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>'
		);
		$panel   = block(
			'accordion-panel',
			array(),
			'<div role="region" class="wp-block-accordion-panel">' . "\n" . p( esc_html( $qa[1] ) ) . '</div>'
		);
		$inner  .= block( 'accordion-item', array(), '<div class="wp-block-accordion-item">' . "\n" . $heading . $panel . '</div>' );
	}
	return block( 'accordion', array(), '<div role="group" class="wp-block-accordion">' . "\n" . $inner . '</div>' );
}

/**
 * Numbered steps: ordered list, bold title then text per item.
 *
 * @param array $steps List of [ title, text ].
 */
function steps( array $steps ): string {
	$inner = '';
	foreach ( $steps as $s ) {
		$inner .= block( 'list-item', array(), '<li><strong>' . esc_html( $s[0] ) . '</strong> ' . esc_html( $s[1] ) . '</li>' );
	}
	return block(
		'list',
		array(
			'ordered'   => true,
			'className' => 'is-style-steps',
		),
		'<ol class="wp-block-list is-style-steps">' . "\n" . $inner . '</ol>'
	);
}

/** Bulleted list from plain strings. */
function ul( array $items ): string {
	$inner = '';
	foreach ( $items as $item ) {
		$inner .= block( 'list-item', array(), '<li>' . $item . '</li>' );
	}
	return block( 'list', array(), "<ul class=\"wp-block-list\">\n{$inner}</ul>" );
}

/** Media & Text with a theme image. */
function media_text( string $file, string $alt, string $inner, string $position = 'left' ): string {
	$attrs = array( 'align' => 'wide' );
	$class = 'wp-block-media-text alignwide is-stacked-on-mobile';
	if ( 'right' === $position ) {
		$attrs = array(
			'align'         => 'wide',
			'mediaPosition' => 'right',
		);
		$class = 'wp-block-media-text alignwide has-media-on-the-right is-stacked-on-mobile';
	}
	$attrs['mediaType'] = 'image';
	return block(
		'media-text',
		$attrs,
		'<div class="' . $class . '"><figure class="wp-block-media-text__media"><img src="' . img_url( $file ) . '" alt="' . esc_attr( $alt ) . '"/></figure><div class="wp-block-media-text__content">' . "\n" . $inner . '</div></div>'
	);
}

/** Paragraph whose text comes from a Studio Kit organisation field, with fallback text. */
function org_p( string $key, string $fallback, string $class = '' ): string {
	$attrs = array(
		'metadata' => array(
			'bindings' => array(
				'content' => array(
					'source' => 'studio-kit/org',
					'args'   => array( 'key' => $key ),
				),
			),
		),
	);
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$cls = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return block( 'paragraph', $attrs, "<p{$cls}>" . esc_html( $fallback ) . '</p>' );
}
