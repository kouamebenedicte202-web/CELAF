<?php

namespace RSAddons\Classes;

use RSAddons\Helpers\Config;

defined( 'ABSPATH' ) || die();

class Post_Types {

	private static array $class_cache = [];

	public function __construct() {
		add_action( 'init', [ $this, 'load_post_types' ] );
	}

	public function load_post_types(): void {
		$post_types          = Config::get_post_types_maps();
		$inactive_post_types = (array) get_option( Config::$inactive_post_types_key, [] );

		foreach ( $post_types as $key => $data ) {
			if ( in_array( $key, $inactive_post_types, true ) ) {
				continue;
			}

			$this->load_post_type( $key, $data );
		}
	}

	private function load_post_type( string $key, array $data ): void {
		$file_name  = $this->get_file_name( $key );
		$class_name = $this->get_class_name( $key );

		$file_path = RSADDONS_INCLUDES . 'post-types/' . $file_name;

		if ( ! file_exists( $file_path ) ) {
			return;
		}

		require_once $file_path;

		$full_class = "\\RSAddons\\PostTypes\\{$class_name}";

		if ( ! class_exists( $full_class ) ) {
			return;
		}

		new $full_class();
	}

	private function get_file_name( string $key ): string {
		if ( ! isset( self::$class_cache[ 'files' ][ $key ] ) ) {
			self::$class_cache[ 'files' ][ $key ] = 'class-' . str_replace( '_', '-', $key ) . '.php';
		}

		return self::$class_cache[ 'files' ][ $key ];
	}

	private function get_class_name( string $key ): string {
		if ( ! isset( self::$class_cache[ 'classes' ][ $key ] ) ) {
			$normalized = str_replace( '-', '_', $key );

			$parts = explode( '_', $normalized );
			$parts = array_map( 'ucfirst', $parts );

			self::$class_cache[ 'classes' ][ $key ] = implode( '_', $parts );
		}

		return self::$class_cache[ 'classes' ][ $key ];
	}
}