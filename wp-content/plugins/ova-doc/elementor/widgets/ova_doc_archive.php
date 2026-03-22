<?php
namespace ova_doc_elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Core\Schemes\Typography;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes\Color;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class ova_doc_archive extends Widget_Base {

	public function get_name() {
		return 'ova_doc_archive';
	}

	public function get_title() {
		return esc_html__( 'Document Archive', 'ova-doc' );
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
				'label' => esc_html__( 'Content', 'ova-doc' ),
			]
		);

			$args = array(
	           'taxonomy' => 'cat_doc',
	           'orderby' => 'name',
	           'order'   => 'ASC'
	       	);
		
			$categories 	= get_categories( $args );
			$arr_category 	= array( '0' => esc_html__( 'All', 'ova-doc' ) );

			if ( $categories ) {
				foreach ( $categories as $cate ) {
					$arr_category[$cate->term_id] = $cate->cat_name;
				}
			}

			$this->add_control(
				'category',
				[
					'label'   	=> esc_html__( 'Category', 'ova-doc' ),
					'type' 		=> Controls_Manager::SELECT2,
					'default' 	=> ['0'],
					'multiple' 	=> true,
					'options' 	=> $arr_category,
				]
			);

			$this->add_control(
				'posts_per_page',
				[
					'label'   => esc_html__( 'Posts Per Page', 'ova-doc' ),
					'type'    => Controls_Manager::NUMBER,
					'default' => 10
				]
			);

			$this->add_control(
				'orderby',
				[
					'label' 	=> esc_html__( 'Orderby', 'ova-doc' ),
					'type' 		=> Controls_Manager::SELECT,
					'default' 	=> 'date',
					'options' 	=> [
						'ID' 			=> esc_html__( 'ID', 'ova-doc' ),
						'title' 		=> esc_html__( 'Title', 'ova-doc' ),
						'date' 			=> esc_html__( 'Date', 'ova-doc' ),
						'rand' 			=> esc_html__( 'Random', 'ova-doc' ),
						'sort_order' 	=> esc_html__( 'Sort Order', 'ova-doc' ),
					],
				]
			);

			$this->add_control(
				'order',
				[
					'label' 	=> esc_html__( 'Order', 'ova-doc' ),
					'type' 		=> Controls_Manager::SELECT,
					'default' 	=> 'DESC',
					'options' 	=> [
						'ASC' 	=> esc_html__( 'Ascending', 'ova-doc' ),
						'DESC' 	=> esc_html__( 'Descending', 'ova-doc' ),
					],
				]
			);

			$this->add_control(
				'layout',
				[
					'label' 	=> esc_html__( 'Layout', 'ova-doc' ),
					'type' 		=> Controls_Manager::SELECT,
					'default' 	=> 'two_column',
					'options' 	=> [
						'one_column' 	=> esc_html__( '1 Column', 'ova-doc' ),
						'two_column' 	=> esc_html__( '2 Columns', 'ova-doc' ),
					],
				]
			);

			$this->add_control(
				'show_menu',
				[
					'label' 		=> esc_html__( 'Show Menu', 'ova-doc' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'title_categories',
				[
					'label'   	=> esc_html__( 'Title Category List', 'ova-doc' ),
					'type'    	=> Controls_Manager::TEXT,
					'default' 	=> esc_html__( 'Document Filter', 'ova-doc' ),
					'condition' => [
						'show_menu' => 'yes'
					]
				]
			);

			$this->add_control(
				'title_all_document',
				[
					'label'   	=> esc_html__( 'Title All Document', 'ova-doc' ),
					'type'    	=> Controls_Manager::TEXT,
					'default' 	=> esc_html__( 'All Document', 'ova-doc' ),
					'condition' => [
						'show_menu' => 'yes'
					]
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
				'show_category',
				[
					'label' 		=> esc_html__( 'Show Category', 'ova-doc' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

			$this->add_control(
				'show_view_button',
				[
					'label' 		=> esc_html__( 'Show View Button', 'ova-doc' ),
					'type' 			=> \Elementor\Controls_Manager::SWITCHER,
					'label_on' 		=> esc_html__( 'Show', 'ova-doc' ),
					'label_off' 	=> esc_html__( 'Hide', 'ova-doc' ),
					'return_value' 	=> 'yes',
					'default' 		=> 'yes'
				]
			);

		$this->end_controls_section();
	}


	protected function render() {

		$settings = $this->get_settings();

		$template = apply_filters( 'ovadoc_elementor_ova_doc_archive', 'elementor/ova_doc_archive.php' );

		ob_start();
		ovadoc_get_template( $template, $settings );
		echo ob_get_clean();
	}
}
