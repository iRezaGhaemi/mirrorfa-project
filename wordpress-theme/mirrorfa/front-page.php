<?php
/**
 * Front page: all MIRRORFA sections.
 */

get_header();

$default_sections = array(
	'hero',
	'broker',
	'tutorials',
	'control',
	'live',
	'testimonials',
	'contact',
	'faq',
);

// Panel-driven order (ترتیب سکشن‌ها): saved order first, missing ones appended.
$saved_order = array();
foreach ( (array) mf_list( 'order', 'sections' ) as $slug ) {
	$slug = sanitize_key( (string) $slug );
	if ( in_array( $slug, $default_sections, true ) && ! in_array( $slug, $saved_order, true ) ) {
		$saved_order[] = $slug;
	}
}
$sections = array_merge( $saved_order, array_values( array_diff( $default_sections, $saved_order ) ) );

foreach ( $sections as $section ) {
	get_template_part( 'template-parts/section', $section );
}

// SEO text block — fixed directly above the footer (not part of the reorder list).
get_template_part( 'template-parts/section', 'seotext' );

get_footer();
