<?php
/**
 * Title: Bild och text
 * Slug: friskfonden/feature-media
 * Categories: friskfonden, media
 * Description: Bild till vänster, text och knapp till höger, på ljusgrön yta.
 * Viewport Width: 1400
 * Keywords: bild, text, testamente, media
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	media_text(
		'placeholder.svg',
		'Äldre kvinna som skriver ett brev vid ett fönster',
		eyebrow( 'Testamentsgåvor' )
		. h( 'Låt ditt engagemang leva vidare.' )
		. p( 'Genom en testamentsgåva kan du bidra till vetenskaplig forskning och bättre förutsättningar för hälsa hos kommande generationer.' )
		. buttons( array( array( 'Läs mer om testamentsgåvor', '/stod-oss/testamentera-en-gava/' ) ) )
	),
	'section-wash'
);
