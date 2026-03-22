<?php namespace ova_ovaev_elementor\Widgets;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly

class ova_events_slide extends \Elementor\Widget_Base {

	public function get_name() {		
		return 'ova_events_slide';
	}

	public function get_title() {
		return esc_html__( 'Events Slide', 'ovaev' );
	}

	public function get_icon() {
		return 'eicon-post-slider';
	}

	public function get_categories() {
		return [ 'ovaev' ];
	}

	public function get_script_depends() {
		wp_enqueue_style( 'owl-carousel', OVAEV_PLUGIN_URI.'assets/libs/owl-carousel/assets/owl.carousel.min.css' );
		wp_enqueue_script( 'owl-carousel', OVAEV_PLUGIN_URI.'assets/libs/owl-carousel/owl.carousel.min.js', array('jquery'), false, true );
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
						'past'     	=> esc_html__( 'Past', 'ovaev' ),
					],
					'default' => '',
				]
			);


			$this->add_control(
				'column',
				[
					'label' 	=> esc_html__( 'Column', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::SELECT,
					'default' 	=> 'two_column',
					'options' 	=> [
						'two_column' 	=> esc_html__( 'Two Columns', 'ovaev' ),
						'three_column' 	=> esc_html__( 'Three Columns', 'ovaev' ),
 					],
 					'condition' => [
 						'version' => 'version_2'
 					]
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
	
		$this->end_controls_section();

		$this->start_controls_section(
			'section_additional_options',
			[
				'label' => esc_html__( 'Additional Options', 'ovaev' )
			]
		);

			$this->add_control(
				'margin_items',
				[
					'label'   => esc_html__( 'Margin Right Items', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 30
				]
				
			);

			$this->add_control(
				'item_number',
				[
					'label'       => esc_html__( 'Item Number', 'ovaev' ),
					'type'        => \Elementor\Controls_Manager::NUMBER,
					'description' => esc_html__( 'Number Item', 'ovaev' ),
					'default'     => 3
				]
			);

			$this->add_control(
				'slides_to_scroll',
				[
					'label'       => esc_html__( 'Slides to Scroll', 'ovaev' ),
					'type'        => \Elementor\Controls_Manager::NUMBER,
					'description' => esc_html__( 'Set how many slides are scrolled per swipe.', 'ovaev' ),
					'default'     => 1
				]
			);

			$this->add_control(
				'pause_on_hover',
				[
					'label'   => esc_html__( 'Pause on Hover', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SWITCHER,
					'default' => 'yes',
					'options' => [
						'yes' => esc_html__( 'Yes', 'ovaev' ),
						'no'  => esc_html__( 'No', 'ovaev' )
					],
					'frontend_available' => true
				]
			);


			$this->add_control(
				'infinite',
				[
					'label'   => esc_html__( 'Infinite Loop', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SWITCHER,
					'default' => 'yes',
					'options' => [
						'yes' => esc_html__( 'Yes', 'ovaev' ),
						'no'  => esc_html__( 'No', 'ovaev' )
					],
					'frontend_available' => true
				]
			);

			$this->add_control(
				'autoplay',
				[
					'label'   => esc_html__( 'Autoplay', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SWITCHER,
					'default' => 'yes',
					'options' => [
						'yes' => esc_html__( 'Yes', 'ovaev' ),
						'no'  => esc_html__( 'No', 'ovaev' )
					],
					'frontend_available' => true
				]
			);

			$this->add_control(
				'autoplay_speed',
				[
					'label'     => esc_html__( 'Autoplay Speed', 'ovaev' ),
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'default'   => 3000,
					'step'      => 500,
					'condition' => [
						'autoplay' => 'yes'
					],
					'frontend_available' => true
				]
			);

			$this->add_control(
				'smartspeed',
				[
					'label'   => esc_html__( 'Smart Speed', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 500
				]
			);

			$this->add_control(
				'dot_control',
				[
					'label'   => esc_html__( 'Show Dots', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SWITCHER,
					'default' => 'no',
					'options' => [
						'yes' => esc_html__( 'Yes', 'ovaev' ),
						'no'  => esc_html__( 'No', 'ovaev' )
					],
					'frontend_available' => true
				]
			);

			$this->add_control(
				'nav_control',
				[
					'label'   => esc_html__( 'Show Nav', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SWITCHER,
					'default' => 'yes',
					'options' => [
						'yes' => esc_html__( 'Yes', 'ovaev' ),
						'no'  => esc_html__( 'No', 'ovaev' )
					],
					'frontend_available' => true
				]
			);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();
		$template = apply_filters( 'el_elementor_ova_event_slide', 'elementor/ova_events_slide_temp.php' );

		ob_start();
		ovaev_get_template( $template, $settings );
		echo ob_get_clean();
	}
}