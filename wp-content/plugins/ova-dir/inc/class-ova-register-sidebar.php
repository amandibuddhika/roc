<?php

if ( !defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists('OVADIR_Sidebar') ) {

	class OVADIR_Sidebar {
		
		public function __construct() {
			
			add_action( 'widgets_init', array( $this, 'ova_register_sidebar' ) );
		}

		public function ova_register_sidebar() {

			$args = array(
				'name'          => __( 'Directory Sidebar ', 'ova-dir' ),
				'id'            => 'ova-dir-sidebar',
				'description'   => '',
				'class'         => '',
				'before_widget' => '',
				'after_widget'  => '',
				'before_title'  => '<h2 class="widgettitle">',
				'after_title'   => '</h2>',
			);
			
			register_sidebar( $args );
			
		}
	}

	new OVADIR_Sidebar();
}