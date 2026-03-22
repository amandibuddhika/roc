<?php defined( 'ABSPATH' ) || exit;

$category 		= isset( $args['category'] ) ? $args['category'] : [];
$columns  		= isset( $args['number_column'] ) ? $args['number_column'] : 'three_column';
$posts_per_page = isset( $args['total_count'] ) ? $args['total_count'] : -1;
$order_by 	    = isset( $args['orderby_post'] ) ? $args['orderby_post'] : 'date';
$order 	   	    = isset( $args['order'] ) ? $args['order'] : 'DESC';
$show_main_icon = isset( $args['show_main_icon'] ) ? $args['show_main_icon'] : '';
$show_gray_icon = isset( $args['show_gray_icon'] ) ? $args['show_gray_icon'] : '';
$show_title 	= isset( $args['show_title'] ) ? $args['show_title'] : '';
$linkof_title 	= isset( $args['linkof_title'] ) ? $args['linkof_title'] : '';
$show_excerpt 	= isset( $args['show_excerpt'] ) ? $args['show_excerpt'] : '';
$show_read_more = isset( $args['show_read_more'] ) ? $args['show_read_more'] : '';
$read_more_text = isset( $args['read_more_text'] ) ? $args['read_more_text'] : '';

$args_new = array(
	'post_type' 		=> 'ova_dep',
	'post_status' 		=> 'publish',
	'posts_per_page' 	=> $posts_per_page,
);

// Category
if ( !empty( $category ) ) {
	if ( is_array( $category ) ) {
		if ( !in_array( 'all', $category ) ) {
			$args_new['tax_query'] = array(
	            array(
	                'taxonomy' => 'cat_dep',
	                'field'    => 'slug',
	                'terms'    => $category,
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

if ( $order_by === 'ova_dep_met_order_dep' ) {
	$args_dep_order = [
		'meta_key'   => $order_by,
		'orderby'    => 'meta_value_num',
		'meta_type'  => 'NUMERIC',
		'order'   	 => $order,
	];
} else { 
	$args_dep_order = [
		'orderby'  => $order_by,
		'order'    => $order,
	];
}
$args_dep 		= array_merge( $args_new, $args_dep_order );
$departments  	= new \WP_Query( $args_dep );

?>

<div class="ova_list_dep <?php echo esc_attr( $columns ); ?>">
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
		?>
			<div class="items elementor-items">
				<?php if ( 'yes' == $show_main_icon && $icon ): ?>
					<div class="icon-dep">
						<span class="<?php echo esc_attr( $icon ); ?>"></span>
					</div>
				<?php endif; ?>
				<?php if ( 'yes' == $show_title && $title ): ?>
					<h3 class="title-dep">
						<?php if ( 'yes' == $linkof_title ): ?>
							<a href="<?php echo esc_url( get_the_permalink( $dep_ID ) ); ?>">
								<?php echo esc_html( $title ); ?>
							</a>
						<?php else:
							echo esc_html( $title );
						endif; ?>
					</h3>
				<?php endif; ?>
				<?php if ( 'yes' == $show_excerpt && 'yes' == $show_read_more ): ?>
					<div class="dep-content-sub">
						<?php if ( 'yes' == $show_excerpt && $excerpt ): ?>
							<p class="dep-excerpt">
								<?php echo wp_kses_post( $excerpt ); ?>
							</p>
						<?php endif; ?>
						<a href="<?php echo esc_url( get_the_permalink( $dep_ID ) ); ?>" class="second_font dep-readmore">
							<?php echo esc_html( $read_more_text ); ?>
							<i data-feather="arrow-right"></i>
						</a>
					</div>
				<?php endif; ?>
				<?php if ( 'yes' == $show_gray_icon && $icon ): ?>
					<div class="icon-dep-hide">
						<span class="<?php echo esc_attr( $icon ); ?>"></span>
					</div>
				<?php endif; ?>
			</div>
		<?php endwhile; endif; wp_reset_postdata(); ?>
	</div>
</div>