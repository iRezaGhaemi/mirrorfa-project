<?php
/**
 * Front page: all MIRRORFA sections.
 */

get_header();

$sections = array(
	'hero',
	'broker',
	'tutorials',
	'control',
	'live',
	'testimonials',
	'contact',
	'faq',
);

foreach ( $sections as $section ) {
	get_template_part( 'template-parts/section', $section );
}

get_footer();
