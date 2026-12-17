<?php
/**
 * The header for our theme
 *
 * This is the template that displays all the <head> section.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <?php get_template_part( 'template-parts/preloader' ); ?>

    <div id="univet-page" class="univet-page-wrapper">
        <?php
        if ( apply_filters( 'rstb_show_theme_header', true ) ) {
            get_template_part( 'template-parts/header' );
        } else {
            do_action( 'rstb_init_header' );
        }
        ?>
        <main id="univet-content" class="univet-content-wrapper">
            <?php
            if ( apply_filters( 'rstb_show_theme_page_title', true ) ) {
	            get_template_part( 'template-parts/page-title' );
            } else {
                do_action( 'rstb_init_page_title' );
            }
