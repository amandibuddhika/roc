<?php defined( 'ABSPATH' ) || exit;

$column 	= $args['column'];
$events 	= ovaev_get_events_elements( $args );
$args_show 	= array(
	'show_date' 	=> isset( $args['show_date'] ) ? $args['show_date'] : '',
	'show_title' 	=> isset( $args['show_title'] ) ? $args['show_title'] : '',
	'show_time' 	=> isset( $args['show_time'] ) ? $args['show_time'] : '',
	'show_location' => isset( $args['show_venue'] ) ? $args['show_venue'] : ''
);

?>

<div class="ovaev-event-element version_2">
	<div class="wp-content <?php echo esc_attr( $column ); ?>">
		<?php if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
			echo ovaev_get_template( 'event-grid3-content.php', $args_show );
		endwhile; endif; wp_reset_postdata(); ?>
	</div>
</div>