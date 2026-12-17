<?php

namespace RSAddons\Helpers;

defined( 'ABSPATH' ) || die();

class Config {

	public static string $inactive_widgets_key = 'rs_inactive_widgets';

	public static string $inactive_extensions_key = 'rs_inactive_extensions';

	public static string $inactive_post_types_key = 'rs_inactive_post_types';

	public static function get_widgets_map(): array {
		return [
			'heading'             => [
				'title' => __( 'RS Heading', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'button'              => [
				'title' => __( 'RS Button', 'univet-addons' ),
				'css'   => false,
				'js'    => false,
			],
			'image'               => [
				'title' => __( 'RS Image', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'feature-list'        => [
				'title' => __( 'RS Feature List', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'iconbox'             => [
				'title' => __( 'RS Icon Box', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'gallery-slider'      => [
				'title' => __( 'RS Gallery', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'divider'             => [
				'title' => __( 'RS Divider', 'univet-addons' ),
				'css'   => false,
				'js'    => false,
			],
			'notice'              => [
				'title' => __( 'RS Notice', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'programs'            => [
				'title' => __( 'RS Programs', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'programs-directory'  => [
				'title' => __( 'RS Programs Directory', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'academic-card'       => [
				'title' => __( 'RS Academic Card', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'academic-filter'     => [
				'title' => __( 'RS Academic Filter', 'univet-addons' ),
				'css'   => true,
				'js'    => true,
			],
			'research'            => [
				'title' => __( 'RS Research', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'events'              => [
				'title' => __( 'RS Events', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'event-meta'          => [
				'title' => __( 'RS Event Meta', 'univet-addons' ),
				'css'   => false,
				'js'    => false,
			],
			'faculty-members'     => [
				'title' => __( 'RS Faculty Members', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'alumni'              => [
				'title' => __( 'RS Alumni', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'blog-posts'          => [
				'title' => __( 'RS Blog Posts', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'cf7'                 => [
				'title' => __( 'RS Contact Form 7', 'univet-addons' ),
				'css'   => true,
				'js'    => true,
			],
			'social-icons'        => [
				'title' => __( 'RS Social Icons', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'video'               => [
				'title' => __( 'RS Video', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'counter'             => [
				'title' => __( 'RS Counter', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'testimonial-slider'  => [
				'title' => __( 'RS Testimonial', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'service-list'        => [
				'title' => __( 'RS Service List', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
			'gsap-marquee-slider' => [
				'title' => __( 'RS GSAP Marquee Slider', 'univet-addons' ),
				'css'   => true,
				'js'    => false,
			],
		];
	}

	public static function get_extensions_map(): array {
		return [
			'custom-css'        => [ 'title' => __( 'RS Custom CSS', 'univet-addons' ) ],
			'link-anything'     => [ 'title' => __( 'RS Link Anything', 'univet-addons' ) ],
			'section-style'     => [ 'title' => __( 'RS Section Style', 'univet-addons' ) ],
			'aos-animation'     => [ 'title' => __( 'RS AOS Animation', 'univet-addons' ) ],
			'gsap-interaction'  => [ 'title' => __( 'RS GSAP Interaction', 'univet-addons' ) ],
			'heading-split-ani' => [ 'title' => __( 'RS Heading Split Animation', 'univet-addons' ) ],
			'widgets-extender'  => [ 'title' => __( 'RS Widgets Extender', 'univet-addons' ) ],
		];
	}

	public static function get_post_types_maps(): array {
		return [
			'faculty'        => [ 'title' => __( 'Faculties', 'univet-addons' ) ],
			'department'     => [ 'title' => __( 'Departments', 'univet-addons' ) ],
			'program'        => [ 'title' => __( 'Programs', 'univet-addons' ) ],
			'faculty_member' => [ 'title' => __( 'Faculty Members', 'univet-addons' ) ],
			'notice'         => [ 'title' => __( 'Notices', 'univet-addons' ) ],
			'research'       => [ 'title' => __( 'Researches', 'univet-addons' ) ],
			'alumni'         => [ 'title' => __( 'Alumni', 'univet-addons' ) ],
			'career'         => [ 'title' => __( 'Careers', 'univet-addons' ) ],
			'event'          => [ 'title' => __( 'Events', 'univet-addons' ) ],
		];
	}

	public static function get_vendor_assets(): array {
		return [
			'rs-parallax'           => [
				'type'    => 'script',
				'path'    => 'parallax/parallax-effect.min.js',
				'version' => RSADDONS_VERSION,
				'deps'    => [],
			],
			'rs-swiper-style'       => [
				'type'    => 'style',
				'handle'  => 'rs-swiper',
				'path'    => 'rs-swiper/rs-swiper.min.css',
				'version' => '11.1.15',
				'deps'    => [],
			],
			'rs-swiper-script'      => [
				'type'    => 'script',
				'handle'  => 'rs-swiper',
				'path'    => 'rs-swiper/rs-swiper.min.js',
				'version' => '11.1.15',
				'deps'    => [],
			],
			'flatpickr-style'       => [
				'type'    => 'style',
				'handle'  => 'flatpickr',
				'path'    => 'flatpickr/flatpickr.min.css',
				'version' => '4.6.13',
				'deps'    => [],
			],
			'flatpickr-script'      => [
				'type'    => 'script',
				'handle'  => 'flatpickr',
				'path'    => 'flatpickr/flatpickr.min.js',
				'version' => '4.6.13',
				'deps'    => [],
			],
			'magnific-popup-style'  => [
				'type'    => 'style',
				'handle'  => 'magnific-popup',
				'path'    => 'magnific-popup/magnific-popup.css',
				'version' => '1.1.0',
				'deps'    => [],
			],
			'magnific-popup-script' => [
				'type'    => 'script',
				'handle'  => 'magnific-popup',
				'path'    => 'magnific-popup/magnific-popup.min.js',
				'version' => '1.1.0',
				'deps'    => [],
			],
			'jquery-appear'         => [
				'type'    => 'script',
				'path'    => 'jquery-appear/jquery.appear.min.js',
				'version' => RSADDONS_VERSION,
				'deps'    => [ 'jquery' ],
			],
			'odometer-style'        => [
				'type'    => 'style',
				'handle'  => 'odometer',
				'path'    => 'odometer/odometer.min.css',
				'version' => '0.4.8',
				'deps'    => [],
			],
			'odometer-script'       => [
				'type'    => 'script',
				'handle'  => 'odometer',
				'path'    => 'odometer/odometer.min.js',
				'version' => '0.4.8',
				'deps'    => [ 'jquery-appear' ],
			],
			'aos-style'             => [
				'type'    => 'style',
				'handle'  => 'aos',
				'path'    => 'aos/aos.min.css',
				'version' => '2.3.1',
				'deps'    => [],
			],
			'aos-script'            => [
				'type'    => 'script',
				'handle'  => 'aos',
				'path'    => 'aos/aos.min.js',
				'version' => '2.3.1',
				'deps'    => [],
			],
			'gsap'                  => [
				'type'    => 'script',
				'path'    => 'gsap/gsap.min.js',
				'version' => '3.5.0',
				'deps'    => [],
			],
			'scroll-trigger'        => [
				'type'    => 'script',
				'path'    => 'gsap/scroll-trigger.min.js',
				'version' => '3.10.5',
				'deps'    => [ 'gsap' ],
			],
			'split-text'            => [
				'type'    => 'script',
				'path'    => 'gsap/splitText.min.js',
				'version' => '3.6.1',
				'deps'    => [ 'gsap' ],
			],
			'tween-max'             => [
				'type'    => 'script',
				'path'    => 'gsap/tween-max.min.js',
				'version' => '1.20.3',
				'deps'    => [ 'gsap' ],
			],
		];
	}
}