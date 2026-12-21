<?php
/**
 * Title: Numrerade steg
 * Slug: friskfonden/steps
 * Categories: friskfonden, text
 * Description: Rubrik, notis och numrerade steg.
 * Viewport Width: 1400
 * Keywords: steg, lista, instruktion
 */

use function Friskfonden\Markup\{block, p, eyebrow, lead, link_p, h, buttons, image, group, section, columns, grid, topic, notice, accordion, steps, ul, media_text, org_p};

defined( 'ABSPATH' ) || exit;

echo section(
	h( 'Så går du till väga' )
	. notice( '', p( 'Friskfonden är under bildande. Vänta med att färdigställa en testamentsgåva till fonden tills registreringsuppgifterna kan bekräftas.' ) )
	. steps(
		array(
			array( 'Fundera över dina önskemål.', 'Välj vilken egendom eller andel du vill testamentera och om du vill ange särskilda villkor.' ),
			array( 'Ta hjälp av en oberoende jurist.', 'En jurist kan hjälpa dig att formulera din vilja och beakta exempelvis bröstarvingars laglott och andra arvsrättsliga regler.' ),
			array( 'Ange rätt mottagare och bevittna testamentet.', 'Använd fondens fullständiga namn och verifierade registreringsuppgifter när de finns. Se till att testamentet uppfyller formkraven.' ),
		)
	)
	. link_p( 'Läs ärvdabalken hos Sveriges riksdag', 'https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/arvdabalk-1958637_sfs-1958-637/' )
);
