<?php defined( 'ABSPATH' ) || exit(); 
	$event_id = get_the_id();
?>

<div class="ovaev-content content-grid">
	<div class="item">
		<?php if ( 'yes' == OVAEV_Settings::archive_event_show_simple_date() ) {
			do_action( 'ovaev_loop_highlight_date_2', $event_id );
		} ?>
		<div class="desc">
			<?php if ( 'yes' == OVAEV_Settings::archive_event_show_thumbnail() ) {
				do_action( 'ovaev_loop_thumbnail_grid', $event_id );
			} ?>
			<div class="event_post">
				<?php if ( 'yes' == OVAEV_Settings::archive_event_show_category() ) {
					do_action( 'ovaev_loop_type', $event_id );
				} ?>
				<?php if ( 'yes' == OVAEV_Settings::archive_event_show_title() ) {
					do_action( 'ovaev_loop_title', $event_id );
				} ?>
				<div class="time-event">
					<?php if ( 'yes' == OVAEV_Settings::archive_event_show_full_date() ) {
						do_action( 'ovaev_loop_date', $event_id );
					} ?>
					<?php if ( 'yes' == OVAEV_Settings::archive_event_show_location() ) {
						do_action( 'ovaev_loop_venue', $event_id );
					} ?>
				</div>
				<!-- Read More Button -->
				<?php if ( 'yes' == OVAEV_Settings::archive_event_show_more_details() ) {
					do_action( 'ovaev_loop_readmore_2', $event_id );
				} ?>
			</div>
		</div>
	</div>
</div>