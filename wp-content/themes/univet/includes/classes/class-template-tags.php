<?php

namespace Univet\Classes;

defined( 'ABSPATH' ) || exit;

class Template_Tags {

	public static function render_post_meta(): void {
		$show_meta = Theme_Helper::get_option( 'blog_archive_meta', true );

		if ( ! $show_meta ) {
			return;
		}

		$icon       = Theme_Helper::get_option( 'archive_meta_icon', true );
		$divider    = Theme_Helper::get_option( 'archive_meta_divider', false );
		$meta_items = Theme_Helper::get_option( 'archive_meta_items', [ 'author', 'date', 'comments' ] );

		if ( empty( $meta_items ) ) {
			return;
		}

		if ( ( $key = array_search( 'category', $meta_items ) ) !== false ) {
			unset( $meta_items[ $key ] );
		}
		?>
        <div class="rstb-post-meta post-archive-meta">
			<?php foreach ( $meta_items as $item ) {
				self::meta_item_markup( $item, $icon, false, $divider );
			} ?>
        </div>
		<?php
	}

	public static function render_post_details_meta(): void {
		if ( ! is_singular( 'post' ) ) {
			return;
		}

		$show_meta = Theme_Helper::get_option( 'blog_details_meta', true );

		if ( ! $show_meta ) {
			return;
		}

		$icon       = Theme_Helper::get_option( 'details_meta_icon', true );
		$divider    = Theme_Helper::get_option( 'details_meta_divider', false );
		$first_cat  = Theme_Helper::get_option( 'details_meta_first_cat', true );
		$meta_items = Theme_Helper::get_option( 'details_meta_items', [ 'author', 'date', 'comments' ] );

		if ( empty( $meta_items ) ) {
			return;
		}
		?>
        <div class="rstb-post-meta post-details-meta">
			<?php foreach ( $meta_items as $item ) {
				self::meta_item_markup( $item, $icon, $first_cat, $divider );
			} ?>
        </div>
		<?php
	}

	public static function render_post_tags(): void {
		if ( ! is_single() || 'post' !== get_post_type() ) {
			return;
		}

		$show_tags = Theme_Helper::get_option( 'details_post_tags', true );
		if ( $show_tags && has_tag() ) {
			the_tags( '<div class="entry-tags"><span>' . esc_html__( 'Tags:', 'univet' ) . '</span>', '', '</div>' );
		}
	}

	public static function render_author_box(): void {
		$show_author_info = Theme_Helper::get_option( 'details_post_author', false );

		if ( ! is_single() || 'post' !== get_post_type() || ! $show_author_info ) {
			return;
		}

		global $post;
		$user_id = get_the_author_meta( 'ID' );

		// Get author's display name - NB! changed display_name to first_name. Error in code.
		$display_name = get_the_author_meta( 'display_name', $post->post_author );

		// If display name is not available, then use nickname as display name
		if ( empty( $display_name ) ) {
			$display_name = get_the_author_meta( 'nickname', $post->post_author );
		}

		$user_description = get_the_author_meta( 'user_description', $post->post_author );
		$user_posts       = get_author_posts_url( $user_id );
		$user_avatar      = get_avatar( $user_id, 130 );
		?>
        <div class="entry-author-info">
            <div class="author-avatar">
				<?php echo wp_kses_post( $user_avatar ); ?>
            </div>
            <div class="author-desc">
                <h4 class="name">
                    <a href="<?php echo esc_url( $user_posts ) ?>"> <?php echo esc_html( $display_name ) ?> </a>
                </h4>
				<?php echo wpautop( $user_description ); ?>
            </div>
        </div>
		<?php
	}

	public static function render_post_nav(): void {
		$show_post_nav = Theme_Helper::get_option( 'details_post_nav', true );

		if ( ! is_single() || 'post' !== get_post_type() || ! $show_post_nav ) {
			return;
		}

		$prev = get_previous_post();
		$next = get_next_post();

		if ( empty( $prev ) && empty( $next ) ) {
			return;
		}

		?>
        <div class="entry-post-navigation">
			<?php foreach ( [ $prev, $next ] as $post ) :
				if ( ! empty( $post ) ) : ?>
                    <div class="<?php echo esc_attr( $post === $prev ? 'prev-post' : 'next-post' ); ?>">
						<?php if ( has_post_thumbnail( $post->ID ) ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" class="post-thumb">
								<?php echo get_the_post_thumbnail( $post->ID, 'thumbnail' ); ?>
                            </a>
						<?php endif; ?>
                        <div class="post-content">
                            <span class="post-date">
                                <?php echo esc_html( get_the_date( '', $post->ID ) ) ?>
                            </span>
                            <h6 class="post-title">
                                <a href="<?php echo esc_url( get_permalink( $post->ID ) ) ?>">
									<?php
									if ( get_the_title( $post->ID ) ) {
										$display_title = get_the_title( $post->ID );
									} else {
										if ( $post === $prev ) {
											$display_title = esc_html__( 'Prev Post', 'univet' );
										} else {
											$display_title = esc_html__( 'Next Post', 'univet' );
										}
									}
									echo wp_kses_post( $display_title );
									?>
                                </a>
                            </h6>
                        </div>
                    </div>
				<?php endif;
			endforeach; ?>
        </div>
		<?php
	}

	public static function get_post_category( $single_category = true, $icon = true ): string {
		$categories      = get_the_category();
		$categories_html = '';

		if ( ! $categories ) {
			return '';
		}

		$categories_html .= '<div class="post-meta post-categories">';

		if ( $icon ) {
			$categories_html .= '<i class="ri-price-tag-3-line"></i>';
		}

		$categories_html .= '<div class="inner-pills-wrapper">';
		foreach ( $categories as $category ) {
			$categories_html .= '<a class="post-category" href="' . esc_url( get_category_link( $category->term_id ) ) . '">';

			$categories_html .= esc_html( $category->name ) . '</a>';

			if ( $single_category ) {
				break;
			}
		}
		$categories_html .= '</div>';
		$categories_html .= '</div>';

		return $categories_html;
	}

	public static function meta_item_markup( $meta, $icon = false, $single_category = true, $divider = false ): void {
		$author_id = get_post_field( 'post_author', get_the_ID() );
		if ( 'category' === $meta ) :
			echo self::get_post_category( $single_category, $icon );
			if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php elseif ( 'author' === $meta ) : ?>
            <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ) ?>" class="post-meta post-author">
				<?php if ( $icon ) {
					echo '<i class="ri-user-3-line"></i>';
				} ?>
				<?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ) ?>
            </a>
			<?php if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php elseif ( 'date' === $meta ) : ?>
            <a href="<?php echo esc_url( get_the_permalink( get_the_ID() ) ) ?>" class="post-meta post-date">
				<?php if ( $icon ) {
					echo '<i class="ri-calendar-line"></i>';
				} ?>
				<?php echo esc_html( get_the_date() ) ?>
            </a>
			<?php if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php elseif ( 'comments' === $meta && ! post_password_required() && comments_open() ) : ?>
            <a href="<?php echo esc_url( esc_url( get_comments_link() ) ) ?>" class="post-meta post-comments">
				<?php if ( $icon ) {
					echo '<i class="ri-discuss-line"></i>';
				} ?>
                <span class="comment-text"><?php echo esc_html__( 'Comments ', 'univet' ) ?></span>
				<?php echo '(' . esc_html( get_comments_number() ) . ')' ?>
            </a>
			<?php if ( $divider ) {
				echo '<span class="meta-divider"></span>';
			} ?>
		<?php endif;
	}
}
