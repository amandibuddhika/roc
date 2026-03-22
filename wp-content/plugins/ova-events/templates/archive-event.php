<?php defined( 'ABSPATH' ) || exit();

get_header();

$template = isset( $_GET['event_type_temp'] ) ? $_GET['event_type_temp'] : OVAEV_Settings::archive_event_type();

if ( 'type2' == $template ) {
	ovaev_get_template( 'archive-event-grid.php' );
} elseif ( 'type3' == $template ) {
	ovaev_get_template( 'archive-event-grid-sidebar.php' );
} else {
	ovaev_get_template( 'archive-event-list.php' );
}

get_footer();