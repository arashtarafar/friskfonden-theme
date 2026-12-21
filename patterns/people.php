<?php
/**
 * Title: Stiftare och styrelse
 * Slug: friskfonden/people
 * Categories: friskfonden, team
 * Description: Tre grupper med rubrik och namnlista.
 * Viewport Width: 1400
 * Keywords: styrelse, stiftare, personer
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

$people = static function ( string $title, array $names ): string {
	return group( h( esc_html( $title ), 3 ) . ul( array_map( 'esc_html', $names ) ), array( 'layout' => array( 'type' => 'default' ) ) );
};

echo section(
	h( 'Stiftare och föreslagen första styrelse' )
	. p( 'Enligt stiftelseförordnandet. Information för granskning inför registrering.', '', array( 'textColor' => 'muted', 'className' => 'has-muted-color has-text-color' ) )
	. grid(
		$people( 'Stiftare', array( 'Tore Sahlin', 'Karin Sahlin' ) )
		. $people( 'Första styrelse', array( 'Tore Sahlin', 'Peter Assarsson', 'Stefan Lundgren' ) )
		. $people( 'Revisor enligt förordnandet', array( 'Lena Blom Vallin' ) ),
		3,
		'14rem'
	)
);
