<?php

namespace ova_dep_elementor;

use ova_dep_elementor\widgets\ova_dep_list_file;
use ova_dep_elementor\widgets\ova_list_dep;
use ova_dep_elementor\widgets\ova_archive_dep;
use ova_dep_elementor\widgets\ova_archive_dep_slide;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Main Plugin Class
 *
 * Register new elementor widget.
 *
 * @since 1.0.0
 */
class Ova_Dep_Register_Elementor {

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {
		$this->add_actions();
	}

	/**
	 * Add Actions
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function add_actions() {
	     // Register Category
	    add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
	    
		// Register widgets
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function register_category(  ) {
	    \Elementor\Plugin::instance()->elements_manager->add_category(
	        'ovadep',
	        [
	            'title' => esc_html__( 'Ovatheme Department', 'ova-dep' ),
	            'icon' 	=> 'fa fa-plug',
	        ]
	    );
	}


	/**
	 * Register widgets
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function register_widgets() {
		$this->includes();
		$this->register_widget();
	}

	/**
	 * Includes
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function includes() {
		require OVADEP_PLUGIN_PATH . 'elementor/widgets/ova_dep_list_file.php';
		require OVADEP_PLUGIN_PATH . 'elementor/widgets/ova_list_dep.php';
		require OVADEP_PLUGIN_PATH . 'elementor/widgets/ova_archive_dep.php';
		require OVADEP_PLUGIN_PATH . 'elementor/widgets/ova_archive_dep_slide.php';
	}

	/**
	 * Register Widget
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 */
	private function register_widget() {
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_dep_list_file() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_list_dep() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_archive_dep() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_archive_dep_slide() );
	}
}

new Ova_Dep_Register_Elementor();