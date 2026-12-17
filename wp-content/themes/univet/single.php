<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;

use Univet\Classes\Theme_Helper;

get_header();
?>
    <div class="<?php Theme_Helper::container() ?>">
        <div class="content-area">
			<?php
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content/content', 'single' );
				}

				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
			} else {
				get_template_part( 'template-parts/content/content', 'none' );
			}
			?>
        </div>
		<?php get_sidebar(); ?>
    </div>
<?php
get_footer();