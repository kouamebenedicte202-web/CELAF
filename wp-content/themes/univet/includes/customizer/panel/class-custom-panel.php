<?php

namespace Univet\Customizer;

use WP_Customize_Panel;

if ( class_exists( 'WP_Customize_Panel' ) ) {
	class Custom_Panel extends WP_Customize_Panel {
		public $panel;

		public $priority = 100;

		public $type = 'rs-custom-panel';

		public function json(): array {
			$array                            = wp_array_slice_assoc( (array) $this, [ 'id', 'description', 'priority', 'type', 'panel' ] );
			$array[ 'title' ]                 = html_entity_decode( $this->title, ENT_QUOTES, get_bloginfo( 'charset' ) );
			$array[ 'content' ]               = $this->get_content();
			$array[ 'active' ]                = $this->active();
			$array[ 'instanceNumber' ]        = $this->instance_number;
			$array[ 'autoExpandSoleSection' ] = $this->auto_expand_sole_section;

			return $array;
		}
	}
}