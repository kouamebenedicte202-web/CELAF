<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
    <div class="univet-container">
		<?php get_template_part( 'template-parts/content/content', '404' ); ?>
    </div>
<?php
get_footer();