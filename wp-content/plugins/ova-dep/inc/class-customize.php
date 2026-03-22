<?php defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Ova_Dep_Customize' ) ) {

	class Ova_Dep_Customize {

		public function __construct() {
			// Register customize controls
			add_action( 'customize_register', array( $this, 'register_customize_controls' ) );
		}

		public function register_customize_controls( $wp_customize ) {
			$this->customize_controls( $wp_customize );
			do_action( 'ova_dep_customize_register', $wp_customize );
		}

		public function customize_controls( $wp_customize ) {
			// Department panel
			$wp_customize->add_panel( 'ova_dep_panel', [
				'title' 	=> esc_html__( 'Department', 'ova-dep' ),
		    	'priority' 	=> 5,
			]);

				// Archive section
				$wp_customize->add_section( 'ova_dep_archive_section', [
					'title' 	=> esc_html__( 'Archive', 'ova-dep' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_dep_panel',
				]);
					// Posts per page
					$wp_customize->add_setting( 'ova_dep_total_record', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '14',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_dep_total_record', [
						'label' 	=> esc_html__( 'Posts per page', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'ova_dep_total_record',
						'type' 		=> 'number'
					]); // End posts per page

					// Orderby
					$wp_customize->add_setting( 'ova_dep_orderby', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'sort_order',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_dep_orderby', [
						'label' 	=> esc_html__( 'Orderby', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'ova_dep_orderby',
						'type' 		=> 'select',
						'choices' 	=> [
							'sort_order' 	=> esc_html__( 'Sort Order', 'ova-dep' ),
							'ID' 			=> esc_html__( 'ID', 'ova-dep' ),
							'title' 		=> esc_html__( 'Title', 'ova-dep' ),
							'date' 			=> esc_html__( 'Date', 'ova-dep' ),
							'rand' 			=> esc_html__( 'Random', 'ova-dep' )
						]
					]); // End orderby

					// Order
					$wp_customize->add_setting( 'ova_dep_order', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'ASC',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_dep_order', [
						'label' 	=> esc_html__( 'Order', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'ova_dep_order',
						'type' 		=>'select',
						'choices' 	=> [
							'ASC' 	=> esc_html__( 'Ascending', 'ova-dep' ),
							'DESC' 	=> esc_html__( 'Descending', 'ova-dep' )
						]
					]); // End order

					// Layout
					$wp_customize->add_setting( 'ova_dep_layout', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'three_column',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_dep_layout', [
						'label' 	=> esc_html__( 'Layout', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'ova_dep_layout',
						'type' 		=> 'select',
						'choices' 	=> [
							'two_column' 	=> esc_html__( '2 columns', 'ova-dep' ),
							'three_column' 	=> esc_html__( '3 columns', 'ova-dep' ),
							'four_column' 	=> esc_html__( '4 columns', 'ova-dep' )
						]
					]); // End layout

					// Background banner
					$wp_customize->add_setting( 'archive_background_dep', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'archive_background_dep', [
						'label'             => esc_html__( 'Background banner', 'ova-dep' ),
						'section'           => 'ova_dep_archive_section',
						'settings'          => 'archive_background_dep'
					])); // End background banner

					// Header
					$wp_customize->add_setting( 'header_archive_dep', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_archive_dep', [
						'label' 	=> esc_html__( 'Header', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'header_archive_dep',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End header

					// Footer
					$wp_customize->add_setting( 'archive_footer_dep', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_footer_dep', [
						'label' 	=> esc_html__( 'Footer', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_footer_dep',
						'type' 		=>'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show thumbnail
					$wp_customize->add_setting( 'archive_dep_show_thumbnail', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_thumbnail', [
						'label' 	=> esc_html__( 'Show Thumbnail', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_thumbnail',
						'type' 		=> 'checkbox'
					]); // End show thumbnail

					// Show link of thumbnail
					$wp_customize->add_setting( 'archive_dep_show_linkof_thumbnail', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_linkof_thumbnail', [
						'label' 	=> esc_html__( 'Show Link of Thumbnail', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_linkof_thumbnail',
						'type' 		=> 'checkbox'
					]); // End show link of thumbnail

					// Show icon
					$wp_customize->add_setting( 'archive_dep_show_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_icon', [
						'label' 	=> esc_html__( 'Show Icon', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_icon',
						'type' 		=> 'checkbox'
					]); // End show icon

					// Show title
					$wp_customize->add_setting( 'archive_dep_show_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_title', [
						'label' 	=> esc_html__( 'Show Title', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_title',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show link of title
					$wp_customize->add_setting( 'archive_dep_show_linkof_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_linkof_title', [
						'label' 	=> esc_html__( 'Show Link of Title', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_linkof_title',
						'type' 		=> 'checkbox'
					]); // End show link of title

					// Show excerpt
					$wp_customize->add_setting( 'archive_dep_show_excerpt', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_excerpt', [
						'label' 	=> esc_html__( 'Show Excerpt', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_excerpt',
						'type' 		=> 'checkbox'
					]); // End show excerpt

					// Show read more button
					$wp_customize->add_setting( 'archive_dep_show_read_more', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_read_more', [
						'label' 	=> esc_html__( 'Show Read More', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_read_more',
						'type' 		=> 'checkbox'
					]); // End show excerpt

					// Show pagination
					$wp_customize->add_setting( 'archive_dep_show_pagination', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_dep_show_pagination', [
						'label' 	=> esc_html__( 'Show Pagination', 'ova-dep' ),
						'section' 	=> 'ova_dep_archive_section',
						'settings' 	=> 'archive_dep_show_pagination',
						'type' 		=> 'checkbox'
					]); // End show pagination
				// End Archive section
				
				// Single section
				$wp_customize->add_section( 'ova_dep_single_section', [
					'title' 	=> esc_html__( 'Detail', 'ova-dep' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_dep_panel',
				]);
					// Background banner
					$wp_customize->add_setting( 'single_background_dep', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'single_background_dep', [
						'label'             => esc_html__( 'Background banner', 'ova-dep' ),
						'section'           => 'ova_dep_single_section',
						'settings'          => 'single_background_dep'
					])); // End background banner

					// Header
					$wp_customize->add_setting( 'header_single_dep', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_single_dep', [
						'label' 	=> esc_html__( 'Header', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'header_single_dep',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End header

					// Footer
					$wp_customize->add_setting( 'single_footer_dep', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_footer_dep', [
						'label' 	=> esc_html__( 'Footer', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_footer_dep',
						'type' 		=>'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show share socials
					$wp_customize->add_setting( 'single_dep_show_share_socials', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dep_show_share_socials', [
						'label' 	=> esc_html__( 'Show Share Socials', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_dep_show_share_socials',
						'type' 		=> 'checkbox'
					]); // End show share socials

					// Show comment
					$wp_customize->add_setting( 'single_dep_show_comment', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dep_show_comment', [
						'label' 	=> esc_html__( 'Show Comment', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_dep_show_comment',
						'type' 		=> 'checkbox'
					]); // End show comment

					// Show sidebar
					$wp_customize->add_setting( 'single_dep_show_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dep_show_sidebar', [
						'label' 	=> esc_html__( 'Show Sidebar', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_dep_show_sidebar',
						'type' 		=> 'checkbox'
					]); // End show sidebar

					// Show menu in sidebar
					$wp_customize->add_setting( 'single_dep_show_menu_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dep_show_menu_sidebar', [
						'label' 	=> esc_html__( 'Show Menu in Sidebar', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_dep_show_menu_sidebar',
						'type' 		=> 'checkbox'
					]); // End show menu in sidebar

					// Show file in sidebar
					$wp_customize->add_setting( 'single_dep_show_file_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dep_show_file_sidebar', [
						'label' 	=> esc_html__( 'Show File in Sidebar', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_dep_show_file_sidebar',
						'type' 		=> 'checkbox'
					]); // End show file in sidebar

					// Show image in sidebar
					$wp_customize->add_setting( 'single_dep_show_image_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_dep_show_image_sidebar', [
						'label' 	=> esc_html__( 'Show Image in Sidebar', 'ova-dep' ),
						'section' 	=> 'ova_dep_single_section',
						'settings' 	=> 'single_dep_show_image_sidebar',
						'type' 		=> 'checkbox'
					]); // End show image in sidebar
				// End Single section
			// End Department panel
		}
	}

	new Ova_Dep_Customize();
}