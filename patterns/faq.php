<?php
/**
 * Title: Vanliga frågor
 * Slug: friskfonden/faq
 * Categories: friskfonden, text
 * Description: Rubrik och dragspel med frågor och svar.
 * Viewport Width: 1400
 * Keywords: faq, frågor, dragspel, accordion
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	h( 'Vanliga frågor' )
	. accordion(
		array(
			array( 'Vad ska en gåva användas till?', 'Till fondens allmännyttiga forskningsändamål och skäliga förvaltningskostnader enligt stadgarna och eventuella bindande gåvovillkor.' ),
			array( 'Kan ett företag stödja ett särskilt forskningsområde?', 'Fonden kan ta emot projektbidrag som ligger inom ändamålet. Styrelsen ansvarar för självständig prövning, avtal och uppföljning.' ),
			array( 'Hur redovisas resultaten?', 'Vetenskapliga resultat ska göras allmänt tillgängliga. En årlig verksamhetsberättelse ska beskriva projekt, anslag, samarbeten och viktiga resultat.' ),
		)
	)
);
