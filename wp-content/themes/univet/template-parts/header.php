<?php
/**
 * Template part for displaying Main Header
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Theme_Helper;

$header_button = Theme_Helper::get_option( 'show_header_btn', false );
?>
<header class="univet-site-header">
    <div class="univet-container">
        <div class="rstb-site-logo">
            <a href="<?php echo esc_url( home_url() ) ?>">
				<?php echo Theme_Helper::get_site_logo( 'primary' ); ?>
            </a>
        </div>
		<?php if ( has_nav_menu( 'mobile_menu' ) || has_nav_menu( 'primary_menu' ) ) : ?>
            <div class="rstb-nav-menu nav-horizontal nav-breakpoint-xl">
				<?php
				$nav_walker = Theme_Helper::get_rstb_nav_walker();
				wp_nav_menu( [
					'container'      => false,
					'theme_location' => 'primary_menu',
					'menu_class'     => 'primary-menu',
					'fallback_cb'    => false,
					'depth'          => 4,
					'walker'         => $nav_walker ? $nav_walker : '',
				] );
				?>
                <div class="menu-toggler-wrap">
                    <button class="menu-toggler">
                        <span class="open-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"></path>
                            </svg>
                        </span>
                        <span class="close-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path>
                            </svg>
                        </span>
                    </button>
                </div>
				<?php get_template_part( 'template-parts/header/slide-panel' ); ?>
            </div>
		<?php elseif ( current_user_can( 'edit_theme_options' ) ) : ?>
            <span class="no-menu-notice">
				<?php esc_html_e( 'No menu assigned. Please go to Appearance > Menus and set a menu.', 'univet' ); ?>
            </span>
		<?php endif; ?>
		<?php if ( $header_button ) {
			get_template_part( 'template-parts/header/button' );
		} ?>
    </div>
</header>