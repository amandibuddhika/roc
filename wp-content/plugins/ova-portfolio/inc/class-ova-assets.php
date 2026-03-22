<?php defined( 'ABSPATH' ) || exit();

if ( !class_exists( 'OVAPOR_assets' ) ) {
	class OVAPOR_assets {

		public function __construct() {
			// Enqueue scripts
			add_action( 'wp_enqueue_scripts', [ $this, 'ovapor_enqueue_scripts' ] );

			// Add JS for Elementor
			add_action( 'elementor/frontend/after_register_scripts', [ $this, 'ova_enqueue_scripts_elementor_por' ] );

			// Customize controls enqueue scripts
			add_action( 'customize_controls_enqueue_scripts', [ $this, 'customizer_enqueue_scripts' ] );
		}

		/**
		 * Enqueue scripts
		 */
		public function ovapor_enqueue_scripts() {
			// Init Css
			wp_enqueue_style( 'ovapor_style', OVAPOR_PLUGIN_URI.'assets/css/frontend/ovapor-style.css' );

			if ( is_singular( 'ova_por' ) || is_post_type_archive( [ 'ova_por' ] ) || is_tax( 'cat_por' ) ) {
				//Isotope
				wp_enqueue_script( 'ovapor_isotope', OVAPOR_PLUGIN_URI.'assets/libs/isotope/isotope.pkgd.min.js', [ 'jquery' ], false, true );
				wp_enqueue_script( 'imagesloaded' );
			}

			if ( is_singular( 'ova_por' ) ){
				wp_enqueue_style( 'ova-por-fancybox', OVAPOR_PLUGIN_URI.'/assets/libs/fancybox/fancybox.css', [], null );
				wp_enqueue_script( 'ova-por-fancybox', OVAPOR_PLUGIN_URI.'/assets/libs/fancybox/fancybox.umd.js', [ 'jquery' ], false, true );
			}

			// Init Js
			wp_enqueue_script( 'ovapor_script', OVAPOR_PLUGIN_URI.'assets/js/frontend/ovapor-script.js' );

			// Ajax object
			wp_localize_script( 'ovapor_script', 'ajax_object', [
				'ajax_url' => admin_url( 'admin-ajax.php' )
			]);			
		}

		// Add JS for elementor
		public function ova_enqueue_scripts_elementor_por() {
			wp_enqueue_script( 'script-elementor-por', OVAPOR_PLUGIN_URI. 'assets/js/script-elementor.js', [ 'jquery' ], false, true );
		}

		// Customize controls enqueue scripts
		public function customizer_enqueue_scripts() {
			wp_enqueue_script( 'ova-por-customize', OVAPOR_PLUGIN_URI.'/assets/js/frontend/customize-controls.js', [ 'jquery' ], false, true );
		}
	}

	new OVAPOR_assets();
}