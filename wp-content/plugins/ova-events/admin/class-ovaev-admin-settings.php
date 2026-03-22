<?php defined( 'ABSPATH' ) || exit;

if ( !class_exists( 'OVAEV_Admin_Settings' ) ) {

	/**
	 * Make Admin Class
	 */
	class OVAEV_Admin_Settings {
		/**
		 * Construct Admin
		 */
		public function __construct(){
			add_action( 'admin_enqueue_scripts', array( $this, 'ovaev_load_media' ) );
			add_action( 'admin_init', array( $this, 'register_options' ) );
		}

		public function ovaev_load_media() {
			wp_enqueue_media();
		}

		public function print_options_section() {
			return true;
		}

		public function register_options() {
			register_setting(
				'ovaev_options_group', // Option group
				'ovaev_options', // Name Option
				array( $this, 'settings_callback' ) // Call Back
			);

			/**
			 * General Settings
			 */
			// Add Section: General Settings
			add_settings_section(
				'ovaev_general_section_id', // ID
				esc_html__('General Setting', 'ovaev'), // Title
				array( $this, 'print_options_section' ),
				'ovaev_general_settings' // Page
			);

			add_settings_field(
				'archive_event_format_date', // ID
				esc_html__('Date Format','ovaev'),
				array( $this, 'archive_event_format_date' ),
				'ovaev_general_settings', // Page
				'ovaev_general_section_id' // Section ID
			);

			add_settings_field(
				'archive_event_format_time', // ID
				esc_html__('Time Format','ovaev'),
				array( $this, 'archive_event_format_time' ),
				'ovaev_general_settings', // Page
				'ovaev_general_section_id' // Section ID
			);

			add_settings_field(
				'archive_format_date_lang', // ID
				esc_html__('Calendar Language','ovaev'),
				array( $this, 'archive_format_date_lang' ),
				'ovaev_general_settings', // Page
				'ovaev_general_section_id' // Section ID
			);

			/**
			 * Basic Settings
			 */

			/** Add Section: Archive Event Settings **/
			add_settings_section(
				'ovaev_archive_event_section_id', // ID
				esc_html__('Archive Event Setting', 'ovaev'), // Title
				array( $this, 'print_options_section' ),
				'ovaev_archive_event_settings' // Page
			);

			add_settings_field(
				'archive_event_type', // ID
				esc_html__('Template','ovaev'),
				array( $this, 'archive_event_type' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			add_settings_field(
				'ovaev_show_past', // ID
				esc_html__('Show event in past','ovaev'),
				array( $this, 'ovaev_show_past' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			add_settings_field(
				'archive_event_orderby', // ID
				esc_html__('Order By','ovaev'),
				array( $this, 'archive_event_orderby' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			add_settings_field(
				'archive_event_order', // ID
				esc_html__('Order','ovaev'),
				array( $this, 'archive_event_order' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			add_settings_field(
				'archive_event_bg', // ID
				esc_html__('Header Background','ovaev'),
				array( $this, 'archive_event_bg' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			add_settings_field(
				'archive_event_header', // ID
				esc_html__('Header','ovaev'),
				array( $this, 'archive_event_header' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			add_settings_field(
				'archive_event_footer', // ID
				esc_html__('Footer','ovaev'),
				array( $this, 'archive_event_footer' ),
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			);

			// Show search form
			add_settings_field(
				'archive_event_show_search_form',
				esc_html__( 'Show Search Form', 'ovaev' ),
				[ $this, 'archive_event_show_search_form' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Thumbnail
			add_settings_field(
				'archive_event_show_thumbnail',
				esc_html__( 'Show Thumbnail', 'ovaev' ),
				[ $this, 'archive_event_show_thumbnail' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Category
			add_settings_field(
				'archive_event_show_category',
				esc_html__( 'Show Category', 'ovaev' ),
				[ $this, 'archive_event_show_category' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Title
			add_settings_field(
				'archive_event_show_title',
				esc_html__( 'Show Title', 'ovaev' ),
				[ $this, 'archive_event_show_title' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Simple Date
			add_settings_field(
				'archive_event_show_simple_date',
				esc_html__( 'Show Simple Date', 'ovaev' ),
				[ $this, 'archive_event_show_simple_date' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Full Date
			add_settings_field(
				'archive_event_show_full_date',
				esc_html__( 'Show Full Date', 'ovaev' ),
				[ $this, 'archive_event_show_full_date' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Date Location
			add_settings_field(
				'archive_event_show_location',
				esc_html__( 'Show Location', 'ovaev' ),
				[ $this, 'archive_event_show_location' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show More Details
			add_settings_field(
				'archive_event_show_more_details',
				esc_html__( 'Show More Details', 'ovaev' ),
				[ $this, 'archive_event_show_more_details' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			// Show Pagination
			add_settings_field(
				'archive_event_show_pagination',
				esc_html__( 'Show Pagination', 'ovaev' ),
				[ $this, 'archive_event_show_pagination' ],
				'ovaev_archive_event_settings', // Page
				'ovaev_archive_event_section_id' // Section ID
			); // End

			/** Add Section: Single Event Settings **/
			add_settings_section(
				'ovaev_single_event_section_id', // ID
				esc_html__('Single Event Setting', 'ovaev'), // Title
				array( $this, 'print_options_section' ),
				'ovaev_single_event_settings' // Page
			);

			add_settings_field(
				'single_event_bg', // ID
				esc_html__('Header Background','ovaev'),
				array( $this, 'single_event_bg' ),
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			);

			add_settings_field(
				'single_event_header', // ID
				esc_html__('Header','ovaev'),
				array( $this, 'single_event_header' ),
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			);

			add_settings_field(
				'single_event_footer', // ID
				esc_html__('Footer','ovaev'),
				array( $this, 'single_event_footer' ),
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			);

			add_settings_field(
				'google_key_map', // ID
				esc_html__('Google Key Map','ovaev'),
				array( $this, 'google_key_map' ),
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			);

			add_settings_field(
				'event_map_zoom', // ID
				esc_html__('Google Map Zoom','ovaev'),
				array( $this, 'event_map_zoom' ),
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			);

			// Show image
			add_settings_field(
				'single_event_show_image',
				esc_html__( 'Show Image', 'ovaev' ),
				[ $this, 'single_event_show_image' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show date
			add_settings_field(
				'single_event_show_date',
				esc_html__( 'Show Date', 'ovaev' ),
				[ $this, 'single_event_show_date' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show time
			add_settings_field(
				'single_event_show_time',
				esc_html__( 'Show Time', 'ovaev' ),
				[ $this, 'single_event_show_time' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show location
			add_settings_field(
				'single_event_show_location',
				esc_html__( 'Show Location', 'ovaev' ),
				[ $this, 'single_event_show_location' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show category
			add_settings_field(
				'single_event_show_category',
				esc_html__( 'Show Category', 'ovaev' ),
				[ $this, 'single_event_show_category' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show map tab
			add_settings_field(
				'single_event_show_map',
				esc_html__( 'Show Map Tab', 'ovaev' ),
				[ $this, 'single_event_show_map' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show map tab
			add_settings_field(
				'single_event_show_contact_details',
				esc_html__( 'Show Contact Details Tab', 'ovaev' ),
				[ $this, 'single_event_show_contact_details' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show organizer name
			add_settings_field(
				'single_event_show_organizer_name',
				esc_html__( 'Show Organizer Name', 'ovaev' ),
				[ $this, 'single_event_show_organizer_name' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show organizer email
			add_settings_field(
				'single_event_show_organizer_email',
				esc_html__( 'Show Organizer Email', 'ovaev' ),
				[ $this, 'single_event_show_organizer_email' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show organizer phone
			add_settings_field(
				'single_event_show_organizer_phone',
				esc_html__( 'Show Organizer Phone', 'ovaev' ),
				[ $this, 'single_event_show_organizer_phone' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show organizer website
			add_settings_field(
				'single_event_show_organizer_website',
				esc_html__( 'Show Organizer Website', 'ovaev' ),
				[ $this, 'single_event_show_organizer_website' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show gallery tab
			add_settings_field(
				'single_event_show_gallery',
				esc_html__( 'Show Gallery Tab', 'ovaev' ),
				[ $this, 'single_event_show_gallery' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show tag
			add_settings_field(
				'single_event_show_tag',
				esc_html__( 'Show Tag', 'ovaev' ),
				[ $this, 'single_event_show_tag' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show navigation
			add_settings_field(
				'single_event_show_navigation',
				esc_html__( 'Show Navigation', 'ovaev' ),
				[ $this, 'single_event_show_navigation' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show share social
			add_settings_field(
				'single_event_show_share_social',
				esc_html__( 'Show Share Social', 'ovaev' ),
				[ $this, 'single_event_show_share_social' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show related events
			add_settings_field(
				'single_event_show_related_events',
				esc_html__( 'Show Related Events', 'ovaev' ),
				[ $this, 'single_event_show_related_events' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show comment
			add_settings_field(
				'single_event_show_comment',
				esc_html__( 'Show Comment', 'ovaev' ),
				[ $this, 'single_event_show_comment' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End

			// Show sidebar
			add_settings_field(
				'single_event_show_sidebar',
				esc_html__( 'Show Sidebar', 'ovaev' ),
				[ $this, 'single_event_show_sidebar' ],
				'ovaev_single_event_settings', // Page
				'ovaev_single_event_section_id' // Section ID
			); // End
		}

		public function settings_callback( $input ) {
			$new_input = array();

			if( isset( $input['single_event_bg'] ) )
				$new_input['single_event_bg'] = sanitize_text_field( $input['single_event_bg'] ) ? sanitize_text_field( $input['single_event_bg'] ) : '';

			if( isset( $input['single_event_header'] ) )
				$new_input['single_event_header'] = sanitize_text_field( $input['single_event_header'] ) ? sanitize_text_field( $input['single_event_header'] ) : 'default';

			if( isset( $input['single_event_footer'] ) )
				$new_input['single_event_footer'] = sanitize_text_field( $input['single_event_footer'] ) ? sanitize_text_field( $input['single_event_footer'] ) : 'default';

			if( isset( $input['google_key_map'] ) )
				$new_input['google_key_map'] = sanitize_text_field( $input['google_key_map'] ) ? sanitize_text_field( $input['google_key_map'] ) : '';

			if( isset( $input['event_map_zoom'] ) )
				$new_input['event_map_zoom'] = sanitize_text_field( $input['event_map_zoom'] ) ? sanitize_text_field( $input['event_map_zoom'] ) : '17';

			if( isset( $input['ovaev_show_past'] ) )
				$new_input['ovaev_show_past'] = sanitize_text_field( $input['ovaev_show_past'] ) ? sanitize_text_field( $input['ovaev_show_past'] ) : 'yes';

			if( isset( $input['archive_event_orderby'] ) )
				$new_input['archive_event_orderby'] = sanitize_text_field( $input['archive_event_orderby'] ) ? sanitize_text_field( $input['archive_event_orderby'] ) : 'title';

			if( isset( $input['archive_event_order'] ) )
				$new_input['archive_event_order'] = sanitize_text_field( $input['archive_event_order'] ) ? sanitize_text_field( $input['archive_event_order'] ) : 'ASC';

			if( isset( $input['archive_event_type'] ) )
				$new_input['archive_event_type'] = sanitize_text_field( $input['archive_event_type'] ) ? sanitize_text_field( $input['archive_event_type'] ) : 'type1';

			if( isset( $input['archive_event_bg'] ) )
				$new_input['archive_event_bg'] = sanitize_text_field( $input['archive_event_bg'] ) ? sanitize_text_field( $input['archive_event_bg'] ) : '';

			if( isset( $input['archive_event_header'] ) )
				$new_input['archive_event_header'] = sanitize_text_field( $input['archive_event_header'] ) ? sanitize_text_field( $input['archive_event_header'] ) : 'default';


			if( isset( $input['archive_event_footer'] ) )
				$new_input['archive_event_footer'] = sanitize_text_field( $input['archive_event_footer'] ) ? sanitize_text_field( $input['archive_event_footer'] ) : 'default';


			if( isset( $input['archive_event_format_date'] ) )
				$new_input['archive_event_format_date'] = sanitize_text_field( $input['archive_event_format_date'] ) ? sanitize_text_field( $input['archive_event_format_date'] ) : 'd-m-Y';

			if( isset( $input['archive_format_date_lang'] ) )
				$new_input['archive_format_date_lang'] = sanitize_text_field( $input['archive_format_date_lang'] ) ? sanitize_text_field( $input['archive_format_date_lang'] ) : 'en';

			if( isset( $input['archive_event_format_time'] ) )
				$new_input['archive_event_format_time'] = sanitize_text_field( $input['archive_event_format_time'] ) ? sanitize_text_field( $input['archive_event_format_time'] ) : 'H:i';

			// Show search form
			if ( isset( $input['archive_event_show_search_form'] ) ) {
				$new_input['archive_event_show_search_form'] = sanitize_text_field( $input['archive_event_show_search_form'] ) ? sanitize_text_field( $input['archive_event_show_search_form'] ) : 'no';
			}

			// Show thumbnail
			if ( isset( $input['archive_event_show_thumbnail'] ) ) {
				$new_input['archive_event_show_thumbnail'] = sanitize_text_field( $input['archive_event_show_thumbnail'] ) ? sanitize_text_field( $input['archive_event_show_thumbnail'] ) : 'no';
			}

			// Show category
			if ( isset( $input['archive_event_show_category'] ) ) {
				$new_input['archive_event_show_category'] = sanitize_text_field( $input['archive_event_show_category'] ) ? sanitize_text_field( $input['archive_event_show_category'] ) : 'no';
			}

			// Show title
			if ( isset( $input['archive_event_show_title'] ) ) {
				$new_input['archive_event_show_title'] = sanitize_text_field( $input['archive_event_show_title'] ) ? sanitize_text_field( $input['archive_event_show_title'] ) : 'no';
			}

			// Show simple date
			if ( isset( $input['archive_event_show_simple_date'] ) ) {
				$new_input['archive_event_show_simple_date'] = sanitize_text_field( $input['archive_event_show_simple_date'] ) ? sanitize_text_field( $input['archive_event_show_simple_date'] ) : 'no';
			}

			// Show full date
			if ( isset( $input['archive_event_show_full_date'] ) ) {
				$new_input['archive_event_show_full_date'] = sanitize_text_field( $input['archive_event_show_full_date'] ) ? sanitize_text_field( $input['archive_event_show_full_date'] ) : 'no';
			}

			// Show location
			if ( isset( $input['archive_event_show_location'] ) ) {
				$new_input['archive_event_show_location'] = sanitize_text_field( $input['archive_event_show_location'] ) ? sanitize_text_field( $input['archive_event_show_location'] ) : 'no';
			}

			// Show more details
			if ( isset( $input['archive_event_show_more_details'] ) ) {
				$new_input['archive_event_show_more_details'] = sanitize_text_field( $input['archive_event_show_more_details'] ) ? sanitize_text_field( $input['archive_event_show_more_details'] ) : 'no';
			}

			// Show pagination
			if ( isset( $input['archive_event_show_pagination'] ) ) {
				$new_input['archive_event_show_pagination'] = sanitize_text_field( $input['archive_event_show_pagination'] ) ? sanitize_text_field( $input['archive_event_show_pagination'] ) : 'no';
			}

			// Single
			// Show image
			if ( isset( $input['single_event_show_image'] ) ) {
				$new_input['single_event_show_image'] = sanitize_text_field( $input['single_event_show_image'] ) ? sanitize_text_field( $input['single_event_show_image'] ) : 'no';
			}

			// Show date
			if ( isset( $input['single_event_show_date'] ) ) {
				$new_input['single_event_show_date'] = sanitize_text_field( $input['single_event_show_date'] ) ? sanitize_text_field( $input['single_event_show_date'] ) : 'no';
			}

			// Show time
			if ( isset( $input['single_event_show_time'] ) ) {
				$new_input['single_event_show_time'] = sanitize_text_field( $input['single_event_show_time'] ) ? sanitize_text_field( $input['single_event_show_time'] ) : 'no';
			}

			// Show location
			if ( isset( $input['single_event_show_location'] ) ) {
				$new_input['single_event_show_location'] = sanitize_text_field( $input['single_event_show_location'] ) ? sanitize_text_field( $input['single_event_show_location'] ) : 'no';
			}

			// Show category
			if ( isset( $input['single_event_show_category'] ) ) {
				$new_input['single_event_show_category'] = sanitize_text_field( $input['single_event_show_category'] ) ? sanitize_text_field( $input['single_event_show_category'] ) : 'no';
			}

			// Show map tab
			if ( isset( $input['single_event_show_map'] ) ) {
				$new_input['single_event_show_map'] = sanitize_text_field( $input['single_event_show_map'] ) ? sanitize_text_field( $input['single_event_show_map'] ) : 'no';
			}

			// Show contact details tab
			if ( isset( $input['single_event_show_contact_details'] ) ) {
				$new_input['single_event_show_contact_details'] = sanitize_text_field( $input['single_event_show_contact_details'] ) ? sanitize_text_field( $input['single_event_show_contact_details'] ) : 'no';
			}

			// Show organizer name
			if ( isset( $input['single_event_show_organizer_name'] ) ) {
				$new_input['single_event_show_organizer_name'] = sanitize_text_field( $input['single_event_show_organizer_name'] ) ? sanitize_text_field( $input['single_event_show_organizer_name'] ) : 'no';
			}

			// Show organizer email
			if ( isset( $input['single_event_show_organizer_email'] ) ) {
				$new_input['single_event_show_organizer_email'] = sanitize_text_field( $input['single_event_show_organizer_email'] ) ? sanitize_text_field( $input['single_event_show_organizer_email'] ) : 'no';
			}

			// Show organizer phone
			if ( isset( $input['single_event_show_organizer_phone'] ) ) {
				$new_input['single_event_show_organizer_phone'] = sanitize_text_field( $input['single_event_show_organizer_phone'] ) ? sanitize_text_field( $input['single_event_show_organizer_phone'] ) : 'no';
			}

			// Show organizer website
			if ( isset( $input['single_event_show_organizer_website'] ) ) {
				$new_input['single_event_show_organizer_website'] = sanitize_text_field( $input['single_event_show_organizer_website'] ) ? sanitize_text_field( $input['single_event_show_organizer_website'] ) : 'no';
			}

			// Show gallery tab
			if ( isset( $input['single_event_show_gallery'] ) ) {
				$new_input['single_event_show_gallery'] = sanitize_text_field( $input['single_event_show_gallery'] ) ? sanitize_text_field( $input['single_event_show_gallery'] ) : 'no';
			}

			// Show tag
			if ( isset( $input['single_event_show_tag'] ) ) {
				$new_input['single_event_show_tag'] = sanitize_text_field( $input['single_event_show_tag'] ) ? sanitize_text_field( $input['single_event_show_tag'] ) : 'no';
			}

			// Show navigation
			if ( isset( $input['single_event_show_navigation'] ) ) {
				$new_input['single_event_show_navigation'] = sanitize_text_field( $input['single_event_show_navigation'] ) ? sanitize_text_field( $input['single_event_show_navigation'] ) : 'no';
			}

			// Show share social
			if ( isset( $input['single_event_show_share_social'] ) ) {
				$new_input['single_event_show_share_social'] = sanitize_text_field( $input['single_event_show_share_social'] ) ? sanitize_text_field( $input['single_event_show_share_social'] ) : 'no';
			}

			// Show related events
			if ( isset( $input['single_event_show_related_events'] ) ) {
				$new_input['single_event_show_related_events'] = sanitize_text_field( $input['single_event_show_related_events'] ) ? sanitize_text_field( $input['single_event_show_related_events'] ) : 'no';
			}

			// Show comment
			if ( isset( $input['single_event_show_comment'] ) ) {
				$new_input['single_event_show_comment'] = sanitize_text_field( $input['single_event_show_comment'] ) ? sanitize_text_field( $input['single_event_show_comment'] ) : 'no';
			}

			// Show sidebar
			if ( isset( $input['single_event_show_sidebar'] ) ) {
				$new_input['single_event_show_sidebar'] = sanitize_text_field( $input['single_event_show_sidebar'] ) ? sanitize_text_field( $input['single_event_show_sidebar'] ) : 'no';
			}

			return $new_input;
		}


		public static function create_admin_setting_page() { ?>
			<div class="wrap">
				<h1><?php esc_html_e( "Event Settings", "ovaev" ); ?></h1>
				<form method="post" action="options.php" autocomplete="off">
					<div id="tabs">
						<?php settings_fields( 'ovaev_options_group' ); // Options group ?>
						<!-- Menu Tab -->
						<ul>
							<li>
								<a href="#ovaev_general_settings">
									<?php esc_html_e( 'General Settings', 'ovaev' ); ?>
								</a>
							</li>
							<li>
								<a href="#ovaev_event_settings">
									<?php esc_html_e( 'Event Settings', 'ovaev' ); ?>
								</a>
							</li>
						</ul>

						<!-- General Settings -->  
						<div id="ovaev_general_settings" class="ovaev_admin_settings">
							<?php do_settings_sections( 'ovaev_general_settings' ); // Page ?>
						</div>

						<!-- Event Settings -->  
						<div id="ovaev_event_settings" class="ovaev_admin_settings">
							<?php do_settings_sections( 'ovaev_archive_event_settings' ); // Page ?>
							<hr>
							<?php do_settings_sections( 'ovaev_single_event_settings' ); // Page ?>
						</div>
					</div>
					<?php submit_button(); ?>
				</form>
			</div>
		<?php }

		/***** Archive Event Settings *****/
		public function ovaev_show_past() {
			$ovaev_show_past = OVAEV_Settings::ovaev_show_past();
			$ovaev_show_past = isset( $ovaev_show_past ) ? $ovaev_show_past : 'yes';

			$yes = ( 'yes' == $ovaev_show_past ) ? 'selected' : '';
			$no  = ( 'no' == $ovaev_show_past ) ? 'selected' : '';

			?>
			<select name="ovaev_options[ovaev_show_past]" id="ovaev_show_past">
				<option <?php echo esc_attr( $yes ); ?> value="yes">
					<?php echo esc_html__( 'Yes', 'ovaev' ); ?>
				</option>
				<option <?php echo esc_attr( $no ); ?> value="no">
					<?php echo esc_html__( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		public function archive_event_orderby() {
			$archive_event_orderby = OVAEV_Settings::archive_event_orderby();
			$archive_event_orderby = isset( $archive_event_orderby ) ? $archive_event_orderby : 'title';

			$title             = ( 'title' == $archive_event_orderby) ? 'selected' : '';
			$event_custom_sort = ( 'event_custom_sort' == $archive_event_orderby) ? 'selected' : '';
			$ovaev_start_date  = ( 'ovaev_start_date' == $archive_event_orderby) ? 'selected' : '';
			$id                = ( 'ID' == $archive_event_orderby) ? 'selected' : '';

			?>
			<select name="ovaev_options[archive_event_orderby]" id="archive_event_orderby">
				<option <?php echo esc_attr($title) ?> value="title"><?php echo esc_html__('Title', 'ovaev') ?></option>
				<option <?php echo esc_attr($event_custom_sort) ?> value="event_custom_sort"><?php echo esc_html__('Custom Sort', 'ovaev') ?></option>
				<option <?php echo esc_attr($ovaev_start_date) ?> value="ovaev_start_date"><?php echo esc_html__('Start Date', 'ovaev') ?></option>
				<option <?php echo esc_attr($id) ?> value="ID"><?php echo esc_html__('ID', 'ovaev') ?></option>
			</select>
			<?php
		}

		public function archive_event_order(){
			$archive_event_order = OVAEV_Settings::archive_event_order(); 	
			$archive_event_order = isset( $archive_event_order ) ? $archive_event_order : 'ASC';

			$asc_selected  = ('ASC' == $archive_event_order) ? 'selected' : '';
			$desc_selected = ('DESC' == $archive_event_order) ? 'selected' : '';

			?>
			<select name="ovaev_options[archive_event_order]" id="archive_event_order">
				<option <?php echo esc_attr($asc_selected) ?> value="ASC"><?php echo esc_html__('Increasing', 'ovaev') ?></option>
				<option <?php echo esc_attr($desc_selected) ?> value="DESC"><?php echo esc_html__('Decreasing', 'ovaev') ?></option>
			</select>
			<?php
		}

		public function archive_event_type(){
			$archive_event_type = OVAEV_Settings::archive_event_type(); 	
			$archive_event_type = isset( $archive_event_type ) ? $archive_event_type : 'ASC';

			$type1 = ('type1' == $archive_event_type) ? 'selected' : '';
			$type2 = ('type2' == $archive_event_type) ? 'selected' : '';
			$type3 = ('type3' == $archive_event_type) ? 'selected' : '';

			?>
			<select name="ovaev_options[archive_event_type]" id="archive_event_type">
				<option <?php echo esc_attr($type1) ?> value="type1"><?php echo esc_html__('List', 'ovaev') ?></option>
				<option <?php echo esc_attr($type2) ?> value="type2"><?php echo esc_html__('Grid', 'ovaev') ?></option>
				<option <?php echo esc_attr($type3) ?> value="type3"><?php echo esc_html__('Grid Sidebar', 'ovaev') ?></option>
			</select>
			<?php
		}

		public function archive_event_bg(){

			$archive_event_bg_button = OVAEV_Settings::archive_event_bg();
			?>
			<input id="archive_event_bg_upload" type="text" size="36" name="ovaev_options[archive_event_bg]" value="<?php echo esc_attr( $archive_event_bg_button ) ?>" />
			<input id="archive_event_bg_button" type="button" value="<?php echo esc_attr__( 'Upload Image', 'ovaev' ) ?>" />
			<br>
			<span><?php esc_html_e( 'Display when Header are using Heading Top Page Element', 'ovaev' ); ?> </span>
			<?php
		}

		public function archive_event_header(){
			$archive_event_header = OVAEV_Settings::archive_event_header();
			?>

			<?php 
			$lits_headers = apply_filters('egovt_list_header', '');

			?>
			<select name="ovaev_options[archive_event_header]" id="archive_event_header">
				<?php if( ! empty( $lits_headers ) ){
					foreach( $lits_headers as $key => $val  ){
						$selected = ($archive_event_header == $key) ? 'selected' : '';
					?>
					<option <?php echo esc_attr( $selected ) ?> value="<?php echo esc_attr( $key ) ?>">
						<?php echo esc_html( $val ) ?>
					</option>
					<?php
					}
				} ?>
			</select>
			<?php
		}

		public function archive_event_footer(){
			$archive_event_footer = OVAEV_Settings::archive_event_footer(); 
			?>

			<?php 
			$lits_headers = apply_filters('egovt_list_footer', '');

			?>
			<select name="ovaev_options[archive_event_footer]" id="archive_event_footer">
				<?php if( ! empty( $lits_headers ) ){
					foreach( $lits_headers as $key => $val  ){
						$selected = ($archive_event_footer == $key) ? 'selected' : '';
					?>
					<option <?php echo esc_attr( $selected ) ?> value="<?php echo esc_attr( $key ) ?>">
						<?php echo esc_html( $val ) ?>
					</option>
					<?php
					}
				} ?>
			</select>
			<?php
		}

		public function archive_event_format_date(){

			$archive_event_format_date = OVAEV_Settings::archive_event_format_date() ? OVAEV_Settings::archive_event_format_date() : 'd-m-Y';

			$date_format = apply_filters( 'ovaev_date_format' ,array(
				'd-m-Y'	=> 'd-m-Y',
				'm/d/Y'	=> 'm/d/Y',
				'Y/m/d'	=> 'Y/m/d',
				'Y-m-d'	=> 'Y-m-d',
			) );
			?>

			<select name="ovaev_options[archive_event_format_date]">
				<?php foreach ($date_format as $key => $value) { ?>
					<?php $selected = ( $archive_event_format_date == $key ) ? 'selected' : ''; ?>
					<option value="<?php echo $key; ?>" <?php echo $selected ?> >
						<?php echo $value; ?>
					</option>
				<?php } ?>
			</select>
			
		<?php 
		}

		public function archive_event_format_time(){
			$archive_event_format_time = OVAEV_Settings::archive_event_format_time() ? OVAEV_Settings::archive_event_format_time() : 'H:i';

			$time_format = apply_filters( 'ovaev_time_format', array(

				'H:i'	=> 'H:i'.' '.esc_html__( '24 hour', 'ovaev' ),
				'g:i A'	=> 'g:i A'.' '.esc_html__( '12 hour', 'ovaev' ),
				'g:i a'	=> 'g:i a'.' '.esc_html__( '12 hour', 'ovaev' ),
				
			) );
			?>

			<select name="ovaev_options[archive_event_format_time]">
				<?php foreach ($time_format as $key => $value) { ?>
					<?php $selected = ( $archive_event_format_time == $key ) ? 'selected' : ''; ?>
					<option value="<?php echo $key; ?>" <?php echo $selected ?> >
						<?php echo $value; ?>
					</option>
				<?php } ?>
			</select>
		<?php	
		}

		public function archive_format_date_lang(){
			$archive_format_date_lang = OVAEV_Settings::archive_format_date_lang() ? OVAEV_Settings::archive_format_date_lang() : 'en';

			$langauges = array(
				'ar'	=> esc_html__( 'Arabic', 'ovaev' ),
				'az'	=> esc_html__( 'Azerbaijanian', 'ovaev' ),
				'bg'	=> esc_html__( 'Bulgarian', 'ovaev' ),
				'bs'	=> esc_html__( 'Bosanski', 'ovaev' ),
				'ca'	=> esc_html__( 'Català', 'ovaev' ),
				'ch'	=> esc_html__( 'Simplified Chinese', 'ovaev' ),
				'cs'	=> esc_html__( 'Čeština', 'ovaev' ),
				'da'	=> esc_html__( 'Dansk', 'ovaev' ),
				'de'	=> esc_html__( 'German', 'ovaev' ),
				'el'	=> esc_html__( 'Ελληνικά', 'ovaev' ),
				'en'	=> esc_html__( 'English', 'ovaev' ),
				'en-GB'	=> esc_html__( 'English(British)', 'ovaev' ),
				'es'	=> esc_html__( 'Spanish', 'ovaev' ),
				'et'	=> esc_html__( 'Eesti', 'ovaev' ),
				'eu'	=> esc_html__( 'Euskara', 'ovaev' ),
				'fa'	=> esc_html__( 'Finnish(Suomi)', 'ovaev' ),
				'fr'	=> esc_html__( 'French', 'ovaev' ),
				'gl'	=> esc_html__( 'Galego', 'ovaev' ),
				'he'	=> esc_html__( 'Hebrew', 'ovaev' ),
				'hr'	=> esc_html__( 'Hrvatski', 'ovaev' ),
				'hu'	=> esc_html__( 'Hungarian', 'ovaev' ),
				'id'	=> esc_html__( 'Indonesian', 'ovaev' ),
				'it'	=> esc_html__( 'Italian', 'ovaev' ),
				'ja'	=> esc_html__( 'Japanese', 'ovaev' ),
				'ko'	=> esc_html__( 'Korean', 'ovaev' ),
				'kr'	=> esc_html__( 'Korean', 'ovaev' ),
				'lt'	=> esc_html__( 'Lithuanian', 'ovaev' ),
				'lv'	=> esc_html__( 'Latvian', 'ovaev' ),
				'mk'	=> esc_html__( 'Macedonian', 'ovaev' ),
				'mn'	=> esc_html__( 'Mongolian', 'ovaev' ),
				'nl'	=> esc_html__( 'Dutch', 'ovaev' ),
				'no'	=> esc_html__( 'Norwegian', 'ovaev' ),
				'pl'	=> esc_html__( 'Polish', 'ovaev' ),
				'pt'	=> esc_html__( 'Portuguese', 'ovaev' ),
				'pt-BR'	=> esc_html__( 'Português', 'ovaev' ),
				'ro'	=> esc_html__( 'Romanian', 'ovaev' ),
				'ru'	=> esc_html__( 'Russian', 'ovaev' ),
				'se'	=> esc_html__( 'Swedish', 'ovaev' ),
				'sk'	=> esc_html__( 'Slovenčina', 'ovaev' ),
				'sl'	=> esc_html__( 'Slovenščina', 'ovaev' ),
				'sq'	=> esc_html__( 'Albanian', 'ovaev' ),
				'sr'	=> esc_html__( 'Serbian', 'ovaev' ),
				'sr-YU'	=> esc_html__( 'Serbian (Srpski)', 'ovaev' ),
				'sv'	=> esc_html__( 'Svenska', 'ovaev' ),
				'th'	=> esc_html__( 'Thai', 'ovaev' ),
				'tr'	=> esc_html__( 'Turkish', 'ovaev' ),
				'uk'	=> esc_html__( 'Ukrainian', 'ovaev' ),
				'vi'	=> esc_html__( 'Vietnamese', 'ovaev' ),
				'zh'	=> esc_html__( 'Simplified Chinese ', 'ovaev' ),
				'zh-TW'	=> esc_html__( 'Traditional Chinese', 'ovaev' )
			);
			?>
			<select name="ovaev_options[archive_format_date_lang]">
				<?php foreach ($langauges as $key => $value) { ?>
					<?php $selected = ( $archive_format_date_lang == $key ) ? 'selected' : ''; ?>
					<option value="<?php echo $key; ?>" <?php echo $selected ?> >
						<?php echo $value; ?>
					</option>
				<?php } ?>
			</select>

			
		<?php }

		public function single_event_bg(){

			$single_event_bg_button = OVAEV_Settings::single_event_bg();
			?>
			<input id="single_event_bg_upload" type="text" size="36" name="ovaev_options[single_event_bg]" value="<?php echo esc_attr( $single_event_bg_button ) ?>" />
			<input id="single_event_bg_button" type="button" value="<?php echo esc_attr__( 'Upload Image', 'ovaev' ) ?>" />
			<br>
			<span><?php esc_html_e( 'Display when Header are using Heading Top Page Element', 'ovaev' ); ?> </span>
			<?php
		}

		public function single_event_header(){
			$single_event_header = OVAEV_Settings::single_event_header(); 
			?>

			<?php 
			$lits_headers = apply_filters('egovt_list_header', '');

			?>
			<select name="ovaev_options[single_event_header]" id="single_event_header">
				<?php if( ! empty( $lits_headers ) ){
					foreach( $lits_headers as $key => $val  ){
						$selected = ($single_event_header == $key) ? 'selected' : '';
					?>
					<option <?php echo esc_attr( $selected ) ?> value="<?php echo esc_attr( $key ) ?>">
						<?php echo esc_html( $val ) ?>
					</option>
					<?php
					}
				} ?>
			</select>
			<?php
		}

		public function single_event_footer(){
			$single_event_footer = OVAEV_Settings::single_event_footer(); 
			?>

			<?php 
			$lits_headers = apply_filters('egovt_list_footer', '');

			?>
			<select name="ovaev_options[single_event_footer]" id="single_event_footer">
				<?php if( ! empty( $lits_headers ) ){
					foreach( $lits_headers as $key => $val  ){
						$selected = ($single_event_footer == $key) ? 'selected' : '';
					?>
					<option <?php echo esc_attr( $selected ) ?> value="<?php echo esc_attr( $key ) ?>">
						<?php echo esc_html( $val ) ?>
					</option>
					<?php
					}
				} ?>
			</select>
			<?php
		}

		/*****  Single Event Settings *****/
		public function google_key_map(){
			$google_key_map =  esc_attr( OVAEV_Settings::google_key_map() );
			printf(
				'<input type="text" id="google_key_map"  name="ovaev_options[google_key_map]" value="%s" />',
				isset( $google_key_map ) ? $google_key_map : ''
			);

			echo '<br/>'; 
			esc_html_e('You can get here: https://developers.google.com/maps/documentation/javascript/get-api-key', 'ovaev');
		}

		public function event_map_zoom(){
			$event_map_zoom = OVAEV_Settings::event_map_zoom();
			$event_map_zoom = isset( $event_map_zoom ) ? $event_map_zoom : '17';

			printf(
				'<input type="number" id="event_map_zoom" name="ovaev_options[event_map_zoom]" value="%s" />',
				isset( $event_map_zoom ) ? $event_map_zoom : '17'
			);
		}

		/**
		 * Archive event show search form
		 */
		public function archive_event_show_search_form() {
			// Show search form
			$show_search_form = OVAEV_Settings::archive_event_show_search_form();
		?>
			<select name="ovaev_options[archive_event_show_search_form]">
				<option value="yes"<?php selected( $show_search_form, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_search_form, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show thumbnail
		 */
		public function archive_event_show_thumbnail() {
			$show_thumbnail = OVAEV_Settings::archive_event_show_thumbnail();
		?>
			<select name="ovaev_options[archive_event_show_thumbnail]">
				<option value="yes"<?php selected( $show_thumbnail, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_thumbnail, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show category
		 */
		public function archive_event_show_category() {
			$show_category = OVAEV_Settings::archive_event_show_category();
		?>
			<select name="ovaev_options[archive_event_show_category]">
				<option value="yes"<?php selected( $show_category, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_category, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show title
		 */
		public function archive_event_show_title() {
			$show_title = OVAEV_Settings::archive_event_show_title();
		?>
			<select name="ovaev_options[archive_event_show_title]">
				<option value="yes"<?php selected( $show_title, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_title, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show simple date
		 */
		public function archive_event_show_simple_date() {
			$show_simple_date = OVAEV_Settings::archive_event_show_simple_date();
		?>
			<select name="ovaev_options[archive_event_show_simple_date]">
				<option value="yes"<?php selected( $show_simple_date, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_simple_date, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show full date
		 */
		public function archive_event_show_full_date() {
			$show_full_date = OVAEV_Settings::archive_event_show_full_date();
		?>
			<select name="ovaev_options[archive_event_show_full_date]">
				<option value="yes"<?php selected( $show_full_date, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_full_date, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show location
		 */
		public function archive_event_show_location() {
			$show_location = OVAEV_Settings::archive_event_show_location();
		?>
			<select name="ovaev_options[archive_event_show_location]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show more details
		 */
		public function archive_event_show_more_details() {
			$show_more_details = OVAEV_Settings::archive_event_show_more_details();
		?>
			<select name="ovaev_options[archive_event_show_more_details]">
				<option value="yes"<?php selected( $show_more_details, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_more_details, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Archive event show pagination
		 */
		public function archive_event_show_pagination() {
			$show_pagination = OVAEV_Settings::archive_event_show_pagination();
		?>
			<select name="ovaev_options[archive_event_show_pagination]">
				<option value="yes"<?php selected( $show_pagination, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_pagination, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show image
		 */
		public function single_event_show_image() {
			$show_image = OVAEV_Settings::single_event_show_image();
		?>
			<select name="ovaev_options[single_event_show_image]">
				<option value="yes"<?php selected( $show_image, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_image, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show date
		 */
		public function single_event_show_date() {
			$show_date = OVAEV_Settings::single_event_show_date();
		?>
			<select name="ovaev_options[single_event_show_date]">
				<option value="yes"<?php selected( $show_date, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_date, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show time
		 */
		public function single_event_show_time() {
			$show_time = OVAEV_Settings::single_event_show_time();
		?>
			<select name="ovaev_options[single_event_show_time]">
				<option value="yes"<?php selected( $show_time, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_time, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show location
		 */
		public function single_event_show_location() {
			$show_location = OVAEV_Settings::single_event_show_location();
		?>
			<select name="ovaev_options[single_event_show_location]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show category
		 */
		public function single_event_show_category() {
			$show_location = OVAEV_Settings::single_event_show_category();
		?>
			<select name="ovaev_options[single_event_show_category]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show map
		 */
		public function single_event_show_map() {
			$show_location = OVAEV_Settings::single_event_show_map();
		?>
			<select name="ovaev_options[single_event_show_map]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show contact details
		 */
		public function single_event_show_contact_details() {
			$show_location = OVAEV_Settings::single_event_show_contact_details();
		?>
			<select name="ovaev_options[single_event_show_contact_details]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show organizer name
		 */
		public function single_event_show_organizer_name() {
			$show_location = OVAEV_Settings::single_event_show_organizer_name();
		?>
			<select name="ovaev_options[single_event_show_organizer_name]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show organizer email
		 */
		public function single_event_show_organizer_email() {
			$show_location = OVAEV_Settings::single_event_show_organizer_email();
		?>
			<select name="ovaev_options[single_event_show_organizer_email]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show organizer phone
		 */
		public function single_event_show_organizer_phone() {
			$show_location = OVAEV_Settings::single_event_show_organizer_phone();
		?>
			<select name="ovaev_options[single_event_show_organizer_phone]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show organizer website
		 */
		public function single_event_show_organizer_website() {
			$show_location = OVAEV_Settings::single_event_show_organizer_website();
		?>
			<select name="ovaev_options[single_event_show_organizer_website]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show gallery
		 */
		public function single_event_show_gallery() {
			$show_location = OVAEV_Settings::single_event_show_gallery();
		?>
			<select name="ovaev_options[single_event_show_gallery]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show tag
		 */
		public function single_event_show_tag() {
			$show_location = OVAEV_Settings::single_event_show_tag();
		?>
			<select name="ovaev_options[single_event_show_tag]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show navigation
		 */
		public function single_event_show_navigation() {
			$show_location = OVAEV_Settings::single_event_show_navigation();
		?>
			<select name="ovaev_options[single_event_show_navigation]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show share social
		 */
		public function single_event_show_share_social() {
			$show_location = OVAEV_Settings::single_event_show_share_social();
		?>
			<select name="ovaev_options[single_event_show_share_social]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show related events
		 */
		public function single_event_show_related_events() {
			$show_location = OVAEV_Settings::single_event_show_related_events();
		?>
			<select name="ovaev_options[single_event_show_related_events]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show comment
		 */
		public function single_event_show_comment() {
			$show_location = OVAEV_Settings::single_event_show_comment();
		?>
			<select name="ovaev_options[single_event_show_comment]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}

		/**
		 * Single event show sidebar
		 */
		public function single_event_show_sidebar() {
			$show_location = OVAEV_Settings::single_event_show_sidebar();
		?>
			<select name="ovaev_options[single_event_show_sidebar]">
				<option value="yes"<?php selected( $show_location, 'yes' ); ?>>
					<?php esc_html_e( 'Yes', 'ovaev' ); ?>
				</option>
				<option value="no"<?php selected( $show_location, 'no' ); ?>>
					<?php esc_html_e( 'No', 'ovaev' ); ?>
				</option>
			</select>
			<?php
		}
	}

	new OVAEV_Admin_Settings();
}
