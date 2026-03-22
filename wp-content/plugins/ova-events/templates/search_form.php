<?php defined( 'ABSPATH' ) || exit();

$type 		= isset( $_GET["ovaev_type"] ) ? $_GET["ovaev_type"] : '';
$start_date = isset( $_GET["ovaev_start_date_search"] ) ? $_GET["ovaev_start_date_search"] : '';
$end_date 	= isset( $_GET["ovaev_end_date_search"] ) ? $_GET["ovaev_end_date_search"] : '';

if ( is_tax( 'event_type' ) || get_query_var( 'event_type' ) != '' ) {
	$type = get_query_var( 'event_type' );
}

$lang 			= OVAEV_Settings::archive_format_date_lang();
$date_format 	= OVAEV_Settings::archive_event_format_date();
$time_format 	= OVAEV_Settings::archive_event_format_time();
$start_of_week  = get_option( 'start_of_week', 0 );

?>

<div class="search_archive_event">
	<form action="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>" method="GET" name="search_event" autocomplete="off">
		<div class="start_date">
			<label class="second_font ova-label-search" for="ovaev_start_date_search">
				<?php esc_html_e( 'From', 'ovaev' ); ?>
			</label>
			<input
				type="text"
				name="ovaev_start_date_search"
				id="ovaev_start_date_search"
				class="ovaev_start_date_search"
				data-lang="<?php echo esc_attr( $lang ); ?>"
				data-date="<?php echo esc_attr( $date_format ); ?>"
				data-time="<?php echo esc_attr( $time_format ); ?>"
				data-start-of-week="<?php echo esc_attr( $start_of_week ); ?>"
				placeholder="<?php echo esc_attr__( 'Choose Date', 'ovaev' ); ?>"
				value="<?php echo esc_attr( $start_date ); ?>"
				required
			/>
			<i class="far fa-calendar-alt"></i>
		</div>
		<div class="end_date">
			<label class="second_font ova-label-search" for="ovaev_end_date_search">
				<?php esc_html_e( 'To', 'ovaev' ); ?>
			</label>
			<input
				type="text"
				name="ovaev_end_date_search"
				id="ovaev_end_date_search"
				class="ovaev_end_date_search"
				data-lang="<?php echo esc_attr( $lang ); ?>"
				data-date="<?php echo esc_attr( $date_format ); ?>"
				data-start-of-week="<?php echo esc_attr( $start_of_week ); ?>"
				placeholder="<?php echo esc_attr__( 'Choose Date', 'ovaev' ); ?>"
				value="<?php echo esc_attr( $end_date ); ?>"
			/>
			<i class="far fa-calendar-alt"></i>
		</div>
		<div class="ovaev_cat_search">
			<label class="second_font ova-label-search" for="ovaev_type">
				<?php esc_html_e( 'Event Type', 'ovaev' ); ?>
			</label>
			<?php $dropdown_args1 = apply_filters( 'OVAEV_event_type', $type ); ?>
			<i class="arrow_carrot-down "></i>
		</div>
		<div class="wrap-ovaev_submit">
			<input
				class="second_font ovaev_submit"
				type="submit"
				value="<?php esc_html_e( 'Find Event', 'ovaev' ); ?>"
			/>
		</div>
		<input type="hidden" name="post_type" value="event">
		<input type="hidden" name="search_event" value="search-event">
	</form>
</div>