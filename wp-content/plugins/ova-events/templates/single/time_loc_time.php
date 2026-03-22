<?php if ( !defined( 'ABSPATH' ) ) exit(); 

$post_ID = get_the_ID();

$time = OVAEV_Settings::archive_event_format_time();

$ovaev_start_date 	= get_post_meta( $post_ID, 'ovaev_start_date_time', true );
$ovaev_end_date   	= get_post_meta( $post_ID, 'ovaev_end_date_time', true );

$ovaev_start_time 	= get_post_meta( $post_ID, 'ovaev_start_time', true );
$ovaev_end_time 	= get_post_meta( $post_ID, 'ovaev_end_time', true );

$time_start    = $ovaev_start_date != '' ? date_i18n($time, $ovaev_start_date) : '';
$time_end      = $ovaev_end_date != '' ? date_i18n($time, $ovaev_end_date) : '';

?>

<?php if( ! empty( $ovaev_start_time ) && ! empty( $ovaev_end_time ) ) { ?>
	<div class="wrap-time">
		<span class="text second_font">
			<?php echo esc_html__('Time', 'ovaev') ?>
		</span>
		<?php if ( $ovaev_start_time && $ovaev_end_time ): ?>
			<div class="time">
				<?php if ( $time_start ): ?>
					<span class="second_font general-content"><?php echo esc_html($time_start); ?> - </span>
				<?php endif; ?>
				<?php if ( $time_end ): ?>
					<span class="second_font general-content"><?php echo esc_html($time_end); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<span class="icon-ovaev">
			<i class="lnr lnr-clock"></i>
		</span>
	</div>
<?php } ?>

