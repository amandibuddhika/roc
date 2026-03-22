<?php if ( ! defined( 'ABSPATH' ) ) exit;

$args_show = array(
	'show_date' 		=> isset( $args['show_date'] ) ? $args['show_date'] : '',
	'show_title' 		=> isset( $args['show_title'] ) ? $args['show_title'] : '',
	'show_full_date' 	=> isset( $args['show_time'] ) ? $args['show_time'] : '',
	'show_location' 	=> isset( $args['show_venue'] ) ? $args['show_venue'] : '',
	'show_more_details' => isset( $args['show_button'] ) ? $args['show_button'] : ''
);

$events = ovaev_get_events_elements( $args );

?>

<div class="ovaev-event-element version_2 ovaev-event-program" >
	<div class="wp-content three_column">
		<?php
			if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
				ovaev_get_template( 'event-pro-content.php', $args_show );
			endwhile; endif; wp_reset_postdata();
		?>
	</div>
</div>
