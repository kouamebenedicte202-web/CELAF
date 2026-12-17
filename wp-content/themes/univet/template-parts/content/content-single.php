<?php
/**
 * Template part for displaying single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Template_Tags;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-post-details clearfix' ); ?>>
    <div class="entry-content clearfix">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before'      => '<div class="page-links">',
				'after'       => '</div>',
				'link_before' => '<span class="page-link">',
				'link_after'  => '</span>',
			)
		);
		?>
    </div>
    <?php
    Template_Tags::render_post_tags();
    Template_Tags::render_author_box();
    Template_Tags::render_post_nav();
    ?>
</article>
