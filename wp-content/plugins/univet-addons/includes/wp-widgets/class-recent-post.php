<?php

namespace RSAddons\WPWidgets;

use WP_Query;
use WP_Widget;

defined( 'ABSPATH' ) || exit;

class Recent_Post extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'rs_recent_post',
			__( 'RS Recent Post Widget', 'univet-addons' ),
			[
				'description' => __( 'Recent post widget with different options', 'univet-addons' ),
				'classname'   => 'rs-recent-widget'
			]
		);
	}

	public function widget( $args, $instance ) {
		if ( ! isset( $args[ 'widget_id' ] ) ) {
			$args[ 'widget_id' ] = $this->id;
		}

		$title = ( ! empty( $instance[ 'title' ] ) ) ? $instance[ 'title' ] : __( 'Recent Posts', 'univet-addons' );

		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		$number = ( ! empty( $instance[ 'number' ] ) ) ? absint( $instance[ 'number' ] ) : 5;

		if ( ! $number ) {
			$number = 5;
		}

		$title_word_count    = ( ! empty( $instance[ 'title_word_count' ] ) ) ? absint( $instance[ 'title_word_count' ] ) : 8;
		$show_date           = $instance[ 'show_date' ] ?? false;
		$show_author         = $instance[ 'show_author' ] ?? false;
		$show_featured_image = $instance[ 'show_featured_image' ] ?? false;

		/**
		 * Filters the arguments for the Recent Posts widget.
		 *
		 * @param array $args An array of arguments used to retrieve the recent posts.
		 *
		 * @see WP_Query::get_posts()
		 *
		 * @since 3.4.0
		 *
		 */
		$r = new WP_Query( apply_filters( 'widget_posts_args', array(
			'posts_per_page'      => $number,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true
		) ) ); ?>

		<?php
		echo $args[ 'before_widget' ];
		if ( $r->have_posts() ) :
			if ( $title ) {
				echo wp_kses_post( $args[ 'before_title' ] . $title . $args[ 'after_title' ] );
			}
			?>

            <div class="recent-post-widget clearfix">
				<?php while ( $r->have_posts() ) : $r->the_post(); ?>
                    <div class="post-item clearfix">
						<?php if ( $show_featured_image && has_post_thumbnail() ) { ?>
                            <a class="post-img" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'univet_portfolio-grid2' ); ?>
                            </a>
						<?php } ?>
                        <div class="post-content">
							<?php if ( $show_date || $show_author ) { ?>
                                <ul class="post-meta">
									<?php if ( $show_author ) { ?>
                                        <li class="post-author">
											<?php
											$post_id      = get_the_id();
											$author_id    = get_post_field( 'post_author', $post_id );
											$display_name = get_the_author_meta( 'display_name', $author_id );
											?>

                                            <i class="ri-user-line"></i>
											<?php echo esc_html( $display_name ); ?>
                                        </li>
									<?php }
									if ( $show_date ) { ?>
                                        <li class="post-dates">
											<?php
											$post_date = get_the_date();
											?>

                                            <i class="ri-calendar-line"></i>
											<?php echo esc_html( $post_date ); ?>
                                        </li>
									<?php } ?>
                                </ul>
							<?php } ?>

                            <h5 class="post-title">
                                <a href="<?php the_permalink(); ?>">
									<?php echo wp_trim_words( get_the_title(), $title_word_count, '..' ); ?>
                                </a>
                            </h5>
                        </div>
                    </div>
				<?php endwhile;
				wp_reset_postdata();
				?>
            </div>
		<?php endif;
		echo wp_kses_post( $args[ 'after_widget' ] );
	}

	// Updating widget replacing old instances with new
	public function update( $new_instance, $old_instance ) {
		$instance                          = $old_instance;
		$instance[ 'title' ]               = sanitize_text_field( $new_instance[ 'title' ] );
		$instance[ 'number' ]              = (int) $new_instance[ 'number' ];
		$instance[ 'title_word_count' ]    = (int) $new_instance[ 'title_word_count' ];
		$instance[ 'show_date' ]           = isset( $new_instance[ 'show_date' ] ) && (bool) $new_instance[ 'show_date' ];
		$instance[ 'show_author' ]         = isset( $new_instance[ 'show_author' ] ) && (bool) $new_instance[ 'show_author' ];
		$instance[ 'show_featured_image' ] = isset( $new_instance[ 'show_featured_image' ] ) && (bool) $new_instance[ 'show_featured_image' ];

		return $instance;
	}

// Widget Backend 
	public function form( $instance ) {
		$title               = isset( $instance[ 'title' ] ) ? esc_attr( $instance[ 'title' ] ) : '';
		$number              = isset( $instance[ 'number' ] ) ? absint( $instance[ 'number' ] ) : 5;
		$title_word_count    = isset( $instance[ 'title_word_count' ] ) ? absint( $instance[ 'title_word_count' ] ) : 8;
		$show_date           = isset( $instance[ 'show_date' ] ) && (bool) $instance[ 'show_date' ];
		$show_author         = isset( $instance[ 'show_author' ] ) && (bool) $instance[ 'show_author' ];
		$show_featured_image = isset( $instance[ 'show_featured_image' ] ) && (bool) $instance[ 'show_featured_image' ];
		?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'Title:', 'univet-addons' ); ?>
            </label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_js( $title ); ?>"/>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>">
				<?php esc_html_e( 'Number of posts to show:', 'univet-addons' ); ?>
            </label>
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" step="1" min="1" value="<?php echo esc_js( $number ); ?>" size="3"/>
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title_word_count' ) ); ?>">
				<?php esc_html_e( 'Title Word Limit:', 'univet-addons' ); ?>
            </label>
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'title_word_count' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title_word_count' ) ); ?>" type="number" step="1" min="1" value="<?php echo esc_js( $title_word_count ); ?>" size="3"/>
        </p>
        <p>
            <input class="checkbox" type="checkbox"<?php checked( $show_date ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_date' ) ); ?>"/>
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_date' ) ); ?>">
				<?php esc_html_e( 'Display post date?', 'univet-addons' ); ?>
            </label>
        </p>
        <p>
            <input class="checkbox" type="checkbox"<?php checked( $show_author ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_author' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_author' ) ); ?>"/>
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_author' ) ); ?>">
				<?php esc_html_e( 'Display post author?', 'univet-addons' ); ?>
            </label>
        </p>
        <p>
            <input class="checkbox" type="checkbox"<?php checked( $show_featured_image ); ?> id="<?php echo esc_attr( $this->get_field_id( 'show_featured_image' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'show_featured_image' ) ); ?>"/>
            <label for="<?php echo esc_attr( $this->get_field_id( 'show_featured_image' ) ); ?>">
				<?php esc_html_e( 'Display featured image?', 'univet-addons' ); ?>
            </label>
        </p>
		<?php
	}

}
