<?php

namespace ova_sev_elementor;

use ova_sev_elementor\widgets\ova_archive_sev;
use ova_sev_elementor\widgets\ova_sev_list_file;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Main Plugin Class
 *
 * Register new elementor widget.
 *
 * @since 1.0.0
 */
class Ova_Sev_Register_Elementor {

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
	    // Register category
	    add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
	    
		// Register widgets
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function register_category() {
	    \Elementor\Plugin::instance()->elements_manager->add_category(
	        'ovasev',
	        [
	            'title' => esc_html__( 'Ovatheme Service', 'ova-team' ),
	            'icon' 	=> 'fa fa-plug'
	        ]
	    );
	}


	/**
	 * Register widgets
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
		require OVASEV_PLUGIN_PATH . 'elementor/widgets/ova_archive_sev.php';
		require OVASEV_PLUGIN_PATH . 'elementor/widgets/ova_sev_list_file.php';
	}

	/**
	 * Register Widget
	 */
	private function register_widget() {
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_archive_sev() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_sev_list_file() );
	}
}

new Ova_Sev_Register_Elementor();