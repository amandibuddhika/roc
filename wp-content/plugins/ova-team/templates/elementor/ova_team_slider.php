<?php defined( 'ABSPATH' ) || exit;

$data_options['items']              = $args['item_number'];
$data_options['slideBy']            = $args['slides_to_scroll'];
$data_options['margin']             = $args['margin_items'];
$data_options['autoplayHoverPause'] = $args['pause_on_hover'] === 'yes' ? true : false;
$data_options['loop']               = $args['infinite'] === 'yes' ? true : false;
$data_options['autoplay']           = $args['autoplay'] === 'yes' ? true : false;
$data_options['autoplayTimeout']    = $args['autoplay_speed'];
$data_options['smartSpeed']         = $args['smartspeed'];
$data_options['dots']               = $args['dot_control'] === 'yes' ? true : false;
$data_options['rtl']                = is_rtl() ? true : false;

$category 		= isset( $args['category'] ) ? $args['category'] : '';
$show_avata 	= isset( $args['show_avata'] ) ? $args['show_avata'] : '';
$linkof_avata 	= isset( $args['linkof_avata'] ) ? $args['linkof_avata'] : '';
$show_name 		= isset( $args['show_name'] ) ? $args['show_name'] : '';
$linkof_name 	= isset( $args['linkof_name'] ) ? $args['linkof_name'] : '';
$show_job 		= isset( $args['show_job'] ) ? $args['show_job'] : '';

// Query
$args_new = array(
	'post_type' 		=> 'team',
	'post_status' 		=> 'publish',
	'posts_per_page' 	=> $args['total_count'],
);

// Category
if ( is_array( $category ) ) {
	if ( !in_array( 'all', $category ) ) {
		$args_new['tax_query'] = array(
            array(
                'taxonomy' => 'cat_team',
                'field'    => 'slug',
                'terms'    => $category
            )
        );
	}
} else {
	if ( 'all' != $category ) {
		$args_new['tax_query'] = array(
            array(
                'taxonomy' => 'cat_doc',
                'field'    => 'slug',
                'terms'    => $category
            )
        );
	}
}

// Order & Orderby
$args_team_order = [];

if ( $args['orderby_post'] == 'ova_team_met_order_team' ) {
	$args_team_order = [
		'meta_key' 	=> $args['orderby_post'],
		'orderby' 	=> 'meta_value_num',
		'meta_type' => 'NUMERIC',
		'order'   	=> $args['order_post'],
	];
} else { 
	$args_team_order = [
		'orderby' 	=> $args['orderby_post'],
		'order' 	=> $args['order_post'],
	];
}

$args_team 	= array_merge( $args_new, $args_team_order );
$teams  	= new \WP_Query($args_team);

?>

<div class="container">
	<div class="row">
		<div class="ova-team-slider">
			<div class="content slide-team owl-carousel owl-theme" data-options="<?php echo esc_attr(json_encode( $data_options ) ); ?>">
				<?php if ( $teams->have_posts() ) : while ( $teams->have_posts() ) : $teams->the_post();
					$team_ID 	= get_the_id();
					$avatar 	= get_post_meta( $team_ID, 'ova_team_met_avatar', true );
					$job 		= get_post_meta( $team_ID, 'ova_team_met_job', true );
				?>
					<div class="items elementor-items">
						<div class="content_info">
							<?php if ( 'yes' == $show_avata && $avatar ): ?>
								<div class="ova-media">
									<?php if ( 'yes' == $linkof_avata ): ?>
										<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="avata" style="background-image: url(<?php echo esc_url( $avatar ); ?>)" title="<?php esc_html_e( 'Media', 'ova-team' ); ?>">
										</a>
									<?php else: ?>
										<div href="<?php echo esc_url( get_the_permalink() ); ?>" class="avata" style="background-image: url(<?php echo esc_url( $avatar ); ?>)" title="<?php esc_html_e( 'Media', 'ova-team' ); ?>">
										</div>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<div class="ova-info">
								<?php if ( 'yes' == $show_name && get_the_title() ): ?>
									<?php if ( 'yes' == $linkof_name ): ?>
										<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="name second_font" >
											<?php echo esc_html( get_the_title() ); ?>
										</a>
									<?php else: ?>
										<div class="name second_font">
											<?php echo esc_html( get_the_title() ); ?>
										</div>
									<?php endif; ?>
								<?php endif; ?>
								<?php if ( 'yes' == $show_job && $job ): ?>
									<p class="job">
										<?php echo esc_html( $job ); ?>
									</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endwhile; endif; wp_reset_postdata(); ?>
			</div>
		</div>
	</div>
</div>