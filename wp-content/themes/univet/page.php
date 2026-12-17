<?php
/**
 * Template for displaying all pages
 *
 * This is the default page template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;

use Univet\Classes\Theme_Helper;

get_header();

if ( ! Theme_Helper::is_elementor_page() ) {
	echo '<div class="univet-container">';
}

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content/content', 'page' );
	}

	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
} else {
	get_template_part( 'template-parts/content/content', 'none' );
}

if ( ! Theme_Helper::is_elementor_page() ) {
	echo '</div>';
}

get_footer();
