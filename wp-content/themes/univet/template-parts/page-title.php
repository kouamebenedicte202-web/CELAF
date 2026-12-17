<?php
/**
 * Template part for displaying page Title
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Template_Tags;
use Univet\Classes\Theme_Helper;

if ( is_404() ) {
	return;
}

$active_title = Theme_Helper::get_option( 'show_page_title', true );
$breadcrumb   = Theme_Helper::get_option( 'show_breadcrumb', true );

if ( ! $active_title ) {
	return;
}
?>

<div class="univet-page-title">
    <div class="univet-container">
        <h1 class="page-title">
			<?php echo wp_kses_post( Theme_Helper::get_page_title() ); ?>
        </h1>
		<?php
		if ( is_singular( 'post' ) ) {
            Template_Tags::render_post_details_meta();
		} elseif ( $breadcrumb && function_exists( 'bcn_display' ) ) {
			echo '<div class="breadcrumb-wrap">' . bcn_display( true ) . '</div>';
		}
		?>
    </div>
</div>

