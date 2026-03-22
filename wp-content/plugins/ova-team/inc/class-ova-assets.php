<?php defined( 'ABSPATH' ) || exit();

if ( !class_exists( 'OVATEAM_assets' ) ) {
	class OVATEAM_assets {

		public function __construct() {
			// Enqueue styles
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 10, 0 );

			// Add JS for Elementor
			add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );

			// Admin enqueue scripts
			if ( is_admin() ) {
				add_action( 'admin_footer', array( $this, 'admin_enqueue_scripts' ), 10, 2 );
			}

			// Customize controls enqueue scripts
			add_action( 'customize_controls_enqueue_scripts', [ $this, 'customizer_enqueue_scripts' ] );
		}

		/**
		 * Enqueue styles
		 */
		public function enqueue_styles() {
			wp_enqueue_style( 'ovateam_style', OVATEAM_PLUGIN_URI.'assets/css/frontend/ovateam-style.css' );
		}

		/**
		 * Add JS for elementor
		 */
		public function register_scripts() {
			wp_enqueue_script( 'script-elementor-team', OVATEAM_PLUGIN_URI. 'assets/js/script-elementor.js', [ 'jquery' ], false, true );
		}

		/**
		 * Admin enqueue scripts
		 */
		public function admin_enqueue_scripts() {
			// Jquery UI
			wp_enqueue_style( 'jquery-ui', OVATEAM_PLUGIN_URI.'assets/libs/jquery-ui/jquery-ui.min.css' );
			wp_enqueue_script( 'jquery-ui-tabs' );
		}

		/**
		 * Customize controls enqueue scripts
		 */
		public function customizer_enqueue_scripts() {
			wp_enqueue_script( 'ova-team-customize', OVATEAM_PLUGIN_URI.'/assets/js/customize-controls.js', [ 'jquery' ], false, true );
		}
	}

	new OVATEAM_assets();
}
