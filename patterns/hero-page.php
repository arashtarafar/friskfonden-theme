<?php
/**
 * Title: Hero, undersida
 * Slug: friskfonden/hero-page
 * Categories: friskfonden, banner
 * Description: Ljusgrönt band med överrubrik, H1 och ingress.
 * Viewport Width: 1400
 * Keywords: hero, rubrik, undersida
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		eyebrow( 'Om Friskfonden' )
		. h( 'Kunskap som leder till bättre hälsa.', 1 )
		. lead( 'En självständig, allmännyttigt inriktad stiftelse under bildande med säte i Umeå.' ),
		array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) )
	),
	'section-wash'
);
