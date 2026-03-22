<?php namespace ova_ovaev_elementor\Widgets;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly

class ova_events_list extends \Elementor\Widget_Base {

	public function get_name() {		
		return 'ova_events_list';
	}

	public function get_title() {
		return esc_html__( 'Events List', 'ovaev' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return [ 'ovaev' ];
	}

	protected function register_controls() {
		// Get event types
		$types = get_categories([
			'taxonomy' 	=> 'event_type',
           	'orderby' 	=> 'name',
           	'order'   	=> 'ASC'
		]);

		// Event types
		$event_types = [ 'all' => esc_html__( 'All categories', 'ovaev' ) ];

		if ( !empty( $types ) && is_array( $types ) ) {
			foreach ( $types as $type ) {
				$event_types[$type->slug] = $type->cat_name;
			}
		}

		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'ovaev' ),
			]
		);

			$this->add_control(
				'category',
				[
					'label'   	=> esc_html__( 'Category', 'ovaev' ),
					'type'    	=> \Elementor\Controls_Manager::SELECT2,
					'multiple' 	=> true,
					'default' 	=> 'all',
					'options' 	=> $event_types
				]
			);

			$this->add_control(
				'total_count',
				[
					'label'   => esc_html__( 'Post Total', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'min'     => 1,
					'default' => 3
				]
			);

			$this->add_control(
				'time_event',
				[
					'label'   => esc_html__( 'Choose time', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						''     		=> esc_html__( 'All', 'ovaev' ),
						'current'  	=> esc_html__( 'Current', 'ovaev' ),
						'upcoming' 	=> esc_html__( 'Upcoming', 'ovaev' ),
						'past'     	=> esc_html__( 'Past', 'ovaev' )
					],
					'default'   => ''
				]
			);

			$this->add_control(
				'order_by',
				[
					'label'   => esc_html__( 'Order By', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'title',
					'options' => [
						'title'             	=> esc_html__( 'Title', 'ovaev' ),
						'event_custom_sort' 	=> esc_html__( 'Custom Sort', 'ovaev' ),
						'ovaev_start_date_time' => esc_html__( 'Start Date', 'ovaev' ),
						'ID' 					=> esc_html__( 'ID', 'ovaev' )				
					],
				]
			);

			$this->add_control(
				'order',
				[
					'label'   	=> esc_html__( 'Order', 'ovaev' ),
					'type'    	=> \Elementor\Controls_Manager::SELECT,
					'default' 	=> 'DESC',
					'options' 	=> [
						'DESC' 	=> esc_html__( 'Descending', 'ovaev' ),
						'ASC'  	=> esc_html__( 'Ascending', 'ovaev' )
					]
				]
			);

			$this->add_control(
				'show_title',
				[
					'label'        => esc_html__( 'Show Heading', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
					'separator'    => 'before'
				]
			);

			$this->add_control(
				'title',
				[
					'label'       => esc_html__( 'Heading', 'ovaev' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => esc_html__( 'Meetings', 'ovaev' ),
					'condition'   => [
						'show_title' => 'yes'
					]
				]
			);

			$this->add_control(
				'show_date',
				[
					'label'        => esc_html__( 'Show Date', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes'
				]
			);

			$this->add_control(
				'show_event_title',
				[
					'label'        => esc_html__( 'Show Title', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes'
				]
			);
			
		$this->end_controls_section();

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Style', 'ovaev' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_STYLE
			]
		);

		$this->add_control(
			'heading_color',
			[
				'label' 	=> esc_html__( ' Heading Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev_list .title-event' => 'color: {{VALUE}} !important'
				]
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' 		=> 'title_typography',
				'selector' 	=> '{{WRAPPER}} .ovaev_list .title-event'
			]
		);

		$this->add_control(
			'back_heading_color',
			[
				'label' 	=> esc_html__( ' Background Heading Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev_list .title-event' => 'background-color: {{VALUE}}'
				]
			]
		);

		$this->add_control(
			'day_color',
			[
				'label' 	=> esc_html__( '  Day Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev_list .event-list .date-event span' => 'color: {{VALUE}}'
				]
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' 		=> 'title2_typography',
				'selector' 	=> '{{WRAPPER}} .ovaev_list .event-list .date-event span'
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' 	=> esc_html__( 'Title Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev_list .event-list .event_title a' => 'color: {{VALUE}}'
				]
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' 		=> 'title3_typography',
				'selector' 	=> '{{WRAPPER}} .ovaev_list .event-list .event_title a'
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label' 	=> esc_html__( 'Hover Title Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev_list .event-list .event_title a:hover' => 'color: {{VALUE}}'
				]
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();
		$template = apply_filters( 'el_elementor_ova_event', 'elementor/ovaev_events_list.php' );

		ob_start();
		ovaev_get_template( $template, $settings );
		echo ob_get_clean();
	}
}