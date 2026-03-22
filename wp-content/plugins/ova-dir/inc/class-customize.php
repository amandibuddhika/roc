<?php defined( 'ABSPATH' ) || exit;

if ( !class_exists( 'Ova_Dir_Customize' ) ) {

	class Ova_Dir_Customize {

		public function __construct() {
			// Register customize controls
			add_action( 'customize_register', array( $this, 'register_customize_controls' ) );
		}

		public function register_customize_controls( $wp_customize ) {
			$this->customize_controls( $wp_customize );
			do_action( 'ova_dir_customize_register', $wp_customize );
		}

		public function customize_controls( $wp_customize ) {
			// Directory panel
			$wp_customize->add_panel( 'ova_dir_panel', [
				'title' 	=> esc_html__( 'Directory', 'ova-dir' ),
			  	'priority' 	=> 5
			]);
				// Google Map section
				$wp_customize->add_section( 'ova_dir_google_map_section', [
					'title'    		=> esc_html__( 'Google Map', 'ova-dir' ),
					'panel' 		=> 'ova_dir_panel',
					'priority' 		=> 10,
					'capability' 	=> 'edit_theme_options'
				]);
					// API
					$wp_customize->add_setting('ova_dir_google_map_api', [
						'default' 		=> '',
						'capability' 	=> 'edit_theme_options',
						'type' 			=> 'option'
					]);
					$wp_customize->add_control( 'ova_dir_google_map_api', [
						'label'      	=> esc_html__( 'Google Map Api Key', 'ova-dir' ),
						'section'    	=> 'ova_dir_google_map_section',
						'settings'   	=> 'ova_dir_google_map_api',
						'description' 	=> 'https://developers.google.com/maps/documentation/javascript/get-api-key'
					]); // End API

					// Archive Map Zoom
					$wp_customize->add_setting( 'ova_dir_archive_zoom', [
						'capability' 		=> 'edit_theme_options',
						'sanitize_callback' => 'sanitize_text_field',
						'default' 			=> 3
					]);
					$wp_customize->add_control( 'ova_dir_archive_zoom', [
						'type' 		=> 'number',
						'section' 	=> 'ova_dir_google_map_section',
						'label' 	=> esc_html__( 'Archive Zoom', 'ova-dir' )
					]); // End Archive Map Zoom

					// Detail zoom
					$wp_customize->add_setting( 'ova_dir_single_zoom', [
						'capability' 		=> 'edit_theme_options',
						'sanitize_callback' => 'sanitize_text_field',
						'default' 			=> 14
					]);
					$wp_customize->add_control( 'ova_dir_single_zoom', [
						'type' 		=> 'number',
						'section' 	=> 'ova_dir_google_map_section',
						'label' 	=> esc_html__( 'Single Zoom', 'ova-dir' )
					]); // End detail zoom

					// Latitude
					$wp_customize->add_setting( 'ova_dir_latitude', [
						'capability' 		=> 'edit_theme_options',
						'sanitize_callback' => 'sanitize_text_field',
						'default' 			=> 39.177972
					]);

					$wp_customize->add_control( 'ova_dir_latitude', [
						'type' 		=> 'number',
						'section' 	=> 'ova_dir_google_map_section',
						'label' 	=> esc_html__( 'Latitude', 'ova-dir' )
					]); // End Latitude

					// Longitude
					$wp_customize->add_setting( 'ova_dir_longitude', [
						'capability' 		=> 'edit_theme_options',
						'sanitize_callback' => 'sanitize_text_field',
						'default' 			=> -100.36375
					]);
					$wp_customize->add_control( 'ova_dir_longitude', [
						'type' 		=> 'number',
						'section' 	=> 'ova_dir_section',
						'label' 	=> esc_html__( 'Longitude ', 'ova-dir' )
					]); // End Longitude
				// End Google Map section

				// Archive section
				$wp_customize->add_section( 'ova_dir_archive_section' , array(
					'title' 	=> esc_html__( 'Archive', 'ova-dir' ),
					'priority' 	=> 10,
					'panel' 	=> 'ova_dir_panel'
				));
					// Posts per page
					$wp_customize->add_setting( 'ova_dir_total_record', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 8,
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_dir_total_record', [
						'label' 	=> esc_html__( 'Posts per page', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'ova_dir_total_record',
						'type' 		=> 'number'
					]); // End Posts per page

					// Orderby
					$wp_customize->add_setting( 'ova_dir_orderby', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'ID',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control('ova_dir_orderby', [
						'label' 	=> esc_html__( 'Order By','ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'ova_dir_orderby',
						'type' 		=> 'select',
						'choices' 	=> [
							'ova_dir_met_order_dir' 	=> esc_html__( 'Sort Order', 'ova-dir' ),
							'ova_dir_met_publish_date' 	=> esc_html__( 'Published Date', 'ova-dir' ),
							'ID' 						=> esc_html__( 'ID', 'ova-dir' ),
							'title' 					=> esc_html__( 'Title', 'ova-dir' ),
							'date' 						=> esc_html__( 'Date', 'ova-dir' ),
							'rand' 						=> esc_html__( 'Random', 'ova-dir' )
						]
					]); // End Orderby

					// Order
					$wp_customize->add_setting( 'ova_dir_order', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'DESC',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_dir_order', [
						'label' 	=> esc_html__( 'Order', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'ova_dir_order',
						'type' 		=> 'select',
						'choices' 	=> [
							'ASC' 	=> esc_html__( 'Ascending', 'ova-dir' ),
							'DESC' 	=> esc_html__( 'Descending', 'ova-dir' )
						]
					]); // End Order

					// Layout
					$wp_customize->add_setting( 'ova_dir_layout', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'two_column',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_dir_layout', [
						'label' 	=> esc_html__( 'Layout', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'ova_dir_layout',
						'type' 		=> 'select',
						'choices' 	=> [
							'one_column'  	=> esc_html__( '1 column', 'ova-dir' ),
							'two_column'  	=> esc_html__( '2 columns', 'ova-dir' ),
							'three_column' 	=> esc_html__( '3 columns', 'ova-dir' )
						]
					]); // End Layout

					// Sidebar
					$wp_customize->add_setting( 'ova_dir_archive_sidebar', array(
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'right_sidebar',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					));
					$wp_customize->add_control( 'ova_dir_archive_sidebar', [
						'label' 	=> esc_html__( 'Sidebar', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'ova_dir_archive_sidebar',
						'type' 		=> 'select',
						'choices' 	=> [
							'left_sidebar' 	=> esc_html__( 'Left Sidebar', 'ova-dir' ),
							'right_sidebar' => esc_html__( 'Right Sidebar', 'ova-dir' ),
							'no_sidebar' 	=> esc_html__( 'No Sidebar', 'ova-dir' )
						]
					]); // End Sidebar

					// Header
					$wp_customize->add_setting( 'header_archive_dir', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_archive_dir', [
						'label' 	=> esc_html__( 'Header', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'header_archive_dir',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End Header

					// Footer
					$wp_customize->add_setting( 'archive_footer_dir', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_footer_dir', [
						'label' 	=> esc_html__( 'Footer', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_footer_dir',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End Footer

					// Show Map
					$wp_customize->add_setting( 'archive_dir_show_map', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_map', [
						'label' 	=> esc_html__( 'Show Map', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_map',
						'type' 		=> 'checkbox'
					]); // End show Map

					// Show Thumbnail
					$wp_customize->add_setting( 'archive_dir_show_thumbnail', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_thumbnail', [
						'label' 	=> esc_html__( 'Show Thumbnail', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_thumbnail',
						'type' 		=> 'checkbox'
					]); // End Show Thumbnail

					// Show Link of Image
					$wp_customize->add_setting( 'archive_dir_show_linkof_image', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_linkof_image', [
						'label' 	=> esc_html__( 'Show Link of Image', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_linkof_image',
						'type' 		=> 'checkbox'
					]); // End Link of Image

					// Show Title
					$wp_customize->add_setting( 'archive_dir_show_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_title', [
						'label' 	=> esc_html__( 'Show Title', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_title',
						'type' 		=> 'checkbox'
					]); // End Show Title

					// Show Link of Title
					$wp_customize->add_setting( 'archive_dir_show_linkof_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_linkof_title', [
						'label' 	=> esc_html__( 'Show Link of Title', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_linkof_title',
						'type' 		=> 'checkbox'
					]); // End Link of Title

					// Show Location
					$wp_customize->add_setting( 'archive_dir_show_location', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_location', [
						'label' 	=> esc_html__( 'Show Location', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_location',
						'type' 		=> 'checkbox'
					]); // End Show Location

					// Show Category
					$wp_customize->add_setting( 'archive_dir_show_category', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_category', [
						'label' 	=> esc_html__( 'Show Category', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_category',
						'type' 		=> 'checkbox'
					]); // End Show Category

					// Show Pagination
					$wp_customize->add_setting( 'archive_dir_show_pagination', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dir_show_pagination', [
						'label' 	=> esc_html__( 'Show Pagination', 'ova-dir' ),
						'section' 	=> 'ova_dir_archive_section',
						'settings' 	=> 'archive_dir_show_pagination',
						'type' 		=> 'checkbox'
					]); // End Show Pagination
				// End Archive section
				
				// Single section
				$wp_customize->add_section( 'ova_dir_single_section', [
					'title' 	=> esc_html__( 'Detail', 'ova-dir' ),
					'priority' 	=> 10,
					'panel' 	=> 'ova_dir_panel'
				]);
					// Sidebar
					$wp_customize->add_setting( 'ova_dir_single_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'right_sidebar',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_dir_single_sidebar', [
						'label' 	=> esc_html__( 'Sidebar', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'ova_dir_single_sidebar',
						'type' 		=> 'select',
						'choices' 	=> [
							'left_sidebar' 	=> esc_html__( 'Left Sidebar', 'ova-dir' ),
							'right_sidebar' => esc_html__( 'Right Sidebar', 'ova-dir' ),
							'no_sidebar' 	=> esc_html__( 'No Sidebar', 'ova-dir' )
						]
					]); // End Sidebar

					// Header
					$wp_customize->add_setting( 'header_single_dir', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_single_dir', [
						'label' 	=> esc_html__( 'Header', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'header_single_dir',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End Header

					// Footer
					$wp_customize->add_setting( 'single_footer_dir', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_footer_dir', [
						'label' 	=> esc_html__( 'Footer', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_footer_dir',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End Footer

					// Show Image
					$wp_customize->add_setting( 'single_dir_show_image', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_image', [
						'label' 	=> esc_html__( 'Show Image', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_image',
						'type' 		=> 'checkbox'
					]); // End Show Image

					// Show Contact Info
					$wp_customize->add_setting( 'single_dir_show_contact', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_contact', [
						'label' 	=> esc_html__( 'Show Contact Info', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_contact',
						'type' 		=> 'checkbox'
					]); // End Show Contact Info

					// Show Socials
					$wp_customize->add_setting( 'single_dir_show_socials', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_socials', [
						'label' 	=> esc_html__( 'Show Socials', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_socials',
						'type' 		=> 'checkbox'
					]); // End Show Socials

					// Show Map
					$wp_customize->add_setting( 'single_dir_show_map', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_map', [
						'label' 	=> esc_html__( 'Show Map', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_map',
						'type' 		=> 'checkbox'
					]); // End Show Map

					// Show Opening Hours
					$wp_customize->add_setting( 'single_dir_show_opening_hours', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_opening_hours', [
						'label' 	=> esc_html__( 'Show Opening Hours', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_opening_hours',
						'type' 		=> 'checkbox'
					]); // End Show Opening Hours

					// Show Gallery
					$wp_customize->add_setting( 'single_dir_show_gallery', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_gallery', [
						'label' 	=> esc_html__( 'Show Gallery', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_gallery',
						'type' 		=> 'checkbox'
					]); // End Show Gallery

					// Show Category
					$wp_customize->add_setting( 'single_dir_show_category', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_category', [
						'label' 	=> esc_html__( 'Show Category', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_category',
						'type' 		=> 'checkbox'
					]); // End Show Category

					// Show Tag
					$wp_customize->add_setting( 'single_dir_show_tag', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_tag', [
						'label' 	=> esc_html__( 'Show Tag', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_tag',
						'type' 		=> 'checkbox'
					]); // End Show Category

					// Show Comments
					$wp_customize->add_setting( 'single_dir_show_comments', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dir_show_comments', [
						'label' 	=> esc_html__( 'Show Comments', 'ova-dir' ),
						'section' 	=> 'ova_dir_single_section',
						'settings' 	=> 'single_dir_show_comments',
						'type' 		=> 'checkbox'
					]); // End Show Comments
				// End Single section
			// End Directory panel
		}
	}

	new Ova_Dir_Customize();
}