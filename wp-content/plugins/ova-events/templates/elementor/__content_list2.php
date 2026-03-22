<?php defined( 'ABSPATH' ) || exit;

// Get event ID
$event_id = get_the_ID();

// Start date strtotime
$start_date_stt = (int)get_post_meta( $event_id, 'ovaev_start_date_time', true );

// End date strtotime
$end_date_stt = (int)get_post_meta( $event_id, 'ovaev_end_date_time', true );

// Start date
$start_date = '';
if ( $start_date_stt ) {
	$start_date = date_i18n( 'M d,Y', $start_date_stt );
}

// End date
$end_date = '';
if ( $end_date_stt ) {
	$end_date = date_i18n( 'M d,Y', $end_date_stt );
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
						<span class="icon-time">
							<i data-feather="clock"></i>
						</span>
						<?php if ( $start_date == $end_date ): ?>
							<span><?php echo esc_html( $start_date ); ?></span>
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