<?php
/**
 * Title: Kontaktämnen
 * Slug: friskfonden/contact-topics
 * Categories: friskfonden, text
 * Description: Rubrik och ämnen i en spalt.
 * Viewport Width: 1400
 * Keywords: kontakt, ämnen
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	h( 'Vad vill du prata med oss om?' )
	. topic( 'Forskning och samverkan', 'Forskningsidéer, pilotstudier, vetenskapliga samarbeten och kunskapsutbyte.' )
	. topic( 'Donationer och företagsstöd', 'Bidrag till allmännyttiga forskningssatsningar och långsiktig finansiering.' )
	. topic( 'Frågor om fonden', 'Ändamål, verksamhet, öppenhet och framtida insatser.' )
);
