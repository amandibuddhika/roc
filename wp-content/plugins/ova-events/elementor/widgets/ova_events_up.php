<?php namespace ova_ovaev_elementor\Widgets;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly

class ova_events_up extends \Elementor\Widget_Base {

	public function get_name() {		
		return 'ova_events_up';
	}

	public function get_title() {
		return esc_html__( 'Events Upcoming', 'ovaev' );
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
					'default' => ''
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
						'ID'                	=> esc_html__( 'ID', 'ovaev' )			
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
				'show_thumbnail',
				[
					'label' 		=> esc_html__( 'Show Thumbnail', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ovaev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ovaev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_category',
				[
					'label' 		=> esc_html__( 'Show Category', 'ovaev' ),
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

			$this->add_control(
				'show_read_more',
				[
					'label'        => esc_html__( 'Show All Events Button', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
					'separator'    => 'before'
				]
			);

			$this->add_control(
				'text_read_more',
				[
					'label'       => esc_html__( 'All Events Button', 'ovaev' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => esc_html__( 'See All Events', 'ovaev' ),
					'condition' => [
						'show_read_more' => 'yes'
					]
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
				'label' 	=> esc_html__( ' Background Day Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .date-event .date' => 'background-color: {{VALUE}}'
				]
			]
		);

		$this->add_control(
			'event_type_color',
			[
				'label' 	=> esc_html__( 'Hover Events Type Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .post_cat .event_type:hover' => 'color: {{VALUE}}'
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
					'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .time-event svg ' => 'color: {{VALUE}}'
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

		$this->add_control(
			'AllEvent_color',
			[
				'label' 	=> esc_html__( 'Hover All Events Color', 'ovaev' ),
				'type' 		=> \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ovaev-event-element.version_2 .title-readmore .read-more:hover' => 'color: {{VALUE}};border-color: {{VALUE}}'
				]
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();
		$template = apply_filters( 'el_elementor_ova_event', 'elementor/ovaev_events_up.php' );

		ob_start();
		ovaev_get_template( $template, $settings );
		echo ob_get_clean();
	}
}