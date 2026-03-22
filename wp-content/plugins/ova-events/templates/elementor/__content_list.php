<?php defined( 'ABSPATH' ) || exit;

// Get event ID
$event_id = get_the_ID();

// Start date strtotime
$start_date_stt = (int)get_post_meta( $event_id, 'ovaev_start_date_time', true );

// End date strtotime
$end_date_stt = (int)get_post_meta( $event_id, 'ovaev_end_date_time', true );

// Start time
$start_time = get_post_meta( $event_id, 'ovaev_start_time', true );

// End time
$end_time = get_post_meta( $event_id, 'ovaev_end_time', true );

// Start date
$start_date = '';
if ( $start_date_stt ) {
	$start_date = date_i18n( get_option( 'date_format' ), $start_date_stt );
}

// End date
$end_date = '';
if ( $end_date_stt ) {
	$end_date = date_i18n( get_option( 'date_format' ), $end_date_stt );
}

// Start time
if ( $start_time && $start_date_stt ) {
	$start_time = date_i18n( get_option( 'time_format' ), $start_date_stt );
}

// End time
if ( $end_time && $end_date_stt ) {
	$end_time = date_i18n( get_option( 'time_format' ), $end_date_stt );
}

// Show title
$show_title = isset( $args['show_title'] ) ? $args['show_title'] : '';

// Show date
$show_date = isset( $args['show_date'] ) ? $args['show_date'] : '';

if ( 'yes' == $show_title || 'yes' == $show_date ): ?>
	<div class="item">
		<?php if ( 'yes' == $show_title ): ?>
			<h3 class="title">
				<a class="second_font" href="<?php echo esc_url( get_the_permalink( $event_id ) ); ?>">
					<?php echo get_the_title( $event_id ); ?>
				</a>
			</h3>
		<?php endif; ?>
		<?php if ( 'yes' == $show_date ): ?>
			<div class="time-event">
				<?php if ( $start_date && $end_date ): ?>
					<div class="time">
						<?php if ( $start_date == $end_date ): ?>
							<?php if ( $start_time && $end_time ): ?>
								<span>
									<?php printf( esc_html__( '%s @ %s - %s', 'ovaev' ), $start_date, $start_time, $end_time ); ?>
								</span>
							<?php elseif ( $time_start ): ?>
								<span>
									<?php printf( esc_html__( '%s @ %s', 'ovaev' ), $start_date, $start_time ); ?>
								</span>
							<?php else: ?>
								<span><?php echo esc_html( $start_date ); ?></span>
							<?php endif; ?>
						<?php else: ?>
							<span>
								<?php printf( esc_html__( '%s - %s', 'ovaev' ), $start_date, $end_date ); ?>
							</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>