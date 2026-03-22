<?php defined( 'ABSPATH' ) || exit;

$heading 		= isset( $args['title'] ) ? $args['title'] : '';
$show_heading 	= isset( $args['show_title'] ) ? $args['show_title'] : '';
$events 		= ovaev_get_events_elements( $args );

// Show fields
$show_field = [
	'show_date' 	=> isset( $args['show_date'] ) ? $args['show_date'] : '',
	'show_title' 	=> isset( $args['show_event_title'] ) ? $args['show_event_title'] : '',
];

?>

<div class="ovaev-event-element version_1 ovaev_list" >
	<?php if ( 'yes' == $show_heading ): ?>
		<h2 class="title-event second_font">
			<?php echo esc_html( $heading ); ?>
		</h2>
	<?php endif;

	if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
		echo ovaev_get_template( 'event-list2-content.php', $show_field );
	endwhile; endif; wp_reset_postdata(); ?>
</div>