<?php

namespace Univet\Customizer\Control;

use WP_Customize_Control;

if ( class_exists( 'WP_Customize_control' ) ) {
	class Dimensions_Control extends WP_Customize_Control {
		public $type = 'rs-dimensions';

		protected function render_content(): void {
			$value  = $this->value();
			$values = [ 'top' => '', 'right' => '', 'bottom' => '', 'left' => '' ];
			if ( ! empty( $value ) ) {
				$parts = explode( ' ', $value );

				foreach ( [ 'top', 'right', 'bottom', 'left' ] as $i => $side ) {
					if ( isset( $parts[ $i ] ) ) {
						$values[ $side ] = rtrim( $parts[ $i ], 'px' );
					}
				}
			}
			?>
            <div class="rs-dimensions-control">
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<span class="dimensions-wrapper">
					<input type="number" class="dimension-input" placeholder="<?php echo esc_attr__( 'Top', 'univet' ); ?>" data-key="top" value="<?php echo esc_attr( $values['top'] ); ?>">
					<input type="number" class="dimension-input" placeholder="<?php echo esc_attr__( 'Right', 'univet' ); ?>" data-key="right" value="<?php echo esc_attr( $values['right'] ); ?>">
					<input type="number" class="dimension-input" placeholder="<?php echo esc_attr__( 'Bottom', 'univet' ); ?>" data-key="bottom" value="<?php echo esc_attr( $values['bottom'] ); ?>">
					<input type="number" class="dimension-input" placeholder="<?php echo esc_attr__( 'Left', 'univet' ); ?>" data-key="left" value="<?php echo esc_attr( $values['left'] ); ?>">
					<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr( $value ); ?>">
				</span>
			</div>
			<?php
		}
	}
}
