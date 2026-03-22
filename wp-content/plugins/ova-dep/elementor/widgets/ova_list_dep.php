<?php
namespace ova_dep_elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Core\Schemes\Typography;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes\Color;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class ova_list_dep extends Widget_Base {

	public function get_name() {
		return 'ova_list_dep';
	}

	public function get_title() {
		return __( 'Department List', 'ova-dep' );
	}

	public function get_icon() {
		return 'eicon-sitemap';
	}

	public function get_categories() {
		return [ 'ovadep' ];
	}

	public function get_script_depends() {
		return [ 'script-elementor' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[
				'label' => __( 'Content', 'ova-dep' ),
			]
		);

		$args = array(
           'taxonomy' => 'cat_dep',
           'orderby' => 'name',
           'order'   => 'ASC'
       	);
	
		$categories = get_categories($args);
		$catAll 	= array( 'all' => esc_html__( 'All categories', 'ova-dep' ) );
		$cate_array = array();
		if ($categories) {
			foreach ( $categories as $cate ) {
				$cate_array[$cate->slug] = $cate->cat_name;
			}
		} else {
			$cate_array[] = esc_html__( "No content Category found", "ova-dep" );
		}

		$this->add_control(
			'category',
			[
				'label'   => __( 'Category', 'ova-dep' ),
				'type'    => Controls_Manager::SELECT2,
				'multiple' 	=> true,
				'default' => 'all',
				'options' => array_merge( $catAll, $cate_array )
			]
		);

		$this->add_control(
			'total_count',
			[
				'label'   => __( 'Total', 'ova-dep' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4
			]
		);

		$this->add_control(
			'number_column',
			[
				'label' => __( 'Number Of Columns', 'ova-dep' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'two_column',
				'options' => [
					'two_column'   => __( '2 Columns', 'ova-dep' ),
					'three_column' => __( '3 Columns', 'ova-dep' ),
					'four_column'  => __( '4 Columns', 'ova-dep' ),
				],
			]
		);

		$this->add_control(
			'order',
			[
				'label' => __( 'Order', 'ova-por' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'ASC',
				'options' => [
					'ASC'   => __( 'Ascending', 'ova-por' ),
					'DESC'  => __( 'Descending', 'ova-por' ),
				],
			]
		);

		$this->add_control(
			'orderby_post',
			[
				'label' => __( 'OrderBy', 'ova-dep' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'ID',
				'options' => [
					'ID'  => __( 'ID', 'ova-dep' ),
					'title'  => __( 'Title', 'ova-dep' ),
					'ova_dep_met_order_dep' => __( 'Custom Order', 'ova-dep' ),
				],
			]
		);

		$this->add_control(
			'show_main_icon',
			[
				'label' 		=> esc_html__( 'Show Main Icon', 'ova-dep' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-dep' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-dep' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'show_gray_icon',
			[
				'label' 		=> esc_html__( 'Show Gray Icon', 'ova-dep' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-dep' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-dep' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'show_title',
			[
				'label' 		=> esc_html__( 'Show Title', 'ova-dep' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-dep' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-dep' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'linkof_title',
			[
				'label' 		=> esc_html__( 'Link of Title', 'ova-dep' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-dep' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-dep' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition' 	=> [
					'show_title' => 'yes'
				]
			]
		);

		$this->add_control(
			'show_excerpt',
			[
				'label' 		=> esc_html__( 'Show Excerpt', 'ova-dep' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-dep' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-dep' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'show_read_more',
			[
				'label' 		=> esc_html__( 'Show Read More', 'ova-dep' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Show', 'ova-dep' ),
				'label_off' 	=> esc_html__( 'Hide', 'ova-dep' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes'
			]
		);

		$this->add_control(
			'read_more_text',
			[
				'label'   	=> esc_html__( 'Read More Text', 'ova-dep' ),
				'type'    	=> Controls_Manager::TEXT,
				'default' 	=> esc_html__( 'Read More', 'ova-dep' ),
				'condition' => [
					'show_read_more' => 'yes'
				]
			]
		);
	}


	protected function render() {

		$settings = $this->get_settings();

		$template = apply_filters( 'el_elementor_ova_dep', 'elementor/ova_list_dep.php' );

		ob_start();
		ovadep_get_template( $template, $settings );
		echo ob_get_clean();
		
	}
}
