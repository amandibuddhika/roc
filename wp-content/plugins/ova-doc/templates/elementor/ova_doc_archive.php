<?php defined( 'ABSPATH' ) || exit();

// Menu categories
$show_menu 			= isset( $args['show_menu'] ) ? $args['show_menu'] : '';
$category_title 	= isset( $args['title_categories'] ) ? $args['title_categories'] : '';
$all_document 		= isset( $args['title_all_document'] ) ? $args['title_all_document'] : '';

// Icon
$show_icon 		= isset( $args['show_icon'] ) ? $args['show_icon'] : '';
$show_title 	= isset( $args['show_title'] ) ? $args['show_title'] : '';
$linkof_title 	= isset( $args['linkof_title'] ) ? $args['linkof_title'] : '';
$show_date 		= isset( $args['show_date'] ) ? $args['show_date'] : '';
$show_category 	= isset( $args['show_category'] ) ? $args['show_category'] : '';
$view_button 	= isset( $args['show_view_button'] ) ? $args['show_view_button'] : '';

$args_document = array(
	'post_type' 		=> 'ova_doc',
	'post_status' 		=> 'publish',
	'posts_per_page' 	=> $args['posts_per_page'],
	'order' 			=> $args['order']
);

$arr_category = $args['category'];

$args_query = array(
   'taxonomy' 	=> 'cat_doc',
   'orderby' 	=> 'name',
   'order'   	=> 'ASC'
);

$categories = get_categories( $args_query );

if ( ! empty( $arr_category ) && ! in_array( '0' , $arr_category ) ) {
	$args_query = array(
   	'taxonomy' 	=> 'cat_doc',
   	'orderby' 	=> 'name',
   	'order' 		=> 'ASC',
   	'include' 	=> $arr_category,
	);

	$categories = get_categories( $args_query );

	$args_document['tax_query'] = array(
		array(
			'taxonomy' => 'cat_doc',
			'field'    => 'term_id',
			'terms'    => $arr_category,
		)
	);
}

if ( $args['orderby'] === 'sort_order' ) {
	$args_document['orderby'] 	 = 'meta_value_num';
	$args_document['meta_type'] = 'NUMERIC';
	$args_document['meta_key']  = 'ova_doc_met_order_doc';
		
} else { 
	$args_document['orderby'] = $args['orderby'];
}

$documents = new \WP_Query( $args_document );

?>

<div class="ova_doc_wrap archive-doc <?php echo esc_attr( $args['layout'] ); ?>">
	<?php if ( 'yes' == $show_menu ): ?>
		<div class="ova-doc-sidebar">
			<div class="ova_info">
				<div class="ova-list-cat">
					<?php if ( $category_title ): ?>
						<p class="title-list-cat second_font">
							<?php echo esc_html( $category_title ); ?>
						</p>
					<?php endif; ?>
					<ul>
						<?php if ( $all_document ): ?>
							<li class="active">
								<a href="<?php echo esc_url( get_post_type_archive_link( 'ova_doc' ) ); ?>">
									<?php echo esc_html( $all_document ); ?>
								</a>
							</li>
						<?php endif; ?>
						<?php if ( $categories ):
							foreach ( $categories as $category ):
						?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $category->term_id ) ); ?>">
									<?php echo esc_html( $category->cat_name ); ?>
								</a>
							</li>
						<?php endforeach;
						endif; ?>
					</ul>
				</div>
			</div>
		</div>
	<?php endif; ?>
	<div class="ova_doc_content">
		<div class="doc-list-item">
		<?php if ( $documents->have_posts() ) : while ( $documents->have_posts() ) : $documents->the_post(); 
			$id = get_the_id();
		?>
			<div class="items-doc">
				<div class="item">
					<div class="doc-icon-title">
						<?php if ( 'yes' == $show_icon ): ?>
							<div class="icon-doc">
								<i class="flaticon-files-1"></i>
							</div>
						<?php endif; ?>
						<div class="doc-title-item">
							<?php if ( 'yes' == $show_title ): ?>
								<h2 class="doc-title">
									<?php if ( 'yes' == $linkof_title ): ?>
										<a href="<?php echo get_the_permalink(); ?>">
											<?php echo get_the_title(); ?>
										</a>
									<?php else:
										echo get_the_title();
									endif; ?>
								</h2>
							<?php endif; ?>
							<div class="doc-meta">
								<?php if ( 'yes' == $show_date ): ?>
									<span class=" doc-meta-general">
										<?php the_time( get_option( 'date_format' ) ); ?>
									</span>
								<?php endif; ?>
								<?php if ( 'yes' == $show_category ): ?>
									<span class=" doc-categories">
										<?php get_category_doc_by_id_doc( get_the_id() ); ?>
								    </span>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<?php if ( 'yes' == $view_button ): ?>
						<div class="doc-readmore">
							<a class="second_font" href="<?php echo get_the_permalink(); ?>">
								<?php echo esc_html__( 'View Document', 'ova-doc' ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endwhile; endif; wp_reset_postdata(); ?>
		</div>
	</div>
</div>