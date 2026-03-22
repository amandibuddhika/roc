<?php namespace ova_ovaev_elementor\Widgets;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly

class ova_events_pro extends \Elementor\Widget_Base {

	public function get_name() {		
		return 'ova_events_pro';
	}

	public function get_title() {
		return esc_html__( 'Events Programs', 'ovaev' );
	}

	public function get_icon() {
		return 'eicon-featured-image';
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
				'label' => esc_html__( 'Content', 'ovaev' )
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
					'default' => '',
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
						'ID'                	=> esc_html__( 'ID', 'ovaev' ),			
						'ovaev_start_date_time' => esc_html__( 'Start Date', 'ovaev' )		
					]
				]
			);

			$this->add_control(
				'order',
				[
					'label'   => esc_html__( 'Order', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'DESC',
					'options' => [
						'DESC' => esc_html__( 'Descending', 'ovaev' ),
						'ASC'  => esc_html__( 'Ascending', 'ovaev' )
					]
				]
			);

			$this->add_control(
				'show_date',
				[
					'label' 		=> esc_html__( 'Show Date', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ovaev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ovaev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_title',
				[
					'label' 		=> esc_html__( 'Show Title', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ovaev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ovaev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_time',
				[
					'label' 		=> esc_html__( 'Show Full Date', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ovaev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ovaev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_venue',
				[
					'label' 		=> esc_html__( 'Show Location', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ovaev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ovaev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_button',
				[
					'label' 		=> esc_html__( 'Show More Details', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ovaev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ovaev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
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
			'day_color',
			[
				'label' => esc_html__( ' Day Color', 'ovaev' ),
				'type' 	=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .item-pro .date-event .date-month' => 'color: {{VALUE}}'
				]
			]
		);

		$this->add_control(
			'month_color',
			[
				'label' 	=> esc_html__( ' Month Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .item-pro .date-event .date-month .month' => 'color: {{VALUE}}'
				]
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' 	=> esc_html__( 'Hover Title Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .event_title a:hover' => 'color: {{VALUE}}'
				]
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label' 	=> esc_html__( 'Icon Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .item-pro .desc .event_post_pro .time-event-pro svg' => 'color: {{VALUE}}'
				]
			]
		);

		$this->add_control(
			'readmore_color',
			[
				'label' 	=> esc_html__( 'Hover More Detail Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .button_event .view_detail:hover' => 'background-color: {{VALUE}};border-color: {{VALUE}}'
				]
			]
		);
	}

	protected function render() {
		$settings = $this->get_settings();
		$template = apply_filters( 'el_elementor_ova_event', 'elementor/ovaev_events_pro.php' );

		ob_start();
		ovaev_get_template( $template, $settings );
		echo ob_get_clean();
	}
}