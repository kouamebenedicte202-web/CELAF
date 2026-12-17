<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Univet
 */

use Univet\Classes\Theme_Helper;

$default_copyright = sprintf(
	esc_html__( 'Copyright © %s. All rights reserved.', 'univet' ),
	date( 'Y' )
);

$copyright = Theme_Helper::get_option( 'copyright_text', $default_copyright );
?>

<footer class="univet-site-footer">
    <div class="univet-container">
		<?php if ( ! empty( $copyright ) ) : ?>
            <p class="copyright-text"><?php echo esc_html( $copyright ) ?></p>
		<?php endif; ?>
    </div>
</footer>