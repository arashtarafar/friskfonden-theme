<?php
/**
 * Title: Hero, startsida
 * Slug: friskfonden/hero-home
 * Categories: friskfonden, banner
 * Description: Tvåspaltig hero med rubrik, ingress, två knappar och bild.
 * Viewport Width: 1400
 * Keywords: hero, start, ingress
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	columns(
		array(
			h( 'Forskning för ett <em class="has-primary-color has-text-color">friskare liv.</em>', 1 )
			. lead( 'Hur kan vi bevara hälsan och förebygga sjukdom? Friskfonden vill bidra till den kunskap som ger fler människor förutsättningar för ett långt och hälsosamt liv.' )
			. buttons( array( array( 'Stöd forskningen', '/stod-oss/' ), array( 'Upptäck forskningsområdena', '/forskning/', 'outline' ) ) ),
			image( 'placeholder.svg', 'Sommaräng med björkskog' ),
		),
		array( '55%', '45%' ),
		array( 'verticalAlignment' => 'center' )
	),
	'section-hero',
	array( 'style' => array( 'spacing' => array( 'padding' => array( 'top' => 'var:preset|spacing|50', 'bottom' => 'var:preset|spacing|50' ) ) ) )
);
