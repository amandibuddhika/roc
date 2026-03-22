<?php defined( 'ABSPATH' ) || exit();

$event_id 		= get_the_id();
$show_date  	= isset( $args['show_date'] ) ? $args['show_date'] : 'yes';
$show_title 	= isset( $args['show_title'] ) ? $args['show_title'] : 'yes';
$show_time  	= isset( $args['show_time'] ) ? $args['show_time'] : 'yes';
$show_location 	= isset( $args['show_location'] ) ? $args['show_location'] : 'yes';

?>

<div class="ovaev-content content-grid event-grid3">
	<div class="item">
		<div class="desc">
			<?php if ( 'yes' == $show_date ) { // Highlight Date
				do_action( 'ovaev_loop_highlight_date_3', $event_id );
			} ?>
			<?php do_action( 'ovaev_loop_thumbnail_grid2', $event_id ); ?>
			<?php if ( 'yes' == $show_title || 'yes' == $show_time || 'yes' == $show_location ): ?>
				<div class="event_post post_grid">
					<?php if ( 'yes' == $show_title ) { // Title
						do_action( 'ovaev_loop_title', $event_id );
					} ?>
					<div class="time-event">
						<?php if ( 'yes' == $show_time ) { // Time
							do_action( 'ovaev_loop_hour', $event_id );
						} ?>
						<?php if ( 'yes' == $show_location ) { // Location
							do_action( 'ovaev_loop_venue', $event_id );
						} ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>