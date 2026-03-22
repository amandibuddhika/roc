<?php defined( 'ABSPATH' ) || exit(); 

$id = get_the_id();

?>

<div class="ovaev-content content-list">
	<!-- Display Highlight Date 1 -->
	<?php if ( 'yes' == OVAEV_Settings::archive_event_show_simple_date() ) {
		do_action( 'ovaev_loop_highlight_date_1', $id );
	} ?>
	<div class="extra-event">
		<div class="desc">
			<!-- Thumbnail -->
			<?php if ( 'yes' == OVAEV_Settings::archive_event_show_thumbnail() ) {
				do_action( 'ovaev_loop_thumbnail_list', $id );
			} ?>
			<div class="event_post">
				<!-- Taxonomy Type -->
				<?php if ( 'yes' == OVAEV_Settings::archive_event_show_category() ) {
					do_action( 'ovaev_loop_type', $id );
				} ?>
				<?php if ( 'yes' == OVAEV_Settings::archive_event_show_title() ) {
					do_action( 'ovaev_loop_title', $id );
				} ?>
				<div class="time-event">
					<?php if ( 'yes' == OVAEV_Settings::archive_event_show_full_date() ) {
						do_action( 'ovaev_loop_date', $id );
					} ?>
					<?php if ( 'yes' == OVAEV_Settings::archive_event_show_location() ) {
						do_action( 'ovaev_loop_venue', $id );
					} ?>							
				</div>
			</div>
		</div>
	</div>
	<!-- Read More Button -->
	<?php if ( 'yes' == OVAEV_Settings::archive_event_show_more_details() ) {
		do_action( 'ovaev_loop_readmore', $id );
	} ?>
</div>