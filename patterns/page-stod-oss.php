<?php
/**
 * Title: Sida: Stöd oss
 * Slug: friskfonden/page-stod-oss
 * Categories: friskfonden-pages
 * Description: Tre sätt att ge, notis och vanliga frågor.
 * Viewport Width: 1400
 * Block Types: core/post-content
 * Post Types: page
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		eyebrow( 'Stöd oss' )
		. h( 'Ge fler människor fler friska år.', 1 )
		. lead( 'Genom att stödja framtida vetenskaplig forskning kan du bidra till ny kunskap om förebyggande hälsa.' ),
		array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) )
	),
	'section-wash'
);

include __DIR__ . '/giving-cards.php';
include __DIR__ . '/notice.php';
include __DIR__ . '/faq.php';
