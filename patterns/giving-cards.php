<?php
/**
 * Title: Tre sätt att ge
 * Slug: friskfonden/giving-cards
 * Categories: friskfonden, call-to-action
 * Description: Tre kort med rubrik, text, notis och knapp. Det tredje är tonat.
 * Viewport Width: 1400
 * Keywords: kort, gåva, stöd, donation
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

$card = static function ( string $title, string $text, string $note, string $button, string $url, string $style = 'card' ): string {
	return group(
		h( esc_html( $title ) )
		. p( esc_html( $text ) )
		. p( '<em>' . esc_html( $note ) . '</em>', '', array( 'textColor' => 'muted', 'className' => 'has-muted-color has-text-color' ) )
		. buttons( array( array( $button, $url, 'outline' ) ) ),
		array( 'className' => 'is-style-' . $style, 'layout' => array( 'type' => 'default' ) )
	);
};

echo section(
	grid(
		$card( 'Ge en gåva', 'En gåva till Friskfonden ska bidra till forskning och kunskapsspridning inom stiftelsens ändamål.', 'Gåvoalternativ och betalningsuppgifter publiceras efter att de har fastställts.', 'Kontakta fonden', '/kontakt/' )
		. $card( 'Stöd som företag', 'Stöd långsiktig hälsoforskning eller bidra till tydligt avgränsade forskningssatsningar som främjar allmännyttan.', 'Samarbeten ska ske på transparenta villkor, med respekt för forskarnas oberoende.', 'Om företagsdialog', '/kontakt/' )
		. $card( 'Testamentera en gåva', 'Låt ditt engagemang för hälsa leva vidare och bidra till kommande generationers möjligheter till ett friskare liv.', 'Läs om hur en framtida testamentsgåva kan utformas.', 'Läs om testamentsgåvor', '/stod-oss/testamentera-en-gava/', 'card-tinted' ),
		3,
		'16rem',
		array( 'style' => array( 'spacing' => array( 'blockGap' => '24px' ) ) )
	)
);
