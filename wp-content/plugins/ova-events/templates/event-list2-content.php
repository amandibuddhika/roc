<?php defined( 'ABSPATH' ) || exit(); 
	$event_id = get_the_id();

	// Show date
	$show_date = isset( $args['show_date'] ) ? $args['show_date'] : '';

	// Show title
	$show_title = isset( $args['show_title'] ) ? $args['show_title'] : '';
?>

<div class="event-list">
	<?php if ( 'yes' == $show_date ) { // Highlight date
		do_action( 'ovaev_loop_highlight_date_4', $event_id );
	} ?>
	<?php if ( 'yes' == $show_title ) { // Title
		do_action( 'ovaev_loop_title', $event_id );
	} ?>		
</div>