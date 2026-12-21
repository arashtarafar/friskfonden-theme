<?php
/**
 * Title: Nedladdning
 * Slug: friskfonden/download
 * Categories: friskfonden, text
 * Description: Notis med knapp för att ladda ner ett dokument.
 * Viewport Width: 1400
 * Keywords: pdf, ladda ner, formulär
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		h( 'Testamentsformulär', 2, array( 'anchor' => 'testamentsformular' ) )
		. p( 'Här finns ett utskrivbart formulär för testamentsgåvor till Friskfonden. Dokumentet är ett utkast för juristgranskning och är inte avsett att undertecknas innan det godkänts och fondens organisationsnummer har fastställts.' )
		. buttons( array( array( 'Ladda ner testamentsformuläret (PDF)', '#' ) ) )
		. p( 'Två A4-sidor · Granskningsversion', '', array( 'fontSize' => 'small', 'className' => 'has-small-font-size' ) ),
		array( 'className' => 'is-style-notice', 'layout' => array( 'type' => 'default' ) )
	)
);
