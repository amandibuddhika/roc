<?php if ( ! defined( 'ABSPATH' ) ) exit;

$text_read_more = $args['text_read_more'];
$show_read_more = $args['show_read_more'] != '' ? esc_html( $args['show_read_more'] ) : '';

$args_show = array(
	'show_date' 		=> isset( $args['show_date'] ) ? $args['show_date'] : '',
	'show_thumbnail' 	=> isset( $args['show_thumbnail'] ) ? $args['show_thumbnail'] : '',
	'show_category' 	=> isset( $args['show_category'] ) ? $args['show_category'] : '',
	'show_title' 		=> isset( $args['show_title'] ) ? $args['show_title'] : '',
	'show_full_date' 	=> isset( $args['show_time'] ) ? $args['show_time'] : '',
	'show_location' 	=> isset( $args['show_venue'] ) ? $args['show_venue'] : '',
	'show_more_details' => isset( $args['show_button'] ) ? $args['show_button'] : ''
);

$events = ovaev_get_events_elements( $args );

?>

<div class="ovaev-event-element version_2 ovaev-event-upcoming" >
	<div class="wp-content two_column">
		<?php
			if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
				ovaev_get_template( 'event-up-content.php', $args_show );
			endwhile; endif; wp_reset_postdata();
		?>
	</div>
    <div class="title-readmore">
		<?php if ( 'yes' == $show_read_more ): ?>
			<div class="btn_up">
				<a href="<?php echo get_post_type_archive_link( 'event' ); ?>" class="read-more second_font btn_up_comming" >
					<?php echo esc_html( $text_read_more ); ?>
				</a>
			</div>
		<?php endif; ?>
    </div>
</div>