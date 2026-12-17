<?php
$thumbUrl = get_the_post_thumbnail_url();
?>
<div class="single-item"
	<?php if ( $thumbUrl && ( 'yes' === $settings[ 'show_thumbnail' ] ) ) { ?>
        style="background-image: url(<?php echo esc_url( $thumbUrl ); ?>);"
	<?php } ?>>
    <div class="content-wrapper">
        <div class="content-inner">
			<?php
			echo '<' . esc_attr( $settings[ 'title_tag' ] ) . ' class="title">';
			echo '<a href="' . get_the_permalink() . '">' . esc_html( $title ) . '</a>';
			echo '</' . esc_attr( $settings[ 'title_tag' ] ) . '>';

			if ( ( 'yes' === $settings[ 'show_excerpt' ] ) && $excerpt ) { ?>
                <div class="p-desc"><?php echo esc_html( $excerpt ); ?></div>
			<?php }
			if ( 'yes' === $settings[ 'show_button' ] ) {
				$this->render_button( [
					'dynamic_url' => get_the_permalink()
				] );
			} ?>
        </div>
    </div>
</div>
