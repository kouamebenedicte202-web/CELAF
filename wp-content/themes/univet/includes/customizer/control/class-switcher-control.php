<?php

namespace Univet\Customizer\Control;

use WP_Customize_Control;

if ( class_exists( 'WP_Customize_Control' ) ) {
	class Switcher_Control extends WP_Customize_Control {
		public $type = 'rs-switcher';

		public string $on_label;

		public string $off_label;

		protected function render_content(): void {
			$on_label  = $this->on_label ?? __( 'Yes', 'univet' );
			$off_label = $this->off_label ?? __( 'No', 'univet' );
			?>
            <div class="rs-switcher-control">
                <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>

				<?php if ( $this->description ) : ?>
                    <span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>

                <div class="rs-switch-wrapper">
                    <span class="rs-switch-label rs-switch-label--off"><?php echo esc_html( $off_label ); ?></span>
                    <span class="rs-switch">
                        <input
                                type="checkbox"
                                id="<?php echo esc_attr( $this->id ); ?>"
                                value="1"
                                <?php
                                $this->link();
                                checked( $this->value(), 1 );
                                ?>
                        />

                        <label for="<?php echo esc_attr( $this->id ); ?>"></label>
                    </span>
                    <span class="rs-switch-label rs-switch-label--on"><?php echo esc_html( $on_label ); ?></span>
                </div>
            </div>
			<?php
		}
	}
}
