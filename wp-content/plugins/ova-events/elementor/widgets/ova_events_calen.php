<?php namespace ova_ovaev_elementor\Widgets;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly

class ova_events_calen extends \Elementor\Widget_Base {
	
	public function get_name() {		
		return 'ova_events_calen';
	}

	public function get_title() {
		return esc_html__( 'Calendar', 'ovaev' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return [ 'ovaev' ];
	}

	public function get_script_depends() {
		wp_enqueue_script( 'moment', OVAEV_PLUGIN_URI.'assets/libs/calendar/moment.min.js',  array('jquery'), true, false );
		wp_enqueue_script( 'clndr', OVAEV_PLUGIN_URI.'assets/libs/calendar/clndr.min.js',  array('jquery'), true, false );
		
		return [ 'script-elementor' ];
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
					'label'   => esc_html__( 'Category', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'all',
					'options' => $event_types
				]
			);

			$this->add_control(
				'title',
				[
					'label' 	=> esc_html__( 'Heading', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::TEXT,
					'default' 	=> esc_html__( 'Public Meeting', 'ovaev' )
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
				'week_start_on',
				[
					'label'   => esc_html__( 'Week Starts On', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => '0',
					'options' => [
						'0' => esc_html__( 'Sunday', 'ovaev' ),
						'1' => esc_html__( 'Monday', 'ovaev' ),
						'2' => esc_html__( 'Tuesday', 'ovaev' ),
						'3' => esc_html__( 'Wednesday', 'ovaev' ),
						'4' => esc_html__( 'Thursday', 'ovaev' ),
						'5' => esc_html__( 'Friday', 'ovaev' ),
						'6' => esc_html__( 'Saturday', 'ovaev' )
					]
				]
			);

			$this->add_control(
				'days_of_the_week',
				[
					'label'       => esc_html__( 'Days Of The Week', 'ovaev' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => 'S|M|T|W|T|F|S'
				]
			);
			
		$this->end_controls_section();

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Heading', 'ovaev' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_STYLE
			]
		);
			$this->add_control(
				'heading_color',
				[
					'label' 	=> esc_html__( 'Heading Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .title_event_calen' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'title_typography',
					'selector' 	=> '{{WRAPPER}} .title_event_calen'
				]
			);

			$this->add_control(
				'back_heading_color',
				[
					'label' 	=> esc_html__( 'Background Heading Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .title_event_calen' => 'background-color: {{VALUE}}'
					]
				]
			);

		$this->end_controls_section();

		// Calendar style
		$this->start_controls_section(
			'section_calendar_style',
			[
				'label' => esc_html__( 'Calendar', 'ovaev' ),
				'tab' 	=> \Elementor\Controls_Manager::TAB_STYLE
			]
		);

			//Header
			$this->add_control(
				'bg_header',
				[
					'label' 	=> esc_html__( 'Background Header', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .cal1 .clndr .clndr-controls' => 'background-color: {{VALUE}}'
					]
				]
			);

			$this->add_control(
				'color_header',
				[
					'label' 	=> esc_html__( 'Color Header', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .cal1 .clndr .clndr-controls' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'header_typography',
					'selector' 	=> '{{WRAPPER}} .cal1 .clndr .clndr-controls'
				]
			);

			// Arrow
			$this->start_controls_tabs( 'tabs_arrow_style' );

		        $this->start_controls_tab(
		            'tab_arrow_normal',
		            [
		                'label' => esc_html__( 'Normal', 'ova_framework' )
		            ]
		        );

			        $this->add_control(
						'color_arrow_normal',
						[
							'label' 	=> esc_html__( 'Color Arrow', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-controls .clndr-control-button .clndr-previous-button:before' => 'color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-controls .clndr-control-button .clndr-next-button:after' 	   => 'color: {{VALUE}}'
							]
						]
					);

    			$this->end_controls_tab();

		        $this->start_controls_tab(
		            'tab_arrow_hover',
		            [
		                'label' => esc_html__( 'Hover', 'ova_framework' )
		            ]
		        );

		        	$this->add_control(
						'color_arrow_hover',
						[
							'label' 	=> esc_html__( 'Color Arrow', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-controls .clndr-control-button .clndr-previous-button:hover:before' => 'color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-controls .clndr-control-button .clndr-next-button:hover:after' 	 => 'color: {{VALUE}}'
							]
						]
					);
   
		        $this->end_controls_tab();

	        $this->end_controls_tabs();

	        // Header day
	        $this->add_control(
				'color_header_day',
				[
					'label' 	=> esc_html__( 'Color Header Day', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .cal1 .clndr .clndr-table .header-days .header-day' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_control(
				'color_day',
				[
					'label' 	=> esc_html__( 'Color Number Day', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day .day-contents' => 'color: {{VALUE}}'
					]
				]
			);

			// Background day
			$this->start_controls_tabs( 'tabs_day_style' );

				$this->start_controls_tab(
		            'tab_day_normal',
		            [
		                'label' => esc_html__( 'Normal', 'ova_framework' )
		            ]
		        );

					$this->add_control(
						'bg_to_day',
						[
							'label' 	=> esc_html__( 'Background To Day', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.today' 	 => 'background-color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.my-today' => 'background-color: {{VALUE}}'
							]
						]
					);

					$this->add_control(
						'bg_event_day',
						[
							'label' 	=> esc_html__( 'Background Event Day', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.event' 	 => 'background-color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.my-event' => 'background-color: {{VALUE}}'
							]
						]
					);

		        $this->end_controls_tab();

		        $this->start_controls_tab(
		            'tab_day_hover',
		            [
		                'label' => esc_html__( 'Hover', 'ova_framework' )
		            ]
		        );

					$this->add_control(
						'bg_to_day_hover',
						[
							'label' 	=> esc_html__( 'Background To Day', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.today:hover' 	=> 'background-color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.my-today:hover' 	=> 'background-color: {{VALUE}}'
							]
						]
					);

					$this->add_control(
						'color_to_day_hover',
						[
							'label' 	=> esc_html__( 'Color To Day', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.today:hover .day-contents' 	=> 'color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.my-today:hover .day-contents' => 'color: {{VALUE}}'
							]
						]
					);

					$this->add_control(
						'bg_event_day_hover',
						[
							'label' 	=> esc_html__( 'Background Event Day', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.event:hover' 	=> 'background-color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.my-event:hover' 	=> 'background-color: {{VALUE}}'
							]
						]
					);

					$this->add_control(
						'color_event_day_hover',
						[
							'label' 	=> esc_html__( 'Color Event Day', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.event:hover .day-contents' 	 => 'color: {{VALUE}}',
								'{{WRAPPER}} .cal1 .clndr .clndr-table tr .day.my-event:hover .day-contents' => 'color: {{VALUE}}'
							]
						]
					);

		        $this->end_controls_tab();

	        $this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();
		$template = apply_filters( 'el_elementor_ova_event', 'elementor/ovaev_events_calen.php' );

		ob_start();
		ovaev_get_template( $template, $settings );
		echo ob_get_clean();
	}
}