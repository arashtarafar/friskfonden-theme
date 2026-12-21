<?php
/**
 * Title: Redaktionell sektion, två spalter
 * Slug: friskfonden/editorial
 * Categories: friskfonden, text
 * Description: Överrubrik och rubrik till vänster, text och länk till höger.
 * Viewport Width: 1400
 * Keywords: text, två spalter, ändamål
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	columns(
		array(
			eyebrow( 'Vårt ändamål' )
			. h( 'Vi vill förebygga sjukdom – inte bara behandla den.' ),
			p( 'Friskfonden har som huvudsakligt ändamål att främja vetenskaplig forskning inom förebyggande hälsa, utan vinstsyfte och med inriktning på allmännytta.' )
			. p( 'Vi vill stödja forskning, utveckling och kunskapsspridning som gör vetenskapliga resultat användbara i människors vardag.' )
			. link_p( 'Läs om Friskfonden', '/om-friskfonden/' ),
		),
		array( '45%', '55%' )
	)
);
