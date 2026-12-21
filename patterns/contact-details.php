<?php
/**
 * Title: Kontaktuppgifter
 * Slug: friskfonden/contact-details
 * Categories: friskfonden, contact
 * Description: Stiftelsens namn, ort och kontaktvägar från Inställningar > Organisation. Används som synkat mönster.
 * Viewport Width: 1400
 * Keywords: kontakt, adress, e-post
 * Inserter: no
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo group(
	h( 'Kontakta Friskfonden' )
	. org_p( 'legal_name', 'Stiftelsen för förebyggande hälsa, forskning och utveckling' )
	. org_p( 'city', 'Umeå kommun, Sverige' )
	. org_p( 'email', 'E-post kompletteras' )
	. org_p( 'phone', 'Telefon kompletteras' ),
	array( 'layout' => array( 'type' => 'default' ) )
);
