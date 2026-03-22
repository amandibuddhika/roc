<?php defined( 'ABSPATH' ) || exit();

if ( !class_exists( 'OVADOC_assets' ) ) {

	class OVADOC_assets {

		public function __construct() {
			// Enqueue styles
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 10, 0 );

			// Add JS for Elementor
			add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_scripts' ) );

			// Customize controls enqueue scripts
			add_action( 'customize_controls_enqueue_scripts', [ $this, 'customizer_enqueue_scripts' ] );
		}

		/**
		 * Enqueue styles
		 */
		public function enqueue_styles() {
			wp_enqueue_style( 'ovadoc_style', OVADOC_PLUGIN_URI.'assets/css/frontend/ovadoc-style.css' );		
		}

		/**
		 * Add JS for elementor
		 */
		public function register_scripts() {
			wp_enqueue_script( 'script-elementor-doc', OVADOC_PLUGIN_URI. 'assets/js/script-elementor.js', [ 'jquery' ], false, true );
		}

		/**
		 * Customize controls enqueue scripts
		 */
		public function customizer_enqueue_scripts() {
			wp_enqueue_script( 'ovadoc-customize', OVADOC_PLUGIN_URI.'/assets/js/customize-controls.js', [ 'jquery' ], false, true );
		}
	}

	new OVADOC_assets();
}
