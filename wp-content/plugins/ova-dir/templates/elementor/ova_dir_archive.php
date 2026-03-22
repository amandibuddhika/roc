<?php defined( 'ABSPATH' ) || exit();

$the_query 			= ova_dir_query( $args );
$column 			= $args['number_column'];
$term_id 			= $the_query->get_queried_object_id();
$class_active_all 	= $term_id == 0 ? 'active' : '';

$data_query 		= array(
	'order_by' 			=> $args['order_by'],
	'order' 			=> $args['order'],
	'posts_per_page' 	=> $args['posts_per_page'],
	'cate' 				=> $term_id,
);

// Get categories
$categories = get_categories([
	'taxonomy' 	=> 'cat_dir',
	'orderby' 	=> 'name',
	'order'   	=> 'ASC',
	'hide_empty' => false,
	'exclude'    => explode( '|', $args['category_not_in'] )
]);

// Show filter
$show_filter = isset( $args['show_filter'] ) ? $args['show_filter'] : '';

// Show pagination
$show_pagination = isset( $args['show_pagination'] ) ? $args['show_pagination'] : '';

// Show args
$show_args = [
	'show_filter' 		=> $show_filter,
	'show_pagination' 	=> $show_pagination,
	'show_map' 			=> isset( $args['show_map'] ) ? $args['show_map'] : '',
	'show_thumbnail' 	=> isset( $args['show_thumbnail'] ) ? $args['show_thumbnail'] : '',
	'linkof_thumbnail' 	=> isset( $args['linkof_thumbnail'] ) ? $args['linkof_thumbnail'] : '',
	'show_title' 		=> isset( $args['show_title'] ) ? $args['show_title'] : '',
	'linkof_title' 		=> isset( $args['linkof_title'] ) ? $args['linkof_title'] : '',
	'show_location' 	=> isset( $args['show_location'] ) ? $args['show_location'] : '',
	'show_category' 	=> isset( $args['show_category'] ) ? $args['show_category'] : ''
];

?>

<div class="ova-dir-archive <?php echo esc_attr( $column ); ?>" data-query="<?php echo esc_attr( json_encode( $data_query ) ); ?>" data-show="<?php echo esc_attr( json_encode( $show_args ) ); ?>">
	<?php if ( 'yes' == $show_filter ): ?>
		<ul class="list-cat-dir">
			<li class="item <?php echo esc_attr( $class_active_all ); ?>">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'ova_dir' ) ); ?>"
					data-id="0" class="cate_name">
					<?php esc_html_e( 'All', 'ova-dir' ); ?>
				</a>
			</li>
			<?php if ( $categories ): ?>
				<?php foreach ( $categories as $cate ): ?>
					<?php $class_active = $term_id == $cate->term_id ? 'active' : ''; ?>
					<li class="item <?php echo esc_attr( $class_active ); ?>">
						<a href="<?php echo esc_url( get_term_link( $cate ) ); ?>"
							data-id="<?php echo esc_attr( $cate->term_id ); ?>"
							class="cate_name" title="<?php echo esc_attr( $cate->name ); ?>">
							<?php echo esc_html( $cate->name ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			<?php endif; ?>
		</ul>
	<?php endif; ?>
	<div class="ova-dir-loader">
		<div class="loader"></div>
	</div>
	<div class="ova_dir_archive_content">
		<?php
			ova_dir_get_items( $the_query, $args );

			if ( 'yes' == $show_pagination ) {
				$total_pages 	= $the_query->max_num_pages;
				$curent_page 	= 1;
				$posts_per_page = $args['posts_per_page'];
				ova_dir_pagination_ajax( $total_pages, $curent_page, $posts_per_page, $data_query );
			}
		?>
	</div>
</div>