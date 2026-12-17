<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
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
				echo '<div class="entry-posts">';
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/content/content' );
				}
				echo '</div>';
				Theme_Helper::pagination();
			} else {
				get_template_part( 'template-parts/content/content', 'none' );
			}
			?>
        </div>
		<?php get_sidebar() ?>
    </div>
<?php
get_footer();
