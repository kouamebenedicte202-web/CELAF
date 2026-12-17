<?php
/**
 * Template part for displaying Main Header Button
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Univet
 */

use Univet\Classes\Theme_Helper;

$button_text     = Theme_Helper::get_option( 'header_btn_text', __( 'Get a Quote', 'univet' ) );
$button_url      = Theme_Helper::get_option( 'header_btn_url', '#' );
$button_icon     = Theme_Helper::get_option( 'header_btn_icon', 'default' );
$button_icon_dir = Theme_Helper::get_option( 'header_btn_icon_dir', 'icon-right' );
$icon_class      = '';
$custom_icon     = Theme_Helper::get_option( 'header_btn_custom_icon', '' );

if ( 'default' === $button_icon ) {
	$icon_class = 'ri-arrow-right-line';
} elseif ( '' !== $button_icon ) {
	$icon_class = $button_icon;
}
?>

<a href="<?php echo esc_url( $button_url ); ?>" class="univet-button <?php echo esc_attr( $button_icon_dir ); ?>">
    <span class="button-text">
        <?php echo esc_html( $button_text ); ?>
    </span>
	<?php if ( $button_icon ) : ?>
        <span class="button-icon">
            <?php if ( 'custom' === $button_icon && ! empty( $custom_icon ) ) : ?>
                <img src="<?php echo esc_url( $custom_icon ) ?>" alt="<?php echo esc_attr__( 'Button Icon', 'univet' ); ?>">
            <?php else : ?>
                <i class="<?php echo esc_attr( $icon_class ); ?>"></i>
            <?php endif ?>
        </span>
	<?php endif; ?>
</a>