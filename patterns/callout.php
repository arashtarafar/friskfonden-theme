<?php
/**
 * Title: Grönt uppmaningsband
 * Slug: friskfonden/callout
 * Categories: friskfonden, call-to-action
 * Description: Grönt band med rubrik, text och ljus knapp. Finns också som synkat mönster med åsidosättningar.
 * Viewport Width: 1400
 * Keywords: uppmaning, cta, stöd
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	h( 'Ge fler människor fler friska år.' )
	. p( 'Tillsammans kan privatpersoner, företag och organisationer bidra till framtidens hälsoforskning.' )
	. buttons( array( array( 'Så kan du bidra', '/stod-oss/' ) ) ),
	'section-green'
);
