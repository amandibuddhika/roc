<?php defined( 'ABSPATH' ) || exit();

$event_id 			= get_the_id();
$show_date 			= isset( $args['show_date'] ) ? $args['show_date'] : 'yes';
$show_thumbnail 	= isset( $args['show_thumbnail'] ) ? $args['show_thumbnail'] : 'yes';
$show_category 		= isset( $args['show_category'] ) ? $args['show_category'] : 'yes';
$show_title  		= isset( $args['show_title'] ) ? $args['show_title'] : 'yes';
$show_full_date 	= isset( $args['show_full_date'] ) ? $args['show_full_date'] : 'yes';
$show_location  	= isset( $args['show_location'] ) ? $args['show_location'] : 'yes';
$show_more_details 	= isset( $args['show_more_details'] ) ? $args['show_more_details'] : 'yes';

?>

<div class="ovaev-content content-grid content-up">
	<div class="item">
		<?php if ( 'yes' == $show_date ) { // Highlight Date
			do_action( 'ovaev_loop_highlight_date_2', $event_id );
		} ?>
		<div class="desc desc-up">
			<?php if ( 'yes' == $show_thumbnail ) { // Thumbnail
				do_action( 'ovaev_loop_thumbnail_grid2', $event_id );
			} ?>
			<div class="event_post event_post_up">
				<?php if ( 'yes' == $show_category ) { // Category
					do_action( 'ovaev_loop_type', $event_id );
				} ?>
				<?php if ( 'yes' == $show_title ) { // Title
					do_action( 'ovaev_loop_title', $event_id );
				} ?>
				<?php if ( 'yes' == $show_full_date || 'yes' == $show_location ): ?>
					<div class="time-event">
						<?php if ( 'yes' == $show_full_date ) { // Full date
							do_action( 'ovaev_loop_date', $event_id );
						} ?>
						<?php if ( 'yes' == $show_location ) { // Location
							do_action( 'ovaev_loop_venue', $event_id );
						} ?>
					</div>
				<?php endif; ?>
				<?php if ( 'yes' == $show_more_details ) { // More details button
					do_action( 'ovaev_loop_readmore_2', $event_id );
				} ?>
			</div>
		</div>
	</div>
</div>