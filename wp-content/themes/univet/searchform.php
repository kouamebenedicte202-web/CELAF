<?php
/**
 * Template for displaying search forms
 *
 * @package Univet
 */

defined( 'ABSPATH' ) || exit;

?>
<form role="search" method="get" class="univet-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input
        type="search"
        class="search-field"
        placeholder="<?php echo esc_attr_x( 'Enter your keywords..', 'placeholder', 'univet' ); ?>"
        value="<?php echo get_search_query() ?>"
        name="s"
        title="<?php echo esc_attr_x( 'Enter your keyword', 'label', 'univet' ); ?>"
    />
    <button type="submit" class="search-submit"><i class="ri-search-line"></i></button>
</form>