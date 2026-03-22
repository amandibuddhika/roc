<?php defined( 'ABSPATH' ) || exit();

$get_search = isset( $_GET["search_event"] ) ? $_GET["search_event"] : '';

if ( $get_search == 'search-event' ) {
	$events = apply_filters( 'OVAEV_search_event', $_REQUEST );
} else {
	$events = apply_filters( 'OVAEV_event', 10 );
}

?>

<div class="container-event archive_event_type3">
	<div class="row">
		<div class="col-lg-8">
			<!-- Search form template -->
			<?php if ( 'yes' == OVAEV_Settings::archive_event_show_search_form() ) {
				do_action( 'ovaev_search_form' );
			} ?>
			<div class="archive_event two-columns">
				<div class="wp-archive-event">
				<?php if ( $events->have_posts() ) : while ( $events->have_posts() ) : $events->the_post();
					ovaev_get_template( 'event-grid-content.php' );
				endwhile; else: ?>
					<div class="search_not_found">
						<?php esc_html_e( 'Event not found', 'ovaev' ); ?>
					</div>
				<?php endif; wp_reset_postdata(); ?>
				</div>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="sidebar-event sidebar">
				<?php dynamic_sidebar('event-sidebar'); ?>
			</div>
		</div>
	</div>
	<?php if ( 'yes' == OVAEV_Settings::archive_event_show_pagination() ) {
		ovaev_pagination_plugin( $events );
	} ?>
</div>