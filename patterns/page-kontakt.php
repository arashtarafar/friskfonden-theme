<?php
/**
 * Title: Sida: Kontakt
 * Slug: friskfonden/page-kontakt
 * Categories: friskfonden-pages
 * Description: Kontaktuppgifter och kontaktämnen.
 * Viewport Width: 1400
 * Block Types: core/post-content
 * Post Types: page
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		eyebrow( 'Kontakt' )
		. h( 'Låt oss prata om förebyggande hälsa.', 1 )
		. lead( 'För forskare, företag, organisationer och privatpersoner som vill veta mer om Friskfonden.' ),
		array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) )
	),
	'section-wash'
);

ob_start();
include __DIR__ . '/contact-details.php';
$details = ob_get_clean();

echo section(
	columns(
		array(
			$details
			. notice( 'Kontaktuppgifter kompletteras', p( 'Officiell e-postadress och telefonnummer har inte fastställts i underlaget för prototypen.' ) ),
			h( 'Vad vill du prata med oss om?' )
			. topic( 'Forskning och samverkan', 'Forskningsidéer, pilotstudier, vetenskapliga samarbeten och kunskapsutbyte.' )
			. topic( 'Donationer och företagsstöd', 'Bidrag till allmännyttiga forskningssatsningar och långsiktig finansiering.' )
			. topic( 'Frågor om fonden', 'Ändamål, verksamhet, öppenhet och framtida insatser.' )
			. p( 'Kontaktformulär aktiveras först när en verklig mottagare och hanteringen av personuppgifter har fastställts.', '', array( 'fontSize' => 'small', 'className' => 'has-small-font-size' ) ),
		),
		array( '50%', '50%' ),
		array( 'style' => array( 'spacing' => array( 'blockGap' => array( 'left' => '60px' ) ) ) )
	)
);
