<?php defined( 'ABSPATH' ) || exit;

if ( !class_exists( 'Ova_Tema_Customize' ) ) {

	class Ova_Tema_Customize {

		public function __construct() {
			// Register customize controls
			add_action( 'customize_register', array( $this, 'register_customize_controls' ) );
		}

		public function register_customize_controls( $wp_customize ) {
			$this->customize_controls( $wp_customize );
			do_action( 'ova_team_customize_register', $wp_customize );
		}

		public function customize_controls( $wp_customize ) {
			// Team panel
			$wp_customize->add_panel( 'ova_team_panel', [
				'title' 	=> esc_html__( 'Team', 'ova-team' ),
		    	'priority' 	=> 5,
			]);
				// Archive section
				$wp_customize->add_section( 'ova_team_archive_section', [
					'title' 	=> esc_html__( 'Archive', 'ova-team' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_team_panel',
				]);
					// Posts per page
					$wp_customize->add_setting( 'ova_team_total_record', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '8',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_team_total_record', [
						'label' 	=> esc_html__( 'Posts per page', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'ova_team_total_record',
						'type' 		=> 'number'
					]); // End posts per page

					// Orderby
					$wp_customize->add_setting( 'ova_team_orderby', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'sort_order',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_team_orderby', [
						'label' 	=> esc_html__( 'Orderby', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'ova_team_orderby',
						'type' 		=> 'select',
						'choices' 	=> [
							'sort_order' 	=> esc_html__( 'Sort Order', 'ova-por' ),
							'ID' 			=> esc_html__( 'ID', 'ova-por' ),
							'title' 		=> esc_html__( 'Title', 'ova-por' ),
							'date' 			=> esc_html__( 'Date', 'ova-por' ),
							'rand' 			=> esc_html__( 'Random', 'ova-por' )
						]
					]); // End Orderby

					// Order
					$wp_customize->add_setting( 'ova_team_order', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'ASC',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control('ova_team_order', [
						'label' 	=> esc_html__( 'Order', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'ova_team_order',
						'type' 		=>'select',
						'choices' 	=> [
							'ASC' 	=> esc_html__( 'Ascending', 'ova-por' ),
							'DESC' 	=> esc_html__( 'Descending', 'ova-por' )
						]
					]); // End Order

					// Layout
					$wp_customize->add_setting( 'ova_team_layout', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'four_column',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'ova_team_layout', [
						'label' 	=> esc_html__( 'Layout', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'ova_team_layout',
						'type' 		=> 'select',
						'choices' 	=> [
							'two_column' 	=> __( '2 columns', 'ova-team' ),
							'three_column' 	=> __( '3 columns', 'ova-team' ),
							'four_column' 	=> __( '4 columns', 'ova-team' )
						]
					]); // End Layout

					// Background banner
					$wp_customize->add_setting( 'archive_background_team', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'archive_background_team', [
						'label' 	=> esc_html__( 'Background Banner', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_background_team' 
					])); // End Background banner

					// Header
					$wp_customize->add_setting( 'header_archive_team', array(
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					));
					$wp_customize->add_control( 'header_archive_team', array(
						'label' 	=> esc_html__( 'Header', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'header_archive_team',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					)); // End Header

					// Footer
					$wp_customize->add_setting( 'archive_footer_team', array(
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					));
					$wp_customize->add_control( 'archive_footer_team', array(
						'label' 	=> esc_html__( 'Footer', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_footer_team',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					)); // Footer

					// Show Avata
					$wp_customize->add_setting( 'archive_team_show_avata', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_avata', [
						'label' 	=> esc_html__( 'Show Avata', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_avata',
						'type' 		=> 'checkbox'
					]); // End Show Avata

					// Show Link of Avata
					$wp_customize->add_setting( 'archive_team_show_linkof_avata', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_linkof_avata', [
						'label' 	=> esc_html__( 'Show Link of Avata', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_linkof_avata',
						'type' 		=> 'checkbox'
					]); // End Show Link of Avata

					// Show Name
					$wp_customize->add_setting( 'archive_team_show_name', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_name', [
						'label' 	=> esc_html__( 'Show Name', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_name',
						'type' 		=> 'checkbox'
					]); // End Show Name

					// Show Link of Name
					$wp_customize->add_setting( 'archive_team_show_linkof_name', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_linkof_name', [
						'label' 	=> esc_html__( 'Show Link of Name', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_linkof_name',
						'type' 		=> 'checkbox'
					]); // End Show Name

					// Show Job
					$wp_customize->add_setting( 'archive_team_show_job', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_job', [
						'label' 	=> esc_html__( 'Show Job', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_job',
						'type' 		=> 'checkbox'
					]); // End Show Job

					// Show Email
					$wp_customize->add_setting( 'archive_team_show_email', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_email', [
						'label' 	=> esc_html__( 'Show Email', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_email',
						'type' 		=> 'checkbox'
					]); // End Show Email

					// Show Phone
					$wp_customize->add_setting( 'archive_team_show_phone', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_phone', [
						'label' 	=> esc_html__( 'Show Phone', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_phone',
						'type' 		=> 'checkbox'
					]); // End Show Phone

					// Show Socials
					$wp_customize->add_setting( 'archive_team_show_socials', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_socials', [
						'label' 	=> esc_html__( 'Show Socials', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_socials',
						'type' 		=> 'checkbox'
					]); // End Show Socials

					// Show Pagination
					$wp_customize->add_setting( 'archive_team_show_pagination', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'archive_team_show_pagination', [
						'label' 	=> esc_html__( 'Show Pagination', 'ova-team' ),
						'section' 	=> 'ova_team_archive_section',
						'settings' 	=> 'archive_team_show_pagination',
						'type' 		=> 'checkbox'
					]); // End Show Pagination
				// End Archive section
				
				// Single section
				$wp_customize->add_section( 'ova_team_single_section', [
					'title' 	=> esc_html__( 'Detail', 'ova-team' ),
					'priority' 	=> 30,
					'panel' 	=> 'ova_team_panel',
				]);
					// Background Banner
					$wp_customize->add_setting( 'single_background_team', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'single_background_team', [
						'label' 	=> esc_html__( 'Background Banner', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_background_team'  
					])); // End Background Banner

					// Header
					$wp_customize->add_setting( 'header_single_team', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'header_single_team', [
						'label' 	=> esc_html__( 'Header', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'header_single_team',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_header', '' )
					]); // End Header

					// Footer
					$wp_customize->add_setting( 'single_footer_team', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> 'default',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_footer_team', [
						'label' 	=> esc_html__( 'Footer', 'ova-team' ),
						'section' 	=> 'ova_team_section',
						'settings' 	=> 'single_footer_team',
						'type' 		=> 'select',
						'choices' 	=> apply_filters( 'egovt_list_footer', '' )
					]); // End Footer

					// Show Avata
					$wp_customize->add_setting( 'single_team_show_avata', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_avata', [
						'label' 	=> esc_html__( 'Show Avata', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_avata',
						'type' 		=> 'checkbox'
					]); // End Show Avata

					// Show Name
					$wp_customize->add_setting( 'single_team_show_name', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_name', [
						'label' 	=> esc_html__( 'Show Name', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_name',
						'type' 		=> 'checkbox'
					]); // End Show Name

					// Show Job
					$wp_customize->add_setting( 'single_team_show_job', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_job', [
						'label' 	=> esc_html__( 'Show Job', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_job',
						'type' 		=> 'checkbox'
					]); // End Show Name

					// Show Expertise
					$wp_customize->add_setting( 'single_team_show_expertise', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_expertise', [
						'label' 	=> esc_html__( 'Show Expertise', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_expertise',
						'type' 		=> 'checkbox'
					]); // End Show Expertise

					// Show Experience
					$wp_customize->add_setting( 'single_team_show_experience', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_experience', [
						'label' 	=> esc_html__( 'Show Experience', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_experience',
						'type' 		=> 'checkbox'
					]); // End Show Experience

					// Show Email
					$wp_customize->add_setting( 'single_team_show_email', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_email', [
						'label' 	=> esc_html__( 'Show Email', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_email',
						'type' 		=> 'checkbox'
					]); // End Show Email

					// Show Phone
					$wp_customize->add_setting( 'single_team_show_phone', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_phone', [
						'label' 	=> esc_html__( 'Show Phone', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_phone',
						'type' 		=> 'checkbox'
					]); // End Show Phone

					// Show Socials
					$wp_customize->add_setting( 'single_team_show_socials', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_socials', [
						'label' 	=> esc_html__( 'Show Socials', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_socials',
						'type' 		=> 'checkbox'
					]); // End Show Socials

					// Show Excerpt 1
					$wp_customize->add_setting( 'single_team_show_excerpt1', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_excerpt1', [
						'label' 	=> esc_html__( 'Show Excerpt 1', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_excerpt1',
						'type' 		=> 'checkbox'
					]); // End Show Excerpt 1

					// Show Excerpt 2
					$wp_customize->add_setting( 'single_team_show_excerpt2', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_excerpt2', [
						'label' 	=> esc_html__( 'Show Excerpt 2', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_excerpt2',
						'type' 		=> 'checkbox'
					]); // End Show Excerpt 2

					// Show Signature
					$wp_customize->add_setting( 'single_team_show_signature', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_signature', [
						'label' 	=> esc_html__( 'Show Signature', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_signature',
						'type' 		=> 'checkbox'
					]); // End Show Signature

					// Show Icon Background
					$wp_customize->add_setting( 'single_team_show_icon', [
						'type' 				=> 'theme_mod', // or 'option'
						'capability' 		=> 'edit_theme_options',
						'theme_supports' 	=> '', // Rarely needed.
						'default' 			=> '1',
						'transport' 		=> 'refresh', // or postMessage
						'sanitize_callback' => 'sanitize_text_field' // Get function name
					]);
					$wp_customize->add_control( 'single_team_show_icon', [
						'label' 	=> esc_html__( 'Show Icon Background', 'ova-team' ),
						'section' 	=> 'ova_team_single_section',
						'settings' 	=> 'single_team_show_icon',
						'type' 		=> 'checkbox'
					]); // End Show Icon Background
				// End Single section
			// End Team panel
		}
	}

	new Ova_Tema_Customize();
}