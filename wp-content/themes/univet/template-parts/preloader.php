<?php
/**
 * Template part for displaying site preloader
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Theme_Helper;

$preloader = Theme_Helper::get_option( 'show_preloader' );

if ( ! $preloader ) {
	return;
}

$preloader_img = Theme_Helper::get_option( 'preloader_img' );

?>

<div id="site-preloader" class="univet-preloader">
    <div class="loader-container">
        <div class='loader-icon'>
			<?php if ( ! empty( $preloader_img ) ) : ?>
                <img src="<?php echo esc_url( $preloader_img ) ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php endif; ?>
        </div>
    </div>
</div>


