<?php

namespace RSAddons\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use RSAddons\Abstracts\Widget_Base;
use RSAddons\Traits\Event_Date_Format;

defined( 'ABSPATH' ) || die();

class Event_Meta extends Widget_Base {

	use Event_Date_Format;

	public function get_title(): string {
		return esc_html__( 'RS Event Meta', 'univet-addons' );
	}

	public function widget_keywords(): array {
		return [ 'events', 'event information' ];
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_general_content',
			[
				'label' => esc_html__( 'Content', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'event_id',
			[
				'label'       => esc_html__( 'Event', 'univet-addons' ),
				'type'        => Controls_Manager::SELECT,
				'label_block' => true,
				'options'     => $this->select_events(),
				'default'     => 'current_id',
			]
		);

		$this->register_event_date_format_controls();

		$this->add_control(
			'show_icon',
			[
				'label'        => esc_html__( 'Show Icon', 'univet-addons' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'univet-addons' ),
				'label_off'    => esc_html__( 'No', 'univet-addons' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_event_style',
			[
				'label' => esc_html__( 'Event List', 'univet-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'list_space',
			[
				'label'      => esc_html__( 'Item Spacing', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-event-meta' => 'gap: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->add_control(
			'list_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-event-meta li' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'list_typo',
				'label'    => esc_html__( 'Typography', 'univet-addons' ),
				'selector' => '{{WRAPPER}} .rs-event-meta li',
			]
		);

		$this->add_control(
			'icon_style_heading',
			[
				'label'     => esc_html__( 'Icon', 'univet-addons' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Color', 'univet-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rs-event-meta li i' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'univet-addons' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'custom' ],
				'selectors'  => [
					'{{WRAPPER}} .rs-event-meta i' => 'font-size: {{SIZE}}{{UNIT}}',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();

		$event_id = '';

		if ( 'current_id' === $settings[ 'event_id' ] ) {
			$event_id = get_the_ID();
		} else {
			$event_id = $settings[ 'event_id' ];
		}

		if ( 'event' !== get_post_type( $event_id ) ) {
			return;
		}

		$show_icon   = 'yes' === $settings[ 'show_icon' ];
		$date_format = $this->get_event_date_format( $settings );
		$time_format = $this->get_event_time_format( $settings );
		?>
        <ul class="rs-event-meta">
            <li>
				<?php
				if ( $show_icon ) {
					echo '<i class="ri-calendar-line"></i>';
				}
				$dates            = [];
				$event_date_r     = get_post_meta( $event_id, 'rs_event_date', true );
				$event_date       = $this->format_event_date( $event_date_r, $date_format );
				$event_end_date_r = get_post_meta( $event_id, 'rs_event_end_date', true );
				$event_end_date   = $this->format_event_date( $event_end_date_r, $date_format );
				if ( $event_date ) {
					$dates[] = $event_date;
				}
				if ( $event_end_date && $event_end_date !== $event_date ) {
					$dates[] = $event_end_date;
				}
				if ( $dates ) {
					echo esc_html( implode( ' - ', $dates ) );
				}
				?>
            </li>
            <li>
				<?php
				if ( $show_icon ) {
					echo '<i class="ri-time-line"></i>';
				}
				$event_start_time = $this->format_event_time( get_post_meta( $event_id, 'rs_event_start_time', true ), $time_format );
				$event_end_time   = $this->format_event_time( get_post_meta( $event_id, 'rs_event_end_time', true ), $time_format );
				$times            = [];
				if ( $event_start_time ) {
					$times[] = $event_start_time;
				}
				if ( $event_end_time ) {
					$times[] = $event_end_time;
				}
				if ( $times ) {
					echo esc_html( implode( ' - ', $times ) );
				}
				?>
            </li>
            <li>
				<?php
				if ( $show_icon ) {
					echo '<i class="ri-map-2-line"></i>';
				}
				$location = get_post_meta( $event_id, 'rs_event_location', true );
				if ( $location ) {
					echo esc_html( $location );
				}
				?>
            </li>
        </ul>
		<?php
	}

	private function select_events(): array {
		$args = [
			'post_type'      => 'event',
			'posts_per_page' => - 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		];

		$query_query = get_posts( $args );

		$posts = [
			'current_id' => esc_html__( 'Current Event', 'univet-addons' ),
		];

		if ( $query_query ) {
			foreach ( $query_query as $query ) {
				$posts[ $query->ID ] = $query->post_title;
			}
		}

		return $posts;
	}
}