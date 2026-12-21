<?php
/**
 * Title: Ämnesrutnät
 * Slug: friskfonden/topics
 * Categories: friskfonden, text
 * Description: Rubrik, ingress och ämnen i ett rutnät med linje ovanför.
 * Viewport Width: 1400
 * Keywords: ämnen, rutnät, forskningsområden, principer
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		eyebrow( 'Tänkbara prioriteringar' )
		. h( 'Förstå vad som håller oss friska.' )
		. lead( 'Från kostens betydelse till samspelet mellan mikrobiom, immunförsvar och hjärna.' ),
		array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) )
	)
	. grid(
		topic( 'Kost, kostfibrer och mikrobiom', 'Hur råvaror, kostmönster och olika fibertyper påverkar mikroorganismerna i tarmen och samspelet med kroppen.' )
		. topic( 'Tarm, hjärna och välbefinnande', 'Hur nutrition och mikrobiella metaboliter kan hänga samman med fysisk och psykisk hälsa.' )
		. topic( 'Immunförsvar och barriärfunktioner', 'Forskning om slemhinnor, immunfunktion och kronisk låggradig inflammation.' )
		. topic( 'Metabol hälsa och åldrande', 'Hur kost och andra levnadsvanor kan bidra till förebyggande hälsa och fler friska år.' ),
		2,
		'18rem',
		array( 'style' => array( 'spacing' => array( 'blockGap' => '50px' ) ) )
	)
	. link_p( 'Mer om forskning och utveckling', '/forskning/' ),
	'section-wash'
);
