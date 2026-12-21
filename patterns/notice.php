<?php
/**
 * Title: Notis
 * Slug: friskfonden/notice
 * Categories: friskfonden, text
 * Description: Ruta med grön vänsterkant för statusbesked.
 * Viewport Width: 1400
 * Keywords: notis, besked, status
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	notice(
		'Gåvor är ännu inte öppna på webbplatsen',
		p( 'Den här prototypen tar inte emot pengar. Bankgiro, Swish, organisationsnummer och eventuella andra betalningsuppgifter visas först när de har verifierats.' )
	),
	'',
	array( 'style' => array( 'spacing' => array( 'padding' => array( 'top' => 'var:preset|spacing|30', 'bottom' => 'var:preset|spacing|30' ) ) ) )
);
