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

defined( 'ABSPATH' ) || exit;
?>

        </main>
        <?php
        if ( apply_filters( 'rstb_show_theme_footer', true ) ) {
	        get_template_part( 'template-parts/footer' );
        } else {
	        do_action( 'rstb_init_footer' );
        }
        ?>
    </div>

    <?php if ( Theme_Helper::get_option( 'show_back_to_top', false ) ) : ?>
        <div id="rs-scroll-to-top" class="rs-page-scroll-progress" data-max="113.1" data-unit="px" data-reverse="true">
            <svg class="arrowup" viewBox="0 0 24 24" width="18" height="18">
                <path d="M13 7.828V20h-2V7.828l-5.364 5.364-1.414-1.414L12 4l7.778 7.778-1.414 1.414L13 7.828z"></path>
            </svg>
            <svg class="scrollprogress" width="40" height="40">
                <circle class="progress-circle" cx="20" cy="20" r="18" stroke-width="2" fill="none" stroke-dasharray="113.1" stroke-dashoffset="113.1"></circle>
            </svg>
        </div>
    <?php endif; ?>

    <?php
    wp_footer();
    ?>
</body>
</html>
