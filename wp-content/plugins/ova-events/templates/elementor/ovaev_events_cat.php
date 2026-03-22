<?php defined( 'ABSPATH' ) || exit;

$version 		= $args['version'];
$column 		= $args['column'];
$text_read_more = $args['text_read_more'];
$heading 		= $args['title'] != '' ? esc_html( $args['title'] ) : '';
$show_heading 	= $args['show_title'] != '' ? esc_html( $args['show_title'] ) : '';
$show_read_more = $args['show_read_more'] != '' ? esc_html( $args['show_read_more'] ) : '';

// Get events
$events = ovaev_get_events_elements( $args );

// Data event fields
$event_fields = [
	'show_date' 		=> isset( $args['show_date'] ) ? $args['show_date'] : '',
	'show_thumbnail' 	=> isset( $args['show_thumbnail'] ) ? $args['show_thumbnail'] : '',
	'show_category' 	=> isset( $args['show_category'] ) ? $args['show_category'] : '',
	'show_title' 		=> isset( $args['show_event_title'] ) ? $args['show_event_title'] : '',
	'show_full_date' 	=> isset( $args['show_full_date'] ) ? $args['show_full_date'] : '',
	'show_location' 	=> isset( $args['show_location'] ) ? $args['show_location'] : '',
	'show_more_details' => isset( $args['show_more_details'] ) ? $args['show_more_details'] : ''
];

?>

<div class="ovaev-event-element <?php echo esc_attr( $version ); ?>">
	<?php if ( 'yes' == $show_heading && 'version_1' == $version ): ?>
		<h2 class="title-event">
			<?php echo esc_html( $heading ); ?>
		</h2>
	<?php endif; ?>
	<?php if ( (  'yes' == $show_heading || 'yes' == $show_read_more ) && 'version_2' == $version ): ?>
		<div class="title-readmore">
			<?php if ( 'yes' == $show_heading ): ?>
				<h2 class="title-event">
					<?php echo esc_html( $heading ); ?>
				</h2>
			<?php endif; ?>
			<?php if ( 'yes' == $show_read_more ): ?>
				<a href="<?php echo get_post_type_archive_link( 'event' ); ?>" class="read-more second_font">
					<?php echo esc_html( $text_read_more ); ?>
					<i data-feather="chevron-right"></i>
				</a>
			<?php endif; ?>
		</div>
	<?php endif;

	// Version
	if ( 'version_1' == $version ):
		if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
			echo ovaev_get_template( 'elementor/__content_list.php', $event_fields );
		endwhile; endif; wp_reset_postdata();
	elseif ( 'version_2' == $version ): ?>
		<div class="wp-content <?php echo esc_attr( $column ); ?>">
			<?php if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
				ovaev_get_template( 'elementor/__content_grid.php', $event_fields );
			endwhile; endif; wp_reset_postdata(); ?>
		</div>
	<?php elseif ( 'version_3' == $version ):
		if ( $events->have_posts() ) : while( $events->have_posts() ) : $events->the_post();
			ovaev_get_template( 'elementor/__content_list2.php', $event_fields );
		endwhile; endif; wp_reset_postdata();
	endif; ?>
</div>