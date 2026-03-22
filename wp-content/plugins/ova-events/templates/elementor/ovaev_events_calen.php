<?php if ( ! defined( 'ABSPATH' ) ) exit();

if ( isset( $args['id'] ) && $args['id'] ) {
	$pid = $args['id'];
} else {
	$pid = get_the_id();
}

$category 	= $args['category'];
$events 	= OVAEV_get_data::get_order_rent_time( $category );
$title 		= $args['title'] != '' ? esc_html( $args['title'] ) : '';
$show_title = $args['show_title'] != '' ? esc_html( $args['show_title'] ) : '';
$days_of_the_week = $args['days_of_the_week'];

if ( $days_of_the_week ) {
	$days_of_the_week = explode( '|', $days_of_the_week );

	if ( ! empty( $days_of_the_week ) && is_array( $days_of_the_week ) ) {
		$days_of_the_week = json_encode( $days_of_the_week );
	}
}

?>

<?php if ( $show_title == 'yes' ) { ?>
	<h2 class="title_event_calen second_font">
		<?php echo $title ?>
	</h2>
<?php } ?>
<div id="<?php echo 'calendar'.$pid ?>" data-id="<?php echo 'calendar'.$pid; ?>" 
	data-first-day="<?php echo esc_attr( $args['week_start_on'] ); ?>" 
	data-days-of-the-week='<?php echo $days_of_the_week; ?>' 
	class="ovaev_events_calendar cal1" 
	events='<?php echo $events; ?>'>
</div>