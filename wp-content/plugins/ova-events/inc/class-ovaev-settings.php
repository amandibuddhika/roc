<?php defined( 'ABSPATH' ) || exit;

class OVAEV_Settings {
	/**
	 * Event options
	 */
	public static $ops = [];

	public function __construct() {
		self::$ops = get_option( 'ovaev_options' );
	}

	public static function single_event_bg() {
		return isset( self::$ops['single_event_bg'] ) ? self::$ops['single_event_bg'] : '';
	}

	public static function single_event_header() {
		return isset( self::$ops['single_event_header'] ) ? self::$ops['single_event_header'] : 'default';
	}

	public static function single_event_footer() {
		return isset( self::$ops['single_event_footer'] ) ? self::$ops['single_event_footer'] : 'default';
	}

	public static function google_key_map() {
		return isset( self::$ops['google_key_map'] ) ? self::$ops['google_key_map'] : '';
	}

	public static function event_map_zoom() {
		return isset( self::$ops['event_map_zoom'] ) ? self::$ops['event_map_zoom'] : '';
	}

	public static function ovaev_show_past() {
		return isset( self::$ops['ovaev_show_past'] ) ? self::$ops['ovaev_show_past'] : 'yes';
	}

	public static function archive_event_orderby() {
		return isset( self::$ops['archive_event_orderby'] ) ? self::$ops['archive_event_orderby'] : 'title';
	}

	public static function archive_event_order() {
		return isset( self::$ops['archive_event_order'] ) ? self::$ops['archive_event_order'] : 'ASC';
	}

	public static function archive_event_type() {
		return isset( self::$ops['archive_event_type'] ) ? self::$ops['archive_event_type'] : 'type1';
	}

	public static function archive_event_bg() {
		return isset( self::$ops['archive_event_bg'] ) ? self::$ops['archive_event_bg'] : '';
	}

	public static function archive_event_header() {
		return isset( self::$ops['archive_event_header'] ) ? self::$ops['archive_event_header'] : 'default';
	}

	public static function archive_event_footer() {
		return isset( self::$ops['archive_event_footer'] ) ? self::$ops['archive_event_footer'] : 'default';
	}

	public static function archive_event_format_date() {
		return isset( self::$ops['archive_event_format_date'] ) ? self::$ops['archive_event_format_date'] : 'd-m-Y';
	}

	public static function archive_format_date_lang() {
		return isset( self::$ops['archive_format_date_lang'] ) ? self::$ops['archive_format_date_lang'] : 'en';
	}

	public static function archive_event_format_time() {
		return isset( self::$ops['archive_event_format_time'] ) ? self::$ops['archive_event_format_time'] : 'H:i';
	}

	public static function archive_event_show_search_form() {
		return isset( self::$ops['archive_event_show_search_form'] ) ? self::$ops['archive_event_show_search_form'] : 'yes';
	}

	public static function archive_event_show_thumbnail() {
		return isset( self::$ops['archive_event_show_thumbnail'] ) ? self::$ops['archive_event_show_thumbnail'] : 'yes';
	}

	public static function archive_event_show_category() {
		return isset( self::$ops['archive_event_show_category'] ) ? self::$ops['archive_event_show_category'] : 'yes';
	}

	public static function archive_event_show_title() {
		return isset( self::$ops['archive_event_show_title'] ) ? self::$ops['archive_event_show_title'] : 'yes';
	}

	public static function archive_event_show_simple_date() {
		return isset( self::$ops['archive_event_show_simple_date'] ) ? self::$ops['archive_event_show_simple_date'] : 'yes';
	}

	public static function archive_event_show_full_date() {
		return isset( self::$ops['archive_event_show_full_date'] ) ? self::$ops['archive_event_show_full_date'] : 'yes';
	}

	public static function archive_event_show_location() {
		return isset( self::$ops['archive_event_show_location'] ) ? self::$ops['archive_event_show_location'] : 'yes';
	}

	public static function archive_event_show_more_details() {
		return isset( self::$ops['archive_event_show_more_details'] ) ? self::$ops['archive_event_show_more_details'] : 'yes';
	}

	public static function archive_event_show_pagination() {
		return isset( self::$ops['archive_event_show_pagination'] ) ? self::$ops['archive_event_show_pagination'] : 'yes';
	}

	public static function single_event_show_image() {
		return isset( self::$ops['single_event_show_image'] ) ? self::$ops['single_event_show_image'] : 'yes';
	}

	public static function single_event_show_date() {
		return isset( self::$ops['single_event_show_date'] ) ? self::$ops['single_event_show_date'] : 'yes';
	}

	public static function single_event_show_time() {
		return isset( self::$ops['single_event_show_time'] ) ? self::$ops['single_event_show_time'] : 'yes';
	}

	public static function single_event_show_location() {
		return isset( self::$ops['single_event_show_location'] ) ? self::$ops['single_event_show_location'] : 'yes';
	}

	public static function single_event_show_category() {
		return isset( self::$ops['single_event_show_category'] ) ? self::$ops['single_event_show_category'] : 'yes';
	}

	public static function single_event_show_map() {
		return isset( self::$ops['single_event_show_map'] ) ? self::$ops['single_event_show_map'] : 'yes';
	}

	public static function single_event_show_contact_details() {
		return isset( self::$ops['single_event_show_contact_details'] ) ? self::$ops['single_event_show_contact_details'] : 'yes';
	}

	public static function single_event_show_organizer_name() {
		return isset( self::$ops['single_event_show_organizer_name'] ) ? self::$ops['single_event_show_organizer_name'] : 'yes';
	}

	public static function single_event_show_organizer_email() {
		return isset( self::$ops['single_event_show_organizer_email'] ) ? self::$ops['single_event_show_organizer_email'] : 'yes';
	}

	public static function single_event_show_organizer_phone() {
		return isset( self::$ops['single_event_show_organizer_phone'] ) ? self::$ops['single_event_show_organizer_phone'] : 'yes';
	}

	public static function single_event_show_organizer_website() {
		return isset( self::$ops['single_event_show_organizer_website'] ) ? self::$ops['single_event_show_organizer_website'] : 'yes';
	}

	public static function single_event_show_gallery() {
		return isset( self::$ops['single_event_show_gallery'] ) ? self::$ops['single_event_show_gallery'] : 'yes';
	}

	public static function single_event_show_tag() {
		return isset( self::$ops['single_event_show_tag'] ) ? self::$ops['single_event_show_tag'] : 'yes';
	}

	public static function single_event_show_navigation() {
		return isset( self::$ops['single_event_show_navigation'] ) ? self::$ops['single_event_show_navigation'] : 'yes';
	}

	public static function single_event_show_share_social() {
		return isset( self::$ops['single_event_show_share_social'] ) ? self::$ops['single_event_show_share_social'] : 'yes';
	}

	public static function single_event_show_related_events() {
		return isset( self::$ops['single_event_show_related_events'] ) ? self::$ops['single_event_show_related_events'] : 'yes';
	}

	public static function single_event_show_comment() {
		return isset( self::$ops['single_event_show_comment'] ) ? self::$ops['single_event_show_comment'] : 'yes';
	}

	public static function single_event_show_sidebar() {
		return isset( self::$ops['single_event_show_sidebar'] ) ? self::$ops['single_event_show_sidebar'] : 'yes';
	}
}

new OVAEV_Settings();