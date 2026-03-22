<?php defined( 'ABSPATH' ) || exit();

$category 				= isset( $args['category'] ) ? $args['category'] : [];
$columns  				= isset( $args['number_column'] ) ? $args['number_column'] : 'three_column';
$show_thumbnail 		= isset( $args['show_thumbnail'] ) ? $args['show_thumbnail'] : '';
$show_linkof_thumbnail 	= isset( $args['show_linkof_thumbnail'] ) ? $args['show_linkof_thumbnail'] : '';
$show_icon 				= isset( $args['show_icon'] ) ? $args['show_icon'] : '';
$show_title 			= isset( $args['show_title'] ) ? $args['show_title'] : '';
$show_linkof_title 		= isset( $args['show_linkof_title'] ) ? $args['show_linkof_title'] : '';
$show_excerpt 			= isset( $args['show_excerpt'] ) ? $args['show_excerpt'] : '';
$show_readmore 			= isset( $args['show_readmore'] ) ? $args['show_readmore'] : '';

$args_new = array(
	'post_type' 		=> 'ova_dep',
	'post_status' 		=> 'publish',
	'posts_per_page' 	=> isset( $args['total_count'] ) ? $args['total_count'] : -1
);

// Category
if ( !empty( $category ) ) {
	if ( is_array( $category ) ) {
		if ( !in_array( 'all', $category ) ) {
			$args_new['tax_query'] = array(
	            array(
	                'taxonomy' => 'cat_dep',
	                'field'    => 'slug',
	                'terms'    => $category
	            )
	        );
		}
	} else {
		if ( 'all' != $category ) {
			$args_new['tax_query'] = array(
	            array(
	                'taxonomy' => 'cat_dep',
	                'field'    => 'slug',
	                'terms'    => $category,
	            )
	        );
		}
	}
}

// Order
$args_dep_order = [];

if ( $args['orderby_post'] === 'ova_dep_met_order_dep' ) {
	$args_dep_order = [
		'meta_key' 	=> $args['orderby_post'],
		'orderby' 	=> 'meta_value_num',
		'meta_type' => 'NUMERIC',
		'order'   	=> $args['order_post'],
	];
} else { 
	$args_dep_order = [
		'orderby' => $args['orderby_post'],
		'order'   => $args['order_post'],
	];
}
$args_dep 		= array_merge( $args_new, $args_dep_order );
$departments 	= new \WP_Query( $args_dep );

?>

<div class="ova_archive_dep archive_dep <?php echo esc_attr( $columns ); ?>">
	<div class="content">
		<?php if ( $departments->have_posts() ) : while ( $departments->have_posts() ) : $departments->the_post();
			// Department ID
			$dep_ID = get_the_id();

			// Class icon
			$icon = get_post_meta( $dep_ID, 'ova_dep_met_class_icon', true );

			// Title
			$title = get_the_title();

			// Excerpt
			$excerpt = get_the_excerpt();

			// Thumbnail
			$thumbnail = get_the_post_thumbnail( $dep_ID, 'large', ['class'=> 'img-responsive']);
		?>
			<div class="items elementor-items">
				<div class="wp-item">
					<?php if ( 'yes' == $show_thumbnail ): ?>
						<div class="ova-media">
							<?php if ( 'yes' == $show_linkof_thumbnail ): ?>
								<a href="<?php echo esc_url( get_the_permalink( $dep_ID ) ); ?>">
									<?php echo wp_kses_post( $thumbnail ); ?>
								</a>
							<?php else:
								echo wp_kses_post( $thumbnail );
							endif; ?>
						</div>
					<?php endif; ?>
					<div class="ova-content">
						<?php if ( 'yes' == $show_icon && $icon ): ?>
							<div class="icon">
								<span>
									<i class="<?php echo esc_attr( $icon ); ?>"></i>
								</span>
							</div>
						<?php endif; ?>
						<?php if ( 'yes' == $show_title && $title ): ?>
							<h2 class="title">
								<?php if ( 'yes' == $show_linkof_title ): ?>
									<a class="second_font" href="<?php echo esc_url( get_the_permalink( $dep_ID ) ); ?>">
										<?php echo esc_html( $title ); ?>
									</a>
								<?php else:
									echo esc_html( $title );
								endif; ?>
							</h2>
						<?php endif; ?>
						<?php if ( 'yes' == $show_excerpt && $excerpt ): ?>
							<div class="descption">
								<?php echo wp_kses_post( $excerpt ); ?>
							</div>
						<?php endif; ?>
						<?php if ( 'yes' == $show_readmore ): ?>
							<a class="second_font readmore" href="<?php echo esc_url( get_the_permalink( $dep_ID ) ); ?>" >
								<?php esc_html_e( 'Read More', 'ova-dep' ); ?>
								<i data-feather="arrow-right"></i>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endwhile; endif; wp_reset_postdata(); ?>
	</div>
</div>