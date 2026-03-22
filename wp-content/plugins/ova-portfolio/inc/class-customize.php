<?php defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Ova_Por_Customize' ) ) {

	class Ova_Por_Customize {

		public function __construct() {
			// Register customize controls
			add_action( 'customize_register', [ $this, 'register_customize_controls' ] );
		}

		public function register_customize_controls( $wp_customize ) {
			$this->customize_controls( $wp_customize );
			do_action( 'ova_por_customize_register', $wp_customize );
		}

		public function customize_controls( $wp_customize ) {
			// Portfolio panel
			$wp_customize->add_panel( 'ova_por_panel', [
				'title' 	=> esc_html__( 'Portfolio', 'ova-por' ),
		    	'priority' 	=> 5,
			]);

				// Archive section
				$wp_customize->add_section( 'ova_por_archive_section', [
					'title' 	=> esc_html__( 'Archive', 'ova-por' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_por_panel',
				]);

					// Type
					$wp_customize->add_setting( 'ova_por_archive_type', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'classic',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_por_archive_type', [
						'label' 	=> esc_html__( 'Type', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'ova_por_archive_type',
						'type' 		=> 'select',
						'choices' 	=> [
							'classic' 	=> esc_html__( 'Classic', 'ova-por' ),
							'modern' 	=> esc_html__( 'Modern', 'ova-por' ),
							'grid' 		=> esc_html__( 'Grid', 'ova-por' )
						]
					]); // End type

					// Layout
					$wp_customize->add_setting( 'ova_por_layout', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'three_column',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_por_layout', array(
						'label' 	=> esc_html__( 'Layout', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'ova_por_layout',
						'type' 		=> 'select',
						'choices' 	=> [
							'two_column' 	=> __( '2 columns', 'ova-por' ),
							'three_column' 	=> __( '3 columns', 'ova-por' ),
							'four_column' 	=> __( '4 columns', 'ova-por' )
						]
					)); // End layout

					// Posts per page
					$wp_customize->add_setting( 'ova_por_total_record', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '9',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_por_total_record', [
						'label' 	=> esc_html__( 'Posts per page', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'ova_por_total_record',
						'type' 		=> 'number'
					]); // End posts per page

					// Order
					$wp_customize->add_setting( 'ova_por_order', [
						'type' 				=> 'theme_mod', // or 'option'
					  	'capability' 		=> 'edit_theme_options',
					  	'theme_supports' 	=> '', // Rarely needed.
					  	'default' 			=> 'ASC',
					  	'transport' 		=> 'refresh', // or postMessage
					  	'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_por_order', [
						'label' 	=> esc_html__( 'Order', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'ova_por_order',
						'type' 		=> 'select',
						'choices' 	=> [
							'ASC' 	=> esc_html__( 'Ascending', 'ova-por' ),
							'DESC' 	=> esc_html__( 'Descending', 'ova-por' )
						]
					]); // End order

					// Orderby
					$wp_customize->add_setting( 'ova_por_orderby', [
						'type' 				=> 'theme_mod', // or 'option'
					  	'capability' 		=> 'edit_theme_options',
					  	'theme_supports' 	=> '', // Rarely needed.
					  	'default' 			=> 'sort_order',
					  	'transport' 		=> 'refresh', // or postMessage
					  	'sanitize_callback' => 'sanitize_text_field' // Get function name 
					  ]);
					$wp_customize->add_control( 'ova_por_orderby', [
						'label' 	=> esc_html__( 'Orderby','ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'ova_por_orderby',
						'type' 		=> 'select',
						'choices' 	=> [
							'sort_order' 	=> esc_html__( 'Sort Order', 'ova-por' ),
							'ID' 			=> esc_html__( 'ID', 'ova-por' ),
							'title' 		=> esc_html__( 'Title', 'ova-por' ),
							'date' 			=> esc_html__( 'Date', 'ova-por' ),
							'rand' 			=> esc_html__( 'Random', 'ova-por' )
						]
					]); // End orderby

					// Background
					$wp_customize->add_setting( 'archive_background_por', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'archive_background_por', [
						'label' 	=> esc_html__( 'Background banner', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_background_por', 
					])); // End background

					// Header
					$wp_customize->add_setting( 'header_archive_por', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'header_archive_por', [
						'label' 	=> esc_html__( 'Header', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'header_archive_por',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End header

					// Footer
					$wp_customize->add_setting( 'archive_footer_por', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'archive_footer_por', [
						'label' 	=> esc_html__( 'Footer', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_footer_por',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show filter
					$wp_customize->add_setting( 'archive_por_show_filter', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_filter', [
						'label' 	=> esc_html__( 'Show Filter', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_filter',
						'type' 		=> 'checkbox'
					]); // End show filter

					// Show thumbnail
					$wp_customize->add_setting( 'archive_por_show_thumbnail', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_thumbnail', [
						'label' 	=> esc_html__( 'Show Thumbnail', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_thumbnail',
						'type' 		=> 'checkbox'
					]); // End show thumbnail

					// Show link of image
					$wp_customize->add_setting( 'archive_por_show_linkof_image', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_linkof_image', [
						'label' 	=> esc_html__( 'Show Link of Image', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_linkof_image',
						'type' 		=> 'checkbox'
					]); // End show link of image

					// Show count of image
					$wp_customize->add_setting( 'archive_por_show_countof_image', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_countof_image', [
						'label' 	=> esc_html__( 'Show Count of Images', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_countof_image',
						'type' 		=> 'checkbox'
					]); // End show count of image

					// Show image icon
					$wp_customize->add_setting( 'archive_por_show_image_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_image_icon', [
						'label' 	=> esc_html__( 'Show Image Icon', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_image_icon',
						'type' 		=> 'checkbox'
					]); // End image icon

					// Show category
					$wp_customize->add_setting( 'archive_por_show_category', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_category', [
						'label' 	=> esc_html__( 'Show Category', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_category',
						'type' 		=> 'checkbox'
					]); // End category

					// Show title
					$wp_customize->add_setting( 'archive_por_show_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_title', [
						'label' 	=> esc_html__( 'Show Title', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_title',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show link of title
					$wp_customize->add_setting( 'archive_por_show_linkof_title', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_linkof_title', [
						'label' 	=> esc_html__( 'Show Link of Title', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_linkof_title',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show arrow icon
					$wp_customize->add_setting( 'archive_por_show_arrow_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_arrow_icon', [
						'label' 	=> esc_html__( 'Show Arrow Icon', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_arrow_icon',
						'type' 		=> 'checkbox'
					]); // End show title

					// Show load more button
					$wp_customize->add_setting( 'archive_por_show_load_more', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_por_show_load_more', [
						'label' 	=> esc_html__( 'Show Load More', 'ova-por' ),
						'section' 	=> 'ova_por_archive_section',
						'settings' 	=> 'archive_por_show_load_more',
						'type' 		=> 'checkbox'
					]); // End show load more button
				// End archive section
				
				// Single section
				$wp_customize->add_section( 'ova_por_single_section', [
					'title' 	=> esc_html__( 'Detail', 'ova-por' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_por_panel',
				]);

					// Type
					$wp_customize->add_setting( 'ova_por_single_type', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'type1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'ova_por_single_type', [
						'label' 	=> esc_html__( 'Type','ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'ova_por_single_type',
						'type' 		=> 'select',
						'choices' 	=> [
							'type1' => esc_html__( 'Type 1', 'ova-por' ),
							'type2' => esc_html__( 'Type 2', 'ova-por' ),
							'type3' => esc_html__( 'Type 3', 'ova-por' )
						]
					]); // End type

					// Background
					$wp_customize->add_setting( 'single_background_por', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'single_background_por', [
						'label' 	=> esc_html__( 'Background banner', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_background_por'
					])); // End background

					// Header
					$wp_customize->add_setting( 'header_single_por', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'header_single_por', [
						'label' 	=> esc_html__( 'Header','ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'header_single_por',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End header

					// Footer
					$wp_customize->add_setting( 'single_footer_por', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name 
					]);
					$wp_customize->add_control( 'single_footer_por', [
						'label' 	=> esc_html__( 'Footer', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_footer_por',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End footer

					// Show gallery
					$wp_customize->add_setting( 'single_por_show_gallery', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_gallery', [
						'label' 	=> esc_html__( 'Show Gallery', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_gallery',
						'type' 		=> 'checkbox'
					]); // End show gallery

					// Show category
					$wp_customize->add_setting( 'single_por_show_category', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_category', [
						'label' 	=> esc_html__( 'Show Category', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_category',
						'type' 		=> 'checkbox'
					]); // End show category

					// Show date
					$wp_customize->add_setting( 'single_por_show_date', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_date', [
						'label' 	=> esc_html__( 'Show Date', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_date',
						'type' 		=> 'checkbox'
					]); // End show date

					// Show location
					$wp_customize->add_setting( 'single_por_show_location', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_location', [
						'label' 	=> esc_html__( 'Show Location', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_location',
						'type' 		=> 'checkbox'
					]); // End show location

					// Show department
					$wp_customize->add_setting( 'single_por_show_department', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_department', [
						'label' 	=> esc_html__( 'Show Department', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_department',
						'type' 		=> 'checkbox'
					]); // End show department

					// Show share social
					$wp_customize->add_setting( 'single_por_show_share_social', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_share_social', [
						'label' 	=> esc_html__( 'Show Share Social', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_share_social',
						'type' 		=> 'checkbox'
					]); // End show share social

					// Show next/prev
					$wp_customize->add_setting( 'single_por_show_next_perv', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_next_perv', [
						'label' 	=> esc_html__( 'Show Next/Prev', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_next_perv',
						'type' 		=> 'checkbox'
					]); // End show next/prev

					// Show related projects
					$wp_customize->add_setting( 'single_por_show_related_projects', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_por_show_related_projects', [
						'label' 	=> esc_html__( 'Show Related Projects', 'ova-por' ),
						'section' 	=> 'ova_por_single_section',
						'settings' 	=> 'single_por_show_related_projects',
						'type' 		=> 'checkbox'
					]); // End show related projects
				// End single section
			// End portfolio panel
		}
	}

	new Ova_Por_Customize();
}