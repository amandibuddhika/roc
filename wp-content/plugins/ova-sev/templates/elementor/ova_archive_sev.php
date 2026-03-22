<?php defined( 'ABSPATH' ) || exit();

$category 	   	= isset( $args['category'] ) ? $args['category'] : '';
$number_column 	= isset( $args['number_column'] ) ? $args['number_column'] : 'two_column';
$post_per_page 	= isset( $args['total_count'] ) ? $args['total_count'] : -1;
$show_icon 		= isset( $args['show_icon'] ) ? $args['show_icon'] : '';
$show_gray_icon = isset( $args['show_gray_icon'] ) ? $args['show_gray_icon'] : '';
$show_title 	= isset( $args['show_title'] ) ? $args['show_title'] : '';
$show_excerpt 	= isset( $args['show_excerpt'] ) ? $args['show_excerpt'] : '';
$show_readmore 	= isset( $args['show_readmore'] ) ? $args['show_readmore'] : '';

// Query
$args_new = array(
	'post_type' 		=> 'ova_sev',
	'post_status' 		=> 'publish',
	'posts_per_page' 	=> $post_per_page,
);

// Category
if ( is_array( $category ) ) {
	if ( !in_array( 'all', $category ) ) {
		$args_new['tax_query'] = array(
            array(
                'taxonomy' => 'cat_sev',
                'field'    => 'slug',
                'terms'    => $category,
            )
        );
	}
} else {
	if ( 'all' != $category ) {
		$args_new['tax_query'] = array(
            array(
                'taxonomy' => 'cat_sev',
                'field'    => 'slug',
                'terms'    => $category,
            )
        );
	}
}

// Orderby & Order
$args_sev_order = [];

if ( $args['orderby_post'] === 'ova_sev_met_order_sev' ) {
	$args_sev_order = [
		'meta_key'   => $args['orderby_post'],
		'orderby'    => 'meta_value_num',
		'meta_type'  => 'NUMERIC',
		'order'      => $args['order_post']
	];
} else { 
	$args_sev_order = [
		'orderby' => $args['orderby_post'],
		'order'   => $args['order_post']
	];
}

$args_sev = array_merge( $args_new, $args_sev_order );
$services = new \WP_Query( $args_sev );

?>

<div class="ova_archive_sev archive_sev <?php echo esc_attr( $number_column ); ?>">
	<div class="content">
		<div class="wp-content">
		<?php if ( $services->have_posts() ) : while ( $services->have_posts() ) : $services->the_post();
			$sev_ID 	= get_the_id();
			$icon 		= get_post_meta( $sev_ID, 'ova_sev_met_class_icon', true );
			$icon_hover = get_post_meta( $sev_ID, 'ova_sev_met_class_icon_hover', true );
			$title 		= get_the_title();
			$excerpt 	= get_the_excerpt();
			$link 		= get_the_permalink();
		?>
			<div class="items elementor-items">
				<div class="wp-items">
					<?php if ( 'yes' == $show_icon && $icon ): ?>
						<div class="icon">
							<span class="<?php echo esc_attr( $icon ); ?>"></span>
						</div>
					<?php endif; ?>
					<?php if ( 'yes' == $show_title && $title ): ?>
						<h3 class="title">
							<a class="second_font" href="<?php echo esc_url( $link ); ?>">
								<?php echo esc_html( $title ); ?>
							</a>
						</h3>
					<?php endif; ?>
					<?php if ( 'yes' == $show_excerpt || 'yes' == $show_readmore ): ?>
						<div class="content-sub">
							<?php if ( 'yes' == $show_excerpt && $excerpt ): ?>
								<p class="excerpt">
									<?php echo wp_kses_post( $excerpt ); ?>
								</p>
							<?php endif; ?>
							<?php if ( 'yes' == $show_readmore ): ?>
								<a href="<?php echo esc_url( $link ); ?>" class="second_font readmore">
									<?php echo esc_html__( 'Read More', 'ova-sev' ); ?>
									<i data-feather="arrow-right"></i>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( 'yes' == $show_gray_icon && $icon_hover ): ?>
						<div class="icon-hide">
							<span class="<?php echo esc_attr( $icon_hover ); ?>"></span>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endwhile; endif; wp_reset_postdata(); ?>
		</div>
	</div>
</div>