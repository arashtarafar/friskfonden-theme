<?php
/**
 * Title: Sida: Om Friskfonden
 * Slug: friskfonden/page-om
 * Categories: friskfonden-pages
 * Description: Ändamål, principer, stiftare och stadgar.
 * Viewport Width: 1400
 * Block Types: core/post-content
 * Post Types: page
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	group(
		eyebrow( 'Om Friskfonden' )
		. h( 'Kunskap som leder till bättre hälsa.', 1 )
		. lead( 'En självständig, allmännyttigt inriktad stiftelse under bildande med säte i Umeå.' ),
		array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) )
	),
	'section-wash'
);

echo section(
	columns(
		array(
			eyebrow( 'Vårt ändamål' ) . h( 'Forskning inom förebyggande hälsa.' ),
			p( 'Friskfondens huvudsakliga ändamål är att utan vinstsyfte och med inriktning på allmännytta främja vetenskaplig forskning inom förebyggande hälsa i syfte att förbättra människors hälsa och förebygga sjukdom.' )
			. p( 'Ändamålet ska tillgodoses genom att stödja, finansiera och när förutsättningar finns bedriva forskning samt sprida kunskap om dess resultat.' ),
		),
		array( '45%', '55%' )
	)
);

echo section(
	group( eyebrow( 'Oberoende och öppenhet' ) . h( 'Våra principer', 2, array( 'anchor' => 'oberoende' ) ), array( 'align' => 'wide', 'layout' => array( 'type' => 'default' ) ) )
	. grid(
		topic( 'Vetenskaplig kvalitet', 'Projekt ska prövas självständigt och finansieringsbeslut motiveras och dokumenteras.' )
		. topic( 'Oberoende och jäv', 'Styrelsen ska ha en oberoende majoritet i förhållande till samverkande kommersiella aktörer. Jäviga ledamöter får inte delta i beredning eller beslut.' )
		. topic( 'Öppenhet', 'Forskningsresultat ska göras allmänt tillgängliga, även negativa resultat. Forskares självständighet och rätt att redovisa resultat ska säkerställas.' )
		. topic( 'Ansvarsfull finansiering', 'Fonden får stödja projekt och utrustning med tydlig forskningsanknytning, inte ett företags normala drift, marknadsföring eller allmänna expansion.' ),
		2,
		'18rem',
		array( 'style' => array( 'spacing' => array( 'blockGap' => '50px' ) ) )
	),
	'section-wash'
);

include __DIR__ . '/people.php';

echo section(
	h( 'Stadgar och årsredovisning' )
	. p( 'Den juristgranskade stadgetexten ligger till grund för denna prototyp. En publik version av stadgarna och senare verksamhetsberättelser kan läggas in här efter godkännande.' )
	. accordion(
		array(
			array( 'Hur används fondens kapital?', 'Grundkapitalet ska bevaras. Tillkommande medel och avkastning får användas för stiftelsens ändamål och skäliga förvaltningskostnader, om inte bindande villkor anger annat.' ),
			array( 'Kan fonden samverka med företag?', 'Ja, i avgränsade projekt som uppfyller det allmännyttiga forskningsändamålet. Projektets forskningskostnader ska särskiljas från kommersiella insatser. Jäv, avtal, uppföljning och offentliggörande av resultat regleras i stadgarna.' ),
		)
	)
);
