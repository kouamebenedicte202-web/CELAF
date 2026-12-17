<?php
/**
 * Template part for displaying 404 page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Theme_Helper;

$error_title    = Theme_Helper::get_option( '404_title', __( '404', 'univet' ) );
$error_subtitle = Theme_Helper::get_option( '404_subtitle', __( 'Oops! Nothing Was Found', 'univet' ) );
$error_message  = Theme_Helper::get_option( '404_message', __( 'The page you are looking for does not exist or has been moved', 'univet' ) );
$button_text    = Theme_Helper::get_option( '404_button_text', __( 'Go to Home', 'univet' ) );

?>

<div class="error-404-content">
	<?php if ( $error_title ): ?>
        <h1 class="error-title"><?php echo esc_html( $error_title ) ?></h1>
	<?php endif; ?>
	<?php if ( $error_subtitle ): ?>
        <p class="error-subtitle"><?php echo esc_html( $error_subtitle ) ?></p>
	<?php endif; ?>
	<?php if ( $error_message ): ?>
        <p class="error-message"><?php echo esc_html( $error_message ) ?></p>
	<?php endif; ?>
    <a class="univet-button" href="<?php echo esc_url( home_url( '/' ) ) ?>">
		<?php echo esc_html( $button_text ) ?>
        <i class="ri-arrow-right-line"></i>
    </a>
</div>
