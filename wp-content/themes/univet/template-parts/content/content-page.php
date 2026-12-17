<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

?>
<div <?php post_class( 'entry-page-content clearfix' ); ?>>
	<?php
	the_content();

	wp_link_pages( [
		'before' => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'univet' ) . '</span>',
		'after'  => '</div>',
	] );
	?>
</div>