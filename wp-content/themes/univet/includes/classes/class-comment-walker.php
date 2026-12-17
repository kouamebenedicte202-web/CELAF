<?php

namespace Univet\Classes;

use Walker_Comment;

defined( 'ABSPATH' ) || exit;

class Comment_Walker extends Walker_Comment {

	public function start_el( &$output, $data_object, $depth = 0, $args = [], $current_object_id = 0 ): void {
		$depth ++;
		$GLOBALS[ 'comment_depth' ] = $depth;
		$GLOBALS[ 'comment' ]       = $data_object;

		ob_start();

		if ( ! empty( $args[ 'callback' ] ) ) {
			call_user_func( $args[ 'callback' ], $data_object, $args, $depth );
			$output .= ob_get_clean();

			return;
		}

		if ( ( 'pingback' == $data_object->comment_type || 'trackback' == $data_object->comment_type ) && $args[ 'short_ping' ] ) {
			$this->ping( $data_object, $depth, $args );
		} else {
			$this->comment( $data_object, $depth, $args );
		}

		$output .= ob_get_clean();
	}

	protected function ping( $comment, $depth, $args ): void { ?>
        <li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
            <div class="comment-body" id="div-comment-<?php comment_ID() ?>">
                <div class="comment-content">
                    <div class="author-info">
                        <h5 class="name"><?php printf( '%s', get_comment_author_link() ) ?></h5>
                        <span class="date"><?php printf( '%1$s', get_comment_date() ) ?></span>
                    </div>
                    <div class="comment-text">
                        <?php comment_text() ?>
                    </div>
                </div>
            </div>
	<?php }

	protected function comment( $comment, $depth, $args ): void {
		$max_depth_comment    = min( $args[ 'max_depth' ], 4 );
		$GLOBALS[ 'comment' ] = $comment;
		?>
        <li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
            <div id="comment-<?php comment_ID(); ?>" class="comment-body">
                <div class="comment-avatar">
                    <?php echo get_avatar( $comment->comment_author_email, 100 ); ?>
                </div>
                <div class="comment-content">
                    <h6 class="name">
                        <?php printf( '%s', get_comment_author_link() ) ?>
                        <span class="date"><?php printf( '%1$s', get_comment_date() ) ?></span>
                    </h6>
                    <div class="comment-text">
                        <?php if ( $comment->comment_approved == '0' ): ?>
                            <p><?php esc_html_e( 'Your comment is awaiting moderation.', 'univet' ); ?></p>
                        <?php endif; ?>

                        <?php comment_text() ?>
                    </div>
                    <?php
                    comment_reply_link( array_merge( $args, [
                        'depth'      => $depth,
                        'reply_text' => esc_html__( 'Reply', 'univet' ) . '<i class="ri-reply-line"></i>',
                        'max_depth'  => $max_depth_comment,
                    ] ) );
                    ?>
                </div>
            </div>
		<?php
	}
}
