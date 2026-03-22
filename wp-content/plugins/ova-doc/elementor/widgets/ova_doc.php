<?php
namespace ova_doc_elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Core\Schemes\Typography;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes\Color;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class ova_doc extends Widget_Base {

	public function get_name() {
		return 'ova_doc';
	}

	public function get_title() {
		return __( 'Document', 'ova-doc' );
	}

	public function get_icon() {
		return 'eicon-document-file';
	}

	public function get_categories() {
		return [ 'ovadoc' ];
	}

	public function get_script_depends() {
		return [ 'script-elementor' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'ova-doc' ),
			]
		);

		$args = array(
           'taxonomy' => 'cat_doc',
           'orderby' => 'name',
           'order'   => 'ASC'
       	);
	
		$categories = get_categories($args);
		$catAll 	= array( 'all' => esc_html__( 'All categories', 'ova-doc' ) );
		$cate_array = array();
		if ($categories) {
			foreach ( $categories as $cate ) {
				$cate_array[$cate->slug] = $cate->cat_name;
			}
		} else {
			$cate_array["No content Category found"] = 0;
		}

		$this->add_control(
			'category',
			[
				'label'   => __( 'Category', 'ova-doc' ),
				'type'    => Controls_Manager::SELECT2,
				'multiple' 	=> true,
				'default' => 'all',
				'options' => array_merge( $catAll, $cate_array )
			]
		);

		$this->add_control(
			'total_count',
			[
				'label'   => __( 'Total', 'ova-doc' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4
			]
		);


		$this->add_control(
			'orderby_post',
			[
				'label' => __( 'OrderBy', 'ova-doc' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'ID',
				'options' => [
					'ID'  => __( 'ID', 'ova-doc' ),
					'title'  => __( 'Title', 'ova-doc' ),
					'ova_doc_met_order_doc' => __( 'Custom Order', 'ova-doc' ),
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label' 	=> esc_html__( 'Order', 'ova-doc' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> 'ASC',
				'options' 	=> [
					'ASC' 	=> esc_html__( 'Ascending', 'ova-doc' ),
					'DESC' 	=> esc_html__( 'Descending', 'ova-doc' ),
				],
			]
		);

		$this->add_control(
			'show_icon',
			[
				'label' 		=> esc_html__( 'Show Icon', 'ova-doc' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'show_title',
			[
				'label' 		=> esc_html__( 'Show Title', 'ova-doc' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'linkof_title',
			[
				'label' 		=> esc_html__( 'Link of Title', 'ova-doc' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Yes', 'ova-doc' ),
				'label_off' 	=> esc_html__( 'No', 'ova-doc' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition' 	=> [
					'show_title' => 'yes'
				]
			]
		);

		$this->add_control(
			'show_date',
			[
				'label' 		=> esc_html__( 'Show Date', 'ova-doc' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'show_readmore',
			[
				'label' 		=> esc_html__( 'Show Read More', 'ova-doc' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'text_readmore',
			[
				'label'   	=> esc_html__( 'Text Readmore', 'ova-doc' ),
				'type'    	=> Controls_Manager::TEXT,
				'default' 	=> esc_html__( 'More Documents', 'ova-doc' ),
				'condition' => [
					'show_readmore' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon',
			[
				'label' => __( 'Icon', 'ova-doc' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'font_size_icon',
			[
				'label' => __( 'Font Size', 'ova-doc' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'max' => 100,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .icon-doc i::before' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'bg_color_icon',
			[
				'label' => __( 'Background Color ', 'ova-doc' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .icon-doc' => 'background-color : {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'margin_icon',
			[
				'label' => __( 'Margin', 'ova-doc' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .icon-doc' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);


		$this->end_controls_section();


		$this->start_controls_section(
			'section_title',
			[
				'label' => __( 'Title', 'ova-doc' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .ova-document-list .list-doc .item h3.title a',
			]
		);

		$this->add_control(
			'color_title',
			[
				'label' => __( 'Color ', 'ova-doc' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .list-doc .item h3.title a' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_title_hover',
			[
				'label' => __( 'Color hover', 'ova-doc' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .list-doc .item h3.title a:hover' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'margin_title',
			[
				'label' => __( 'Margin', 'ova-doc' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .list-doc .item h3.title ' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_date',
			[
				'label' => __( 'Date', 'ova-doc' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'date_typography',
				'selector' => '{{WRAPPER}} .ova-document-list .list-doc .item p.date',
			]
		);

		$this->add_control(
			'color_date',
			[
				'label' => __( 'Color ', 'ova-doc' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .list-doc .item p.date' => 'color : {{VALUE}};',
				],
			]
		);


		$this->add_responsive_control(
			'margin_date',
			[
				'label' => __( 'Margin', 'ova-doc' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .list-doc .item p.date ' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_readmore',
			[
				'label' => __( 'Read More', 'ova-doc' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'readmore_typography',
				'selector' => '{{WRAPPER}} .ova-document-list .readmore a',
			]
		);

		$this->add_control(
			'color_readmore',
			[
				'label' => __( 'Color ', 'ova-doc' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .readmore a' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'color_readmore_hover',
			[
				'label' => __( 'Color hover', 'ova-doc' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .readmore a:hover' => 'color : {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'margin_readmore',
			[
				'label' => __( 'Margin', 'ova-doc' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .ova-document-list .readmore' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
		

	}


	protected function render() {

		$settings = $this->get_settings();

		$template = apply_filters( 'el_elementor_ova_doc', 'elementor/ova_doc.php' );

		ob_start();
		ovadoc_get_template( $template, $settings );
		echo ob_get_clean();
		
	}
}
