<?php

namespace ova_team_elementor;

use ova_team_elementor\widgets\ova_team;
use ova_team_elementor\widgets\ova_team_slider;
use ova_team_elementor\widgets\ova_form_mail;
use ova_team_elementor\widgets\ova_team_slider_2;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Main Plugin Class
 * Register new elementor widget.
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
	        'ovateam',
	        [
	            'title' => esc_html__( 'Ovatheme Team', 'ova-team' ),
	            'icon' 	=> 'fa fa-plug',
	        ]
	    );
	}


	/**
	 * On Widgets Registered
	 */
	public function register_widgets() {
		$this->includes();
		$this->register_widget();
	}

	/**
	 * Includes
	 */
	private function includes() {
		require OVATEAM_PLUGIN_PATH . 'elementor/widgets/ova_team.php';
		require OVATEAM_PLUGIN_PATH . 'elementor/widgets/ova_team_slider.php';
		require OVATEAM_PLUGIN_PATH . 'elementor/widgets/ova_form_mail.php';
		require OVATEAM_PLUGIN_PATH . 'elementor/widgets/ova_team_slider_2.php';
	}

	/**
	 * Register Widget
	 */
	private function register_widget() {
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_team() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_team_slider() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_form_mail() );
		\Elementor\Plugin::instance()->widgets_manager->register( new ova_team_slider_2() );
	}
}

new Ova_Team_Register_Elementor();