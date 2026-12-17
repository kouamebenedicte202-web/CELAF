<?php

namespace Univet\Customizer\Control;


use WP_Customize_Control;

if ( class_exists( 'WP_Customize_control' ) ) {
	class Sortable_Control extends WP_Customize_Control {
		public $type = 'rs-sortable';

		public string $separator = 'before';

		protected function render_content(): void {
			if ( empty( $this->choices ) ) {
				return;
			}

			$value = (array) $this->value();

			$rendered = [];

			?>
            <div class="rs-sortable-control">
				<?php if ( ! empty( $this->label ) ) : ?>
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $this->description ) ) : ?>
                    <span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>

                <ul class="sortable">
					<?php foreach ( $value as $choice_id ) : ?>
						<?php if ( isset( $this->choices[ $choice_id ] ) ) : ?>
                            <li
								<?php $this->input_attrs(); ?>
                                    class="rs-sortable-item"
                                    data-value="<?php echo esc_attr( $choice_id ); ?>"
                            >
                                <i class="dashicons dashicons-menu"></i>
                                <i class="dashicons dashicons-visibility visibility"></i>
								<?php echo esc_html( $this->choices[ $choice_id ] ); ?>
                            </li>
							<?php $rendered[] = $choice_id; ?>
						<?php endif; ?>
					<?php endforeach; ?>

					<?php foreach ( $this->choices as $choice_id => $label ) : ?>
						<?php if ( ! in_array( $choice_id, $rendered, true ) ) : ?>
                            <li
								<?php $this->input_attrs(); ?>
                                    class="rs-sortable-item invisible"
                                    data-value="<?php echo esc_attr( $choice_id ); ?>"
                            >
                                <i class="dashicons dashicons-menu"></i>
                                <i class="dashicons dashicons-visibility visibility"></i>
								<?php echo esc_html( $label ); ?>
                            </li>
						<?php endif; ?>
					<?php endforeach; ?>
                </ul>
            </div>
			<?php
		}
	}
}