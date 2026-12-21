<?php
/**
 * Title: Sida: Forskning
 * Slug: friskfonden/page-forskning
 * Categories: friskfonden-pages
 * Description: Forskningsområden, samverkan och kommande projekt.
 * Viewport Width: 1400
 * Block Types: core/post-content
 * Post Types: page
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		eyebrow( 'Forskning' )
		. h( 'Förebyggande hälsa börjar med kunskap.', 1 )
		. lead( 'Vi vill främja forskning som ökar förståelsen av vad som påverkar hälsa och risken för sjukdom.' ),
		array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) )
	),
	'section-wash'
);

echo section(
	group( h( 'Tänkbara forskningsområden' ) . lead( 'Inriktningar att diskutera och utvärdera. De innebär inte att projekt har beviljats finansiering.' ), array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) ) )
	. grid(
		topic( 'Kost, kostfibrer och mikrobiom', 'Hur råvaror, kostmönster och olika fibertyper påverkar mikroorganismerna i tarmen och samspelet med kroppen.' )
		. topic( 'Tarm, hjärna och välbefinnande', 'Hur nutrition och mikrobiella metaboliter kan hänga samman med fysisk och psykisk hälsa.' )
		. topic( 'Immunförsvar och barriärfunktioner', 'Forskning om slemhinnor, immunfunktion och kronisk låggradig inflammation.' )
		. topic( 'Metabol hälsa och åldrande', 'Hur kost och andra levnadsvanor kan bidra till förebyggande hälsa och fler friska år.' )
		. topic( 'Växtstruktur och fermentering', 'Möjliga studier av hur skonsam torkning, växtmatris och partikelstorlek påverkar fiberfunktion, fermentering och metabolitbildning.' )
		. topic( 'Individanpassad nutrition', 'Varför människor reagerar olika på kosten och hur mikrobiella och metabola mönster kan hjälpa oss att förstå skillnaderna.' ),
		2,
		'18rem',
		array( 'style' => array( 'spacing' => array( 'blockGap' => '50px' ) ) )
	)
);

echo section(
	columns(
		array(
			h( 'Från vetenskap till praktisk nytta' ),
			p( 'Friskfonden kan initiera och stödja forsknings-, pilot-, verifierings- och demonstrationsprojekt. Samverkan med forskningsmiljöer, organisationer och företag kan vara en del av arbetet när det främjar ändamålet.' )
			. p( 'Vi vill skapa förutsättningar för oberoende studier, dokumenterade resultat och kunskap som kommer allmänheten till del.' ),
		),
		array( '45%', '55%' )
	),
	'section-wash'
);

echo section(
	h( 'Forskningsprojekt och anslag' )
	. notice( 'Verksamheten är under uppbyggnad', p( 'Här kan beslutade forskningsprojekt, forskningsanslag och resultat publiceras när sådana finns. Inga beviljade projekt presenteras i denna granskningsversion.' ) )
	. link_p( 'Kontakt för forskningsdialog', '/kontakt/' )
);
