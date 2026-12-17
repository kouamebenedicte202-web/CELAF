<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Template_Tags;
use Univet\Classes\Theme_Helper;

$enable_excerpt = Theme_Helper::get_option( 'archive_excerpt', true );
$excerpt_count  = Theme_Helper::get_option( 'archive_excerpt_word', 30 );
$read_button    = Theme_Helper::get_option( 'archive_read_more', true );
$button_text    = Theme_Helper::get_option( 'archive_read_more_text', __( 'Read More', 'univet' ) );
$show_meta      = Theme_Helper::get_option( 'blog_archive_meta', true );

$post_class = [ 'entry-post', 'clearfix' ];

if ( ! has_post_thumbnail() ) {
	$post_class[] = 'no-thumbnail';
}

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( $post_class ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
        <div class="entry-media">
			<?php
			the_post_thumbnail( 'large', [ 'alt' => wp_kses_post( get_the_title() ) ] );

			if ( $show_meta ) {
				$first_cat = Theme_Helper::get_option( 'archive_meta_first_cat', true );

				echo Template_Tags::get_post_category( $first_cat, false );
			}
			?>
        </div>
	<?php endif; ?>
    <div class="entry-summary">
		<?php

		Template_Tags::render_post_meta();

		the_title( '<h3 class="post-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' );

		if ( $enable_excerpt ) {
			if ( has_excerpt() ) {
				echo wpautop( wp_trim_words( get_the_excerpt(), $excerpt_count, '...' ) );
			} else {
				echo wpautop( wp_trim_words( get_the_content(), $excerpt_count, '...' ) );
			}
		}

		if ( $read_button && ! empty( $button_text ) ) {
			if ( 'product' === get_post_type() ) {
				echo '<a class="read-more" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'View Product', 'univet' ) . '</a>';
			} else {
				echo '<a class="read-more" href="' . esc_url( get_permalink() ) . '">' . esc_html( $button_text ) . '</a>';
			}
		}
		?>
    </div>
</article>
