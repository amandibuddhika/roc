<?php defined( 'ABSPATH' ) || exit;

if ( !class_exists( 'Ova_Sev_Customize' ) ) {

	class Ova_Sev_Customize {

		public function __construct() {
			// Register customize controls
			add_action( 'customize_register', array( $this, 'register_customize_controls' ) );
		}

		public function register_customize_controls( $wp_customize ) {
			$this->customize_controls( $wp_customize );
			do_action( 'ova_sev_customize_register', $wp_customize );
		}

		public function customize_controls( $wp_customize ) {
			// Service panel
			$wp_customize->add_panel( 'ova_sev_panel', [
				'title' 	=> esc_html__( 'Service', 'ova-sev' ),
		    	'priority' 	=> 5,
			]);
				// Archive section
				$wp_customize->add_section( 'ova_sev_archive_section', [
					'title' 	=> esc_html__( 'Archive', 'ova-sev' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_sev_panel',
				]);
					// Posts per page
					$wp_customize->add_setting( 'ova_sev_total_record', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '9',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_sev_total_record', [
						'label' 	=> esc_html__( 'Posts per page', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'ova_sev_total_record',
						'type' 		=> 'number'
					]); // End posts per page

					// Orderby
					$wp_customize->add_setting( 'ova_sev_orderby', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'sort_order',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_sev_orderby', [
						'label' 	=> esc_html__( 'Orderby', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'ova_sev_orderby',
						'type' 		=> 'select',
						'choices' 	=> [
							'sort_order' 	=> esc_html__( 'Sort Order', 'ova-sev' ),
							'ID' 			=> esc_html__( 'ID', 'ova-sev' ),
							'title' 		=> esc_html__( 'Title', 'ova-sev' ),
							'date' 			=> esc_html__( 'Date', 'ova-sev' ),
							'rand' 			=> esc_html__( 'Random', 'ova-sev' )
						]
					]); // End orderby

					// Order
					$wp_customize->add_setting( 'ova_sev_order', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'ASC',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_sev_order', [
						'label' 	=> esc_html__( 'Order', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'ova_sev_order',
						'type' 		=> 'select',
						'choices' 	=> [
							'ASC' 	=> esc_html__( 'Ascending', 'ova-sev' ),
							'DESC' 	=> esc_html__( 'Descending', 'ova-sev' )
						]
					]); // End order

					// Layout
					$wp_customize->add_setting( 'ova_sev_layout', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'three_column',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_sev_layout', array(
						'label' 	=> esc_html__( 'Layout', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'ova_sev_layout',
						'type' 		=> 'select',
						'choices' 	=> [
							'two_column'   => esc_html__( '2 columns', 'ova-sev' ),
							'three_column' => esc_html__( '3 columns', 'ova-sev' ),
							'four_column'  => esc_html__( '4 columns', 'ova-sev' )
						]
					)); // End layout

					// Link all service text
					$wp_customize->add_setting( 'ova_sev_link_all_service', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_sev_link_all_service', [
						'label' 	=> esc_html__( 'Link All Service', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'ova_sev_link_all_service',
						'type' 		=> 'text'
					]); // End link all service text

					// Background banner
					$wp_customize->add_setting( 'archive_background_sev', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'archive_background_sev', [
						'label' 	=> esc_html__( 'Background banner', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_background_sev'
					])); // End background banner

					// Header
					$wp_customize->add_setting( 'header_archive_sev', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_archive_sev', [
						'label' 	=> esc_html__( 'Header', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'header_archive_sev',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End header

					// Footer
					$wp_customize->add_setting( 'archive_footer_sev', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_footer_sev', [
						'label' 	=> esc_html__( 'Footer', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_footer_sev',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show main icon
					$wp_customize->add_setting( 'archive_sev_show_main_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_main_icon', [
						'label' 	=> esc_html__( 'Show Main Icon', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_main_icon',
						'type' 		=> 'checkbox'
					]); // End show main icon

					// Show gray icon
					$wp_customize->add_setting( 'archive_sev_show_gray_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_gray_icon', [
						'label' 	=> esc_html__( 'Show Gray Icon', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_gray_icon',
						'type' 		=> 'checkbox'
					]); // End show gray icon

					// Show title
					$wp_customize->add_setting( 'archive_sev_show_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_title', [
						'label' 	=> esc_html__( 'Show Title', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_title',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show Link of title
					$wp_customize->add_setting( 'archive_sev_show_linkof_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_linkof_title', [
						'label' 	=> esc_html__( 'Show Link of Title', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_linkof_title',
						'type' 		=> 'checkbox'
					]); // End show link of title

					// Show Excerpt
					$wp_customize->add_setting( 'archive_sev_show_excerpt', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_excerpt', [
						'label' 	=> esc_html__( 'Show Excerpt', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_excerpt',
						'type' 		=> 'checkbox'
					]); // End show excerpt

					// Show read more
					$wp_customize->add_setting( 'archive_sev_show_read_more', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_read_more', [
						'label' 	=> esc_html__( 'Show Read More', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_read_more',
						'type' 		=> 'checkbox'
					]); // End show read more

					// Show pagination
					$wp_customize->add_setting( 'archive_sev_show_pagination', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_sev_show_pagination', [
						'label' 	=> esc_html__( 'Show Pagination', 'ova-sev' ),
						'section' 	=> 'ova_sev_archive_section',
						'settings' 	=> 'archive_sev_show_pagination',
						'type' 		=> 'checkbox'
					]); // End show read more
				// End Archive section
				
				// Single section
				$wp_customize->add_section( 'ova_sev_single_section', [
					'title' 	=> esc_html__( 'Detail', 'ova-sev' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_sev_panel',
				]);
					// Background banner
					$wp_customize->add_setting( 'single_background_sev', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'single_background_sev', [
						'label' 	=> esc_html__( 'Background Banner', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_background_sev' 
					])); // End background banner

					// Header
					$wp_customize->add_setting( 'header_single_sev', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_single_sev', [
						'label' 	=> esc_html__( 'Header', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'header_single_sev',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End header

					// Footer
					$wp_customize->add_setting( 'single_footer_sev', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_footer_sev', [
						'label' 	=> esc_html__( 'Footer', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_footer_sev',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show share socials
					$wp_customize->add_setting( 'single_sev_show_share_socials', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_sev_show_share_socials', [
						'label' 	=> esc_html__( 'Show Share Socials', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_sev_show_share_socials',
						'type' 		=> 'checkbox'
					]); // End show share socials

					// Show comment
					$wp_customize->add_setting( 'single_sev_show_comment', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_sev_show_comment', [
						'label' 	=> esc_html__( 'Show Comment', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_sev_show_comment',
						'type' 		=> 'checkbox'
					]); // End show comment

					// Show sidebar
					$wp_customize->add_setting( 'single_sev_show_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_sev_show_sidebar', [
						'label' 	=> esc_html__( 'Show Sidebar', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_sev_show_sidebar',
						'type' 		=> 'checkbox'
					]); // End show sidebar

					// Show menu in sidebar
					$wp_customize->add_setting( 'single_sev_show_menu_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_sev_show_menu_sidebar', [
						'label' 	=> esc_html__( 'Show Menu in Sidebar', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_sev_show_menu_sidebar',
						'type' 		=> 'checkbox'
					]); // End show menu in sidebar

					// Show file in sidebar
					$wp_customize->add_setting( 'single_sev_show_file_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_sev_show_file_sidebar', [
						'label' 	=> esc_html__( 'Show File in Sidebar', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_sev_show_file_sidebar',
						'type' 		=> 'checkbox'
					]); // End show file in sidebar

					// Show image in sidebar
					$wp_customize->add_setting( 'single_sev_show_image_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_sev_show_image_sidebar', [
						'label' 	=> esc_html__( 'Show Image in Sidebar', 'ova-sev' ),
						'section' 	=> 'ova_sev_single_section',
						'settings' 	=> 'single_sev_show_image_sidebar',
						'type' 		=> 'checkbox'
					]); // End show file in sidebar
				// End Single section
			// End Service panel
		}
	}

	new Ova_Sev_Customize();
}