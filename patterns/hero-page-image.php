<?php
/**
 * Title: Hero med bild, undersida
 * Slug: friskfonden/hero-page-image
 * Categories: friskfonden, banner
 * Description: Undersidans hero med bild till höger.
 * Viewport Width: 1400
 * Keywords: hero, bild, testamente
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	columns(
		array(
			eyebrow( 'Stöd oss / Testamentsgåvor' )
			. h( 'Låt ditt engagemang leva vidare.', 1 )
			. lead( 'Din gåva kan bidra till ett friskare liv för kommande generationer.' )
			. p( 'Genom att testamentera en gåva till Friskfonden kan du bidra till vetenskaplig forskning om hur vi bevarar hälsan och förebygger sjukdom.' ),
			image( 'placeholder.svg', 'Äldre kvinna som skriver ett brev vid ett fönster' ),
		),
		array( '55%', '45%' ),
		array( 'verticalAlignment' => 'center' )
	),
	'section-wash'
);
