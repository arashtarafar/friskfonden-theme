<?php
/**
 * Title: Sida: Hem
 * Slug: friskfonden/page-hem
 * Categories: friskfonden-pages
 * Description: Startsidan med alla sektioner.
 * Viewport Width: 1400
 * Block Types: core/post-content
 * Post Types: page
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

$paths = array( 'hero-home', 'editorial', 'topics' );
foreach ( $paths as $slug ) {
	include __DIR__ . '/' . $slug . '.php';
}

echo section(
	columns(
		array(
			eyebrow( 'Så bygger vi förtroende' ) . h( 'Oberoende forskning. Öppna resultat.' ),
			p( 'Vetenskaplig kvalitet och allmännytta ska styra vilka projekt fonden finansierar. Resultaten ska göras allmänt tillgängliga – även när de inte visar förväntad effekt.' )
			. link_p( 'Läs våra principer', '/om-friskfonden/#oberoende' ),
		),
		array( '45%', '55%' )
	)
);

include __DIR__ . '/feature-media.php';
include __DIR__ . '/callout.php';
