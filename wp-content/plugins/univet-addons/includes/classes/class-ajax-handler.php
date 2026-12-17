<?php

namespace RSAddons\Classes;

use Elementor\Icons_Manager;
use WP_Query;

defined( 'ABSPATH' ) || die();

class Ajax_Handler {

	public function __construct() {
		add_action( 'wp_ajax_rs_academic_filter', [ $this, 'ajax_filter_posts' ] );
		add_action( 'wp_ajax_nopriv_rs_academic_filter', [ $this, 'ajax_filter_posts' ] );
	}

	public function ajax_filter_posts() {
		check_ajax_referer( 'rs_academic_filter_nonce', 'nonce' );
		$search      = isset( $_POST[ 'search' ] ) ? sanitize_text_field( $_POST[ 'search' ] ) : '';
		$paged       = isset( $_POST[ 'paged' ] ) ? intval( $_POST[ 'paged' ] ) : 1;
		$faculties   = isset( $_POST[ 'faculties' ] ) ? array_map( 'intval', $_POST[ 'faculties' ] ) : [];
		$departments = isset( $_POST[ 'departments' ] ) ? array_map( 'intval', $_POST[ 'departments' ] ) : [];
		$levels      = isset( $_POST[ 'levels' ] ) ? array_map( 'intval', $_POST[ 'levels' ] ) : [];
		$settings    = $_POST[ 'settings' ] ?? [];

		$args = [
			'post_type'           => $settings[ 'filter_for' ],
			'post_status'         => 'publish',
			'posts_per_page'      => $settings[ 'per_page' ],
			'orderby'             => $settings[ 'orderby' ],
			'order'               => $settings[ 'sort_order' ],
			'ignore_sticky_posts' => 1,
			'paged'               => $paged
		];

		if ( ! empty( $search ) ) {
			$args[ 's' ] = $search;
		}

		$meta_query = [ 'relation' => 'AND' ];

		if ( ! empty( $faculties ) ) {
			$meta_query[] = [
				'key'     => 'rs_related_faculty_id',
				'value'   => $faculties,
				'compare' => 'IN',
			];
		}

		if ( ! empty( $departments ) ) {
			$meta_query[] = [
				'key'     => 'rs_related_department_id',
				'value'   => $departments,
				'compare' => 'IN',
			];
		}

		if ( count( $meta_query ) > 1 ) {
			$args[ 'meta_query' ] = $meta_query;
		}

		if ( ! empty( $levels ) ) {
			$args[ 'tax_query' ] = [
				[
					'taxonomy' => 'program-level',
					'field'    => 'term_id',
					'terms'    => $levels,
				],
			];
		}

		$query = new WP_Query( $args );

		ob_start();

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$this->render_filter_item( $settings );
			}
			wp_reset_postdata();
		} else {
			echo '<p class="filter-no-results">' . esc_html( $settings[ 'no_result_text' ] ) . '</p>';
		}

		$html = ob_get_clean();

		wp_send_json_success( [
			'html'        => $html,
			'found'       => $query->found_posts,
			'total_pages' => $query->max_num_pages,
			'current'     => $paged,
		] );
	}

	protected function render_filter_item( $settings ) {
		$id            = get_the_ID();
		$faculty_id    = get_post_meta( $id, 'rs_related_faculty_id', true );
		$department_id = get_post_meta( $id, 'rs_related_department_id', true );
		?>
        <div class="filter-item">
			<?php if ( has_post_thumbnail() && 'yes' === $settings[ 'show_thumbnail' ] ) : ?>
                <div class="item-thumbnail">
					<?php the_post_thumbnail( $settings[ 'thumbnail_size' ] ); ?>
                </div>
			<?php endif; ?>
            <div class="item-content">
				<?php
				printf( '<%1$s class="item-title"><a href="%2$s">%3$s</a></%1$s>',
					esc_attr( $settings[ 'title_tag' ] ),
					esc_url( get_the_permalink() ),
					esc_html( get_the_title() )
				);
				if ( 'yes' === $settings[ 'show_meta' ] ) : ?>
                    <ul class="item-meta">
						<?php if ( $faculty_id ) : ?>
                            <li><?php echo esc_html( get_the_title( $faculty_id ) ); ?></li>
						<?php endif; ?>
						<?php if ( $department_id ) : ?>
                            <li><?php echo esc_html( get_the_title( $department_id ) ); ?></li>
						<?php endif; ?>
                    </ul>
				<?php endif;
				if ( 'yes' === $settings[ 'show_excerpt' ] && has_excerpt() ) :
					$the_excerpt = wp_trim_words( get_the_excerpt(), $settings[ 'excerpt_word' ], '...' );
					?>
                    <p class="item-desc">
						<?php echo esc_html( $the_excerpt ); ?>
                    </p>
				<?php endif; ?>
				<?php if ( 'yes' === $settings[ 'show_read_more_btn' ] ) :
					$btn_classes = 'rs-button style-' . $settings[ 'trait_btn_style' ] . ' icon-anim-' . $settings[ 'trait_btn_icon_anim' ] . ' text-anim-' . $settings[ 'trait_btn_text_anim' ];
					?>
                    <a href="<?php echo esc_url( get_the_permalink() ); ?>" class="<?php echo esc_attr( $btn_classes ) ?>">
						<?php if ( ! empty( $settings[ 'trait_btn_icon' ][ 'value' ] ) ) : ?>
                            <span class="button-icon">
                                <?php
                                Icons_Manager::render_icon( $settings[ 'trait_btn_icon' ], [ 'aria-hidden' => 'true' ] );

                                if ( 'none' !== $settings[ 'trait_btn_icon_anim' ] && 'rotate-90' !== $settings[ 'trait_btn_icon_anim' ] ) {
	                                Icons_Manager::render_icon( $settings[ 'trait_btn_icon' ], [ 'aria-hidden' => 'true' ] );
                                }
                                ?>
                            </span>
						<?php endif; ?>
						<?php if ( ! empty( $settings[ 'trait_btn_text' ] ) ) : ?>
                            <span class="button-text" data-text="<?php echo esc_attr( $settings[ 'trait_btn_text' ] ) ?>">
                                <?php echo esc_html( $settings[ 'trait_btn_text' ] ); ?>
                            </span>
						<?php endif; ?>
                    </a>
				<?php endif; ?>
            </div>
        </div>
		<?php
	}
}