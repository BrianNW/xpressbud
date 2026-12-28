<?php
get_header();

get_template_part('template-parts/hero');
get_template_part('template-parts/ticker');
get_template_part('template-parts/posters');
get_template_part('template-parts/products', null, [
	'section'   => 'best-sellers',
	'eyebrow'   => xb_home('best_eyebrow'),
	'heading'   => xb_home('best_heading'),
	'highlight' => xb_home('best_highlight'),
	'intro'     => xb_home('best_intro'),
]);
get_template_part('template-parts/quality');
get_template_part('template-parts/experience');
get_template_part('template-parts/reviews');
get_template_part('template-parts/how-to-order');
get_template_part('template-parts/products', null, [
	'section'   => 'new-arrivals',
	'eyebrow'   => xb_home('new_eyebrow'),
	'heading'   => xb_home('new_heading'),
	'highlight' => xb_home('new_highlight'),
	'intro'     => xb_home('new_intro'),
]);
get_template_part('template-parts/dispensary');
get_template_part('template-parts/faq');
get_template_part('template-parts/cta');

get_footer();
