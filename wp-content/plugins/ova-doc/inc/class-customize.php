<?php defined( 'ABSPATH' ) || exit;

if ( !class_exists( 'Ova_Doc_Customize' ) ) {

	class Ova_Doc_Customize {

		public function __construct() {
			// Register customize controls
			add_action( 'customize_register', array( $this, 'register_customize_controls' ) );
		}

		public function register_customize_controls( $wp_customize ) {
			$this->customize_controls( $wp_customize );
			do_action( 'ova_doc_customize_register', $wp_customize );
		}

		public function customize_controls( $wp_customize ) {
			// Document panel
			$wp_customize->add_panel( 'ova_doc_panel', [
				'title' 	=> esc_html__( 'Document', 'ova-doc' ),
		    	'priority' 	=> 5,
			]);
				// Archive section
				$wp_customize->add_section( 'ova_doc_archive_section', [
					'title' 	=> esc_html__( 'Archive', 'ova-doc' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_doc_panel',
				]);
					// Posts per page
					$wp_customize->add_setting( 'ova_doc_total_record', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '14',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_doc_total_record', [
						'label' 	=> esc_html__( 'Posts per page', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'ova_doc_total_record',
						'type' 		=> 'number'
					]); // End posts per page

					// Orderby
					$wp_customize->add_setting( 'ova_doc_orderby', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'sort_order',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_doc_orderby', [
						'label' 	=> esc_html__( 'Orderby','ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'ova_doc_orderby',
						'type' 		=> 'select',
						'choices' 	=> [
							'sort_order' 	=> esc_html__( 'Sort Order', 'ova-por' ),
							'ID' 			=> esc_html__( 'ID', 'ova-por' ),
							'title' 		=> esc_html__( 'Title', 'ova-por' ),
							'date' 			=> esc_html__( 'Date', 'ova-por' ),
							'rand' 			=> esc_html__( 'Random', 'ova-por' )
						]
					]); // End orderby

					// Order
					$wp_customize->add_setting( 'ova_doc_order', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'ASC',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_doc_order', [
						'label' 	=> esc_html__( 'Order','ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'ova_doc_order',
						'type' 		=> 'select',
						'choices' 	=> [
							'ASC' 	=> esc_html__( 'Ascending', 'ova-por' ),
							'DESC' 	=> esc_html__( 'Descending', 'ova-por' )
						]
					]); // End order

					// Layout
					$wp_customize->add_setting( 'ova_doc_layout', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'two_column',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_doc_layout', [
						'label' 	=> esc_html__( 'Layout','ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'ova_doc_layout',
						'type' 		=> 'select',
						'choices' 	=> [
							'one_column' 	=> esc_html__( '1 column', 'ova-doc' ),
							'two_column' 	=> esc_html__( '2 columns', 'ova-doc' ),
							'three_column' 	=> esc_html__( '3 columns', 'ova-doc' )
						]
					]); // End layout

					// Image in Sidebar
					$wp_customize->add_setting( 'doc_image_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'doc_image_sidebar', [
						'label'    => esc_html__( 'Image Sidebar', 'ova-doc' ),
						'section'  => 'ova_doc_archive_section',
						'settings' => 'doc_image_sidebar'
					])); // End image in sidebar

					// Link of image
					$wp_customize->add_setting( 'doc_link_image', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '#',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'doc_link_image', [
						'label' 	=> esc_html__( 'Link of image', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'doc_link_image',
						'type' 		=> 'text'
					]); // End link of image

					// Background banner
					$wp_customize->add_setting( 'archive_background_doc', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'archive_background_doc', [
						'label' 	=> esc_html__( 'Background banner', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_background_doc'
					])); // End background banner

					// Header
					$wp_customize->add_setting( 'header_archive_doc', array(
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					));
					$wp_customize->add_control( 'header_archive_doc', array(
						'label' 	=> esc_html__( 'Header', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'header_archive_doc',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					)); // End header

					// Footer
					$wp_customize->add_setting( 'archive_footer_doc', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_footer_doc', [
						'label' 	=> esc_html__( 'Footer', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_footer_doc',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show Sidebar
					$wp_customize->add_setting( 'archive_doc_show_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_sidebar', [
						'label' 	=> esc_html__( 'Show Sidebar', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_sidebar',
						'type' 		=> 'checkbox'
					]); // End show sidebar

					// Show Menu in sidebar
					$wp_customize->add_setting( 'archive_doc_show_menu_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_menu_sidebar', [
						'label' 	=> esc_html__( 'Show Menu in Sidebar', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_menu_sidebar',
						'type' 		=> 'checkbox'
					]); // End show menu in sidebar

					// Show Image in sidebar
					$wp_customize->add_setting( 'archive_doc_show_image_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_image_sidebar', [
						'label' 	=> esc_html__( 'Show Image in Sidebar', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_image_sidebar',
						'type' 		=> 'checkbox'
					]); // End show image in sidebar

					// Show Icon
					$wp_customize->add_setting( 'archive_doc_show_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_icon', [
						'label' 	=> esc_html__( 'Show Icon', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_icon',
						'type' 		=> 'checkbox'
					]); // End show icon

					// Show Title
					$wp_customize->add_setting( 'archive_doc_show_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_title', [
						'label' 	=> esc_html__( 'Show Title', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_title',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show Link of Title
					$wp_customize->add_setting( 'archive_doc_show_linkof_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_linkof_title', [
						'label' 	=> esc_html__( 'Show Link of Title', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_linkof_title',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show Date
					$wp_customize->add_setting( 'archive_doc_show_date', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_date', [
						'label' 	=> esc_html__( 'Show Date', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_date',
						'type' 		=> 'checkbox'
					]); // End show date

					// Show Category
					$wp_customize->add_setting( 'archive_doc_show_category', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_category', [
						'label' 	=> esc_html__( 'Show Category', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_category',
						'type' 		=> 'checkbox'
					]); // End show category

					// Show View Button
					$wp_customize->add_setting( 'archive_doc_show_view_button', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_view_button', [
						'label' 	=> esc_html__( 'Show View Button', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_view_button',
						'type' 		=> 'checkbox'
					]); // End show view button

					// Show Pagination
					$wp_customize->add_setting( 'archive_doc_show_pagination', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_doc_show_pagination', [
						'label' 	=> esc_html__( 'Show Pagination', 'ova-doc' ),
						'section' 	=> 'ova_doc_archive_section',
						'settings' 	=> 'archive_doc_show_pagination',
						'type' 		=> 'checkbox'
					]); // End show Pagination
				// End Archive section
				
				// Single section
				$wp_customize->add_section( 'ova_doc_single_section', [
					'title' 	=> esc_html__( 'Detail', 'ova-doc' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_doc_panel',
				]);
					// Background banner
					$wp_customize->add_setting( 'single_background_doc', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'single_background_doc', [
						'label' 	=> esc_html__( 'Background Banner', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_background_doc'
					])); // End background banner

					// Header
					$wp_customize->add_setting( 'header_single_doc', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_single_doc', array(
						'label' 	=> esc_html__( 'Header', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'header_single_doc',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					)); // End header

					// Footer
					$wp_customize->add_setting( 'single_footer_doc', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_footer_doc', array(
						'label' 	=> esc_html__( 'Footer', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_footer_doc',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					)); // End footer

					// Show Sidebar
					$wp_customize->add_setting( 'single_doc_show_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_sidebar', [
						'label' 	=> esc_html__( 'Show Sidebar', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_sidebar',
						'type' 		=> 'checkbox'
					]); // End show sidebar

					// Show Menu in Sidebar
					$wp_customize->add_setting( 'single_doc_show_menu_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_menu_sidebar', [
						'label' 	=> esc_html__( 'Show Menu in Sidebar', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_menu_sidebar',
						'type' 		=> 'checkbox'
					]); // End show menu in sidebar

					// Show Image in Sidebar
					$wp_customize->add_setting( 'single_doc_show_image_sidebar', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_image_sidebar', [
						'label' 	=> esc_html__( 'Show Image in Sidebar', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_image_sidebar',
						'type' 		=> 'checkbox'
					]); // End show image in sidebar

					// Show Date
					$wp_customize->add_setting( 'single_doc_show_date', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_date', [
						'label' 	=> esc_html__( 'Show Date', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_date',
						'type' 		=> 'checkbox'
					]); // End show date

					// Show Category
					$wp_customize->add_setting( 'single_doc_show_category', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_category', [
						'label' 	=> esc_html__( 'Show Category', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_category',
						'type' 		=> 'checkbox'
					]); // End show category

					// Show Share Socials
					$wp_customize->add_setting( 'single_doc_show_share_socials', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_share_socials', [
						'label' 	=> esc_html__( 'Show Share Socials', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_share_socials',
						'type' 		=> 'checkbox'
					]); // End show share socials

					// Show Comment
					$wp_customize->add_setting( 'single_doc_show_comment', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_doc_show_comment', [
						'label' 	=> esc_html__( 'Show Comment', 'ova-doc' ),
						'section' 	=> 'ova_doc_single_section',
						'settings' 	=> 'single_doc_show_comment',
						'type' 		=> 'checkbox'
					]); // End show comment
				// End Single section
			// End Document panel
		}
	}

	new Ova_Doc_Customize();
}