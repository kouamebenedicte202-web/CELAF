<?php

namespace Univet\Customizer\Control;

use WP_Customize_Control;

if ( class_exists( 'WP_Customize_control' ) ) {
	class Heading_Control extends WP_Customize_Control {
		public $type = 'rs-heading';

		public string $separator = 'before';

		protected function render() {
			$id    = 'customize-control-' . str_replace( array( '[', ']' ), array( '-', '' ), $this->id );
			$class = 'customize-control customize-control-' . $this->type . ' separator-'. $this->separator;

			printf( '<li id="%s" class="%s">', esc_attr( $id ), esc_attr( $class ) );
			$this->render_content();
			echo '</li>';
		}
		
		protected function render_content(): void {
			?>
                <h2 class="customize-control-title"><?php echo esc_html( $this->label ); ?> </h2>
				<?php if($this->description) { ?>
                	<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php } ?>
			<?php
		}
	}
}