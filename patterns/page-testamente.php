<?php
/**
 * Title: Sida: Testamentera en gåva
 * Slug: friskfonden/page-testamente
 * Categories: friskfonden-pages
 * Description: Testamentsgåvor: hero med bild, steg, frågor och formulär.
 * Viewport Width: 1400
 * Block Types: core/post-content
 * Post Types: page
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

include __DIR__ . '/hero-page-image.php';

echo section(
	columns(
		array(
			h( 'En gåva för framtiden' ),
			p( 'Ditt engagemang kan leva vidare genom forskning om kostens betydelse för hälsan, mikrobiomet, immunförsvaret och andra faktorer som påverkar våra möjligheter att leva ett långt och friskt liv.' )
			. p( 'Inom lagens ramar kan du själv välja hur stor din testamentsgåva ska vara: ett bestämt belopp, en andel av din kvarlåtenskap eller annan egendom. Även en mindre gåva kan bidra till ny kunskap.' ),
		),
		array( '45%', '55%' )
	)
);

echo section(
	columns(
		array(
			h( 'Din gåva förvaltas med omsorg' ),
			p( 'Friskfonden har ett allmännyttigt forskningsändamål och ska verka utan vinstsyfte. Medlen ska förvaltas ansvarsfullt och långsiktigt.' )
			. p( 'Forskningsprojekt ska bedömas utifrån vetenskaplig kvalitet och betydelse för människors hälsa. Resultaten ska göras tillgängliga för allmänheten, även när de inte visar förväntad effekt.' )
			. link_p( 'Läs om oberoende och öppenhet', '/om-friskfonden/#oberoende' ),
		),
		array( '45%', '55%' )
	),
	'section-wash'
);

include __DIR__ . '/steps.php';

echo section(
	h( 'Vanliga frågor om testamentsgåvor' )
	. accordion(
		array(
			array( 'Måste jag testamentera hela min kvarlåtenskap?', 'Nej. Du kan ange ett visst belopp eller en andel av kvarlåtenskapen, med hänsyn till exempelvis bröstarvingars laglott och andra arvsrättsliga regler.' ),
			array( 'Kan jag testamentera ett bestämt belopp?', 'Ja. En jurist kan hjälpa dig att formulera ett förordnande så att det uttrycker din vilja och passar ihop med resten av testamentet.' ),
			array( 'Kan jag testamentera aktier, fonder eller fastigheter?', 'Även andra tillgångar än pengar kan omfattas av ett testamente. Kontakta fonden när verksamheten är etablerad för att diskutera om och hur sådan egendom kan tas emot.' ),
			array( 'Kan jag ange ett särskilt forskningsområde?', 'Du kan uttrycka önskemål om hur gåvan ska användas. Villkor måste vara förenliga med fondens ändamål och bör utformas i samråd med jurist.' ),
			array( 'Kan jag ändra mitt testamente senare?', 'Ja, testamenten kan ändras eller återkallas enligt lag. Tillägg till ett testamente bör upprättas med samma formkrav som själva testamentet. Be en oberoende jurist om hjälp.' ),
			array( 'Hur upprättar jag ett giltigt testamente?', 'Ett ordinärt testamente ska vara skriftligt och undertecknas av testator (eller underskriften bekräftas) i samtidig närvaro av två behöriga vittnen som också undertecknar handlingen. Arvsregler och övriga formkrav behöver beaktas i varje enskilt fall.' ),
			array( 'Måste jag meddela Friskfonden att jag har testamenterat en gåva?', 'Nej. Om du vill meddela fonden är det frivilligt. Du behöver inte lämna ut testamentets innehåll till oss.' ),
		)
	)
);

include __DIR__ . '/download.php';

echo section(
	h( 'Vill du veta mer?' )
	. p( 'Du är välkommen att kontakta fonden när kontaktuppgifterna är fastställda. En vägledning om testamentsgåvor planeras och kan publiceras efter juridisk granskning.' )
	. buttons( array( array( 'Kontakt', '/kontakt/', 'outline' ) ) )
);

echo section(
	h( 'Ditt engagemang idag kan bidra till morgondagens hälsa.' )
	. buttons( array( array( 'Tillbaka till Stöd oss', '/stod-oss/' ) ) ),
	'section-green'
);
