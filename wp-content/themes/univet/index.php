<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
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
