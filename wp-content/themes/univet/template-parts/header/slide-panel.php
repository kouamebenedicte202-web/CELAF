<?php
/**
 * Template part for displaying Main Header Panel
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Theme_Helper;

$header_button     = Theme_Helper::get_option( 'show_header_btn', false );
$show_panel_button = Theme_Helper::get_option( 'show_slide_panel_btn', false );
?>
    <div class="mobile-panel-wrapper panel-offcanvas">
        <div class="mobile-panel-overly"></div>
        <div class="mobile-panel-content">
            <div class="mobile-panel-close">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path>
                </svg>
            </div>

            <div class="mobile-panel-logo">
				<?php echo Theme_Helper::get_site_logo( 'default' ); ?>
            </div>

			<?php
			$nav_walker = Theme_Helper::get_rstb_nav_walker();

			wp_nav_menu( [
				'container'      => false,
				'theme_location' => 'mobile_menu',
				'menu_class'     => 'mobile-menu has-vertical-divider',
				'fallback_cb'    => false,
				'depth'          => 4,
				'walker'         => $nav_walker ? $nav_walker : '',
			] );

			if ( $header_button && $show_panel_button ) {
				get_template_part( 'template-parts/header/button' );
			}
			?>
        </div>
    </div>
<?php
