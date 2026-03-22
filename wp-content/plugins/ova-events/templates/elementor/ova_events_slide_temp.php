<?php if ( ! defined( 'ABSPATH' ) ) exit;

$data_options['items']              = $args['item_number'];
$data_options['slideBy']            = $args['slides_to_scroll'];
$data_options['margin']             = $args['margin_items'];
$data_options['autoplayHoverPause'] = $args['pause_on_hover'] === 'yes' ? true : false;
$data_options['loop']               = $args['infinite'] === 'yes' ? true : false;
$data_options['autoplay']           = $args['autoplay'] === 'yes' ? true : false;
$data_options['autoplayTimeout']    = $args['autoplay_speed'];
$data_options['smartSpeed']         = $args['smartspeed'];
$data_options['dots']               = $args['dot_control'] === 'yes' ? true : false;
$data_options['nav']                = $args['nav_control'] === 'yes' ? true : false;

$args_show = array(
	'show_date' 		=> isset( $args['show_date'] ) ? $args['show_date'] : '',
	'show_category' 	=> isset( $args['show_category'] ) ? $args['show_category'] : '',
	'show_thumbnail' 	=> isset( $args['show_thumbnail'] ) ? $args['show_thumbnail'] : '',
	'show_title' 		=> isset( $args['show_title'] ) ? $args['show_title'] : '',
	'show_full_date' 	=> isset( $args['show_time'] ) ? $args['show_time'] : '',
	'show_location' 	=> isset( $args['show_venue'] ) ? $args['show_venue'] : '',
	'show_more_details' => isset( $args['show_button'] ) ? $args['show_button'] : ''
);

$events = ovaev_get_events_elements( $args );

?>

<div class="ovaev-event-element ovaev-event-slide">
	<div class="wp-content ovaev-slide owl-carousel owl-theme" data-options="<?php echo esc_attr(json_encode($data_options)) ?>">
		<?php if( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
			ovaev_get_template( 'elementor/__content_grid.php', $args_show );
		endwhile; endif; wp_reset_postdata(); ?>
	</div>
</div>