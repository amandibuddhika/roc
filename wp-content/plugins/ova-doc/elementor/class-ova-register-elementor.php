<?php

namespace ova_doc_elementor;

use ova_doc_elementor\widgets\ova_doc;
use ova_doc_elementor\widgets\ova_doc_archive;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Main Plugin Class
 *
 * Register new elementor widget.
 *
 * @since 1.0.0
 */
class Ova_Team_Register_Elementor {

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->add_actions();
	}

	/**
	 * Add Actions
	 */
	private function add_actions() {
	    // Register category
	    add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );

	    // Register widgets
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function register_category(  ) {
	    \Elementor\Plugin::instance()->elements_manager->add_category(
	        'ovadoc',
	        [
	            'title' => esc_html__( 'Ovatheme Document', 'ova-doc' ),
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
	 */
	private function includes() {
		require OVADOC_PLUGIN_PATH . 'elementor/widgets/ova_doc.php';
		require OVADOC_PLUGIN_PATH . 'elementor/widgets/ova_doc_archive.php';
	}

	/**
	 * Register widget
	 */
	private function register_widget() {
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_doc() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_doc_archive() );
	}    
}

new Ova_Team_Register_Elementor();