<?php
namespace ova_sev_elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class ova_archive_sev extends Widget_Base {

	public function get_name() {
		return 'ova_archive_sev';
	}

	public function get_title() {
		return __( 'Service Archive', 'ova-sev' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return [ 'ovasev' ];
	}

	public function get_script_depends() {
		return [ 'script-elementor' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'ova-sev' ),
			]
		);

			$args = array(
				'taxonomy' => 'cat_sev',
				'orderby' => 'name',
				'order'   => 'ASC'
			);

			$categories = get_categories($args);
			$catAll 	= array( 'all' => esc_html__( 'All categories', 'ova-sev' ) );
			$cate_array = array();
			if ($categories) {
				foreach ( $categories as $cate ) {
					$cate_array[$cate->slug] = $cate->cat_name;
				}
			} else {
				$cate_array[] = esc_html__( "No content Category found", "ova-sev" );
			}

			$this->add_control(
				'category',
				[
					'label'   => __( 'Category', 'ova-sev' ),
					'type'    => Controls_Manager::SELECT2,
					'multiple' 	=> true,
					'default' => 'all',
					'options' => array_merge( $catAll, $cate_array )
				]
			);

			$this->add_control(
				'total_count',
				[
					'label'   => __( 'Total', 'ova-sev' ),
					'type'    => Controls_Manager::NUMBER,
					'default' => 9
				]
			);

			$this->add_control(
				'number_column',
				[
					'label' 	=> esc_html__( 'Number Of Columns', 'ova-sev' ),
					'type' 		=> \Elementor\Controls_Manager::SELECT,
					'default' 	=> 'two_column',
					'options' 	=> [
						'two_column' 	=> esc_html__( '2 Columns', 'ova-sev' ),
						'three_column' 	=> esc_html__( '3 Columns', 'ova-sev' ),
						'four_column' 	=> esc_html__( '4 Columns', 'ova-sev' ),
					],
				]
			);

			$this->add_control(
				'orderby_post',
				[
					'label' => __( 'OrderBy', 'ova-sev' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'ID',
					'options' => [
						'ID'  => __( 'ID', 'ova-sev' ),
						'title'  => __( 'Title', 'ova-sev' ),
						'date'  => __( 'Date', 'ova-sev' ),
						'ova_sev_met_order_sev' => __( 'Custom Order', 'ova-sev' ),
					],
				]
			);

			$this->add_control(
				'order_post',
				[
					'label' => __( 'Order', 'ova-sev' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'ASC',
					'options' => [
						'ASC'  	=> __( 'Ascending', 'ova-sev' ),
						'DESC'  => __( 'Descending ', 'ova-sev' ),
					],
				]
			);

			$this->add_control(
				'show_icon',
				[
					'label' 		=> esc_html__( 'Show Main Icon', 'ova-sev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-sev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-sev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_gray_icon',
				[
					'label' 		=> esc_html__( 'Show Gray Icon', 'ova-sev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-sev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-sev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_title',
				[
					'label' 		=> esc_html__( 'Show Title', 'ova-sev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-sev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-sev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_excerpt',
				[
					'label' 		=> esc_html__( 'Show Excerpt', 'ova-sev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-sev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-sev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_readmore',
				[
					'label' 		=> esc_html__( 'Show Read More', 'ova-sev' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-sev' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-sev' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

		$this->end_controls_section();


		$this->start_controls_section(
			'section_icon',
			[
				'label' => __( 'Icon', 'ova-sev' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'color_icon',
			[
				'label' => __( 'Color', 'ova-sev' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .icon span::before' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'margin_icon',
			[
				'label' => __( 'Margin', 'ova-sev' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();


		$this->start_controls_section(
			'section_title',
			[
				'label' => __( 'Title', 'ova-framework' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .archive_sev .items .title a',
			]
		);

		$this->add_control(
			'color_title',
			[
				'label' => __( 'Color ', 'ova-framework' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .title a' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_title_hover',
			[
				'label' => __( 'Color hover', 'ova-framework' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .title a:hover' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'margin_title',
			[
				'label' => __( 'Margin', 'ova-framework' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();


		$this->start_controls_section(
			'section_excerpt',
			[
				'label' => __( 'Excerpt', 'ova-framework' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'excerpt_typography',
				'selector' => '{{WRAPPER}} .archive_sev .items .content-sub .excerpt',
			]
		);

		$this->add_control(
			'color_excerpt',
			[
				'label' => __( 'Color ', 'ova-framework' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .content-sub .excerpt' => 'color : {{VALUE}};',
				],
			]
		);


		$this->add_responsive_control(
			'margin_excerpt',
			[
				'label' => __( 'Margin', 'ova-framework' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .content-sub .excerpt' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_readmore',
			[
				'label' => __( 'Read More', 'ova-framework' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'readmore_typography',
				'selector' => '{{WRAPPER}} .archive_sev .items .content-sub .readmore',
			]
		);

		$this->add_control(
			'color_readmore',
			[
				'label' => __( 'Color ', 'ova-framework' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .content-sub .readmore' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_readmore_hover',
			[
				'label' => __( 'Color Hover', 'ova-framework' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .content-sub .readmore:hover' => 'color : {{VALUE}};',
				],
			]
		);


		$this->add_responsive_control(
			'margin_readmore',
			[
				'label' => __( 'Margin', 'ova-framework' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .content-sub .readmore' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon_hover',
			[
				'label' => __( 'Icon Hover', 'ova-framework' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'font_size_icon_hover',
			[
				'label' => __( 'Font Size', 'ova-framework' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .icon-hide span::before' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'color_icon_hover',
			[
				'label' => __( 'Color ', 'ova-framework' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .archive_sev .items .icon-hide span::before' => 'color : {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();


	}


	protected function render() {

		$settings = $this->get_settings();

		$template = apply_filters( 'el_elementor_ova_sev', 'elementor/ova_archive_sev.php' );

		ob_start();
		ovasev_get_template( $template, $settings );
		echo ob_get_clean();
		
	}
}
