<?php

namespace RSAddons\WPWidgets;

use WP_Widget;

defined( 'ABSPATH' ) || exit;

class Social_Icons extends WP_Widget {

	function __construct() {
		parent::__construct(
			'rs_social_icons',
			esc_html__( 'RS Social Icon Widget', 'univet-addons' ),
			[
				'description' => esc_html__( 'RS social icon widget area', 'univet-addons' ),
				'classname'   => 'rs-social-icons',
			]
		);
	}

	private $widget_fields = array(
		array(
			'label' => 'Facebook',
			'id'    => 'facebook',
			'type'  => 'text',
		),
		array(
			'label' => 'Twitter',
			'id'    => 'twitter',
			'type'  => 'text',
		),
		array(
			'label' => 'Pinterest',
			'id'    => 'pinterest',
			'type'  => 'text',
		),
		array(
			'label' => 'Linkedin',
			'id'    => 'linkedin',
			'type'  => 'text',
		),

		array(
			'label' => 'Instagram',
			'id'    => 'instagram',
			'type'  => 'text',
		),
		array(
			'label' => 'Youtube',
			'id'    => 'youtube',
			'type'  => 'text',
		),
		array(
			'label' => 'Tumblr',
			'id'    => 'tumblr',
			'type'  => 'text',
		),
		array(
			'label' => 'Vimeo',
			'id'    => 'vimeo',
			'type'  => 'text',
		),
		array(
			'label' => 'Open links in new tab',
			'id'    => 'open_new_tab',
			'type'  => 'checkbox',
		),
	);

	public function widget( $args, $instance ) {
		echo $args[ 'before_widget' ];

		if ( ! empty( $instance[ 'title' ] ) ) {
			echo wp_kses_post( $args[ 'before_title' ] . apply_filters( 'widget_title', $instance[ 'title' ] ) . $args[ 'after_title' ] );
		} ?>


        <ul class="social-icons">
		<?php
		if ( ! empty( $instance[ 'facebook' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'facebook' ] ) ?>" <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-facebook-fill"></i></a>
            </li>
		<?php } ?>
		<?php if ( ! empty( $instance[ 'twitter' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'twitter' ] ); ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-twitter-x-fill"></i></a>
            </li>
		<?php } ?>

		<?php if ( ! empty( $instance[ 'pinterest' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'pinterest' ] ); ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-pinterest-line"></i></a>
            </li>
		<?php } ?>
		<?php if ( ! empty( $instance[ 'linkedin' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'linkedin' ] ); ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-linkedin-fill"></i></a>
            </li>
		<?php } ?>

		<?php if ( ! empty( $instance[ 'instagram' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'instagram' ] ); ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-instagram-line"></i></a>
            </li>
		<?php } ?>
		<?php if ( ! empty( $instance[ 'vimeo' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'vimeo' ] ) ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-vimeo-fill"></i></a>
            </li>
		<?php } ?>
		<?php if ( ! empty( $instance[ 'tumblr' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'tumblr' ] ) ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-tumblr-fill"></i></a>
            </li>
		<?php } ?>
		<?php if ( ! empty( $instance[ 'youtube' ] ) ) { ?>
            <li>
                <a href="<?php echo esc_url( $instance[ 'youtube' ] ) ?> " <?php if ( ! empty( $instance[ 'open_new_tab' ] ) ) {
					echo 'target="_blank"';
				} ?>><i class="ri-youtube-fill"></i></a>
            </li>
		<?php } ?>
        </ul><?php

		echo wp_kses_post( $args[ 'after_widget' ] );
	}

	public function field_generator( $instance ) {
		$output = '';
		foreach ( $this->widget_fields as $widget_field ) {
			$widget_value = ! empty( $instance[ $widget_field[ 'id' ] ] ) ? $instance[ $widget_field[ 'id' ] ] : esc_html__( isset( $widget_field[ 'default' ] ), 'univet-addons' );
			switch ( $widget_field[ 'type' ] ) {
				case 'checkbox':
					$output .= '<p>';
					$output .= '<input id="' . esc_attr( $this->get_field_id( $widget_field[ 'id' ] ) ) . '" name="' . esc_attr( $this->get_field_name( $widget_field[ 'id' ] ) ) . '" type="checkbox" value="1" ' . checked( $widget_value, 1, false ) . '>';
					$output .= '<label for="' . esc_attr( $this->get_field_id( $widget_field[ 'id' ] ) ) . '">' . esc_attr( $widget_field[ 'label' ], 'univet-addons' ) . '</label>';
					$output .= '</p>';
					break;
				default:
					$output .= '<p>';
					$output .= '<label for="' . esc_attr( $this->get_field_id( $widget_field[ 'id' ] ) ) . '">' . esc_attr( $widget_field[ 'label' ], 'univet-addons' ) . ':</label> ';
					$output .= '<input class="widefat" id="' . esc_attr( $this->get_field_id( $widget_field[ 'id' ] ) ) . '" name="' . esc_attr( $this->get_field_name( $widget_field[ 'id' ] ) ) . '" type="' . $widget_field[ 'type' ] . '" value="' . esc_attr( $widget_value ) . '">';
					$output .= '</p>';
			}
		}
		echo $output;
	}

	public function form( $instance ) {
		$title = ! empty( $instance[ 'title' ] ) ? $instance[ 'title' ] : esc_html__( '', 'univet-addons' );
		?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_attr_e( 'Title:', 'univet-addons' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>

		<?php
		$instance = wp_parse_args( (array) $instance, array( 'open_new_tab' => 1 ) );
		$this->field_generator( $instance );
	}

	public function update( $new_instance, $old_instance ) {
		$instance            = array();
		$instance[ 'title' ] = ( ! empty( $new_instance[ 'title' ] ) ) ? strip_tags( $new_instance[ 'title' ] ) : '';
		foreach ( $this->widget_fields as $widget_field ) {
			switch ( $widget_field[ 'type' ] ) {
				case 'checkbox':
					$instance[ $widget_field[ 'id' ] ] = isset( $new_instance[ $widget_field[ 'id' ] ] ) ? 1 : 0;
					break;
				default:
					$instance[ $widget_field[ 'id' ] ] = ( ! empty( $new_instance[ $widget_field[ 'id' ] ] ) ) ? strip_tags( $new_instance[ $widget_field[ 'id' ] ] ) : '';
			}
		}

		return $instance;
	}
}
