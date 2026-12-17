<?php
/**
 * The sidebar containing the Primary widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;

use Univet\Classes\Theme_Helper;

if ( 'no-sidebar' === Theme_Helper::content_sidebar() || ! is_active_sidebar( 'primary_sidebar' ) ) {
	return;
}
?>

<div class="sidebar-area">
	<?php dynamic_sidebar( 'primary_sidebar' ); ?>
</div>
