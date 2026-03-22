<?php defined( 'ABSPATH' ) || exit();

global $post;

// Department ID
$dep_ID = get_the_ID();

// Files
$file 		= get_post_meta( $dep_ID, 'ova_dep_met_file_dep_sidebar', true );
$file_id 	= get_post_meta( $dep_ID, 'ova_dep_met_file_dep_sidebar_id', true );

// Image
$image 		= get_post_meta( $dep_ID, 'ova_dep_met_image', true );
$image_url 	= get_post_meta( $dep_ID, 'ova_dep_met_link_image', true );


// Order & Orderby
$orderby 	= get_theme_mod( 'ova_dep_orderby', 'sort_order' );
$order 		= get_theme_mod( 'ova_dep_order', 'ASC' );

// Query
$args_query = array(
	'post_type' 		=> 'ova_dep',
	'posts_per_page' 	=> -1,
	'order' 			=> $order,
);

if ( 'sort_order' === $orderby ) {
	$args_query['orderby'] 		= 'meta_value_num';
	$args_query['meta_type'] 	= 'NUMERIC';
	$args_query['meta_key'] 	= 'ova_dep_met_order_dep';
} else {
	$args_query['orderby'] = $orderby;
}

if ( apply_filters( 'ova_dep_ft_get_department_by_category', false ) ) {
	// Get categories
	$category_ids 	= array();
	$terms 			= get_the_terms( $dep_ID, 'cat_dep' );

	if (  $terms && is_array( $terms ) ) {
		foreach( $terms as $term ) {
			array_push( $category_ids, $term->term_id );
		}
	}
	
	// Query get department by category
	if ( $category_ids && is_array( $category_ids ) ) {
		$args_query['tax_query'] = array(
			array(
				'taxonomy' => 'cat_dep',
				'field'    => 'term_id',
				'terms'    => $category_ids,
			)
		);
	}
}

$departments = get_posts( $args_query );

get_header(); ?>
<div class="container">
	<div class="row">
		<div class="ova_dep_wrap ova_dep_single">
			<?php if ( get_theme_mod( 'single_dep_show_sidebar', '1' ) ): // Show sidebar ?>
				<div class="ova-dep-sidebar">
					<div class="ova_info">
						<?php if ( get_theme_mod( 'single_dep_show_menu_sidebar', '1' ) ): // Menu ?>
							<div class="ova-list-dep">
								<a class="title-list-dep second_font" href="<?php echo get_post_type_archive_link( 'ova_dep' ); ?>">
									<i data-feather="chevron-left"></i>
									<?php echo esc_html__( 'All Departments', 'ova-dep' ); ?>
								</a>
								<ul>
								<?php if ( ! empty( $departments ) && is_array( $departments ) ):
									foreach ( $departments as $department ):
										$class_active = ( $dep_ID == $department->ID ) ? 'active' : '';
								?>
									<li class="<?php echo esc_attr( $class_active ) ?>">
										<a class="second_font" href="<?php echo get_the_permalink( $department->ID ); ?>">
											<?php echo esc_html( $department->post_title ); ?>
										</a>
									</li>
								<?php endforeach;
								endif; ?>
								</ul>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_dep_show_file_sidebar', '1' ) && $file ): // File in Sidebar
							$name_file 	= basename( $file );
							$ext_file 	= pathinfo( $name_file, PATHINFO_EXTENSION );

							if ( $file_id ) {
								// Get post from $file_id
								$files = ova_dep_get_name_files( $file_id );

								if ( !empty( $files ) && is_array( $file ) ) {
									foreach ( $files as $file ) {
										$name_file = $file->post_title ? $file->post_title : $file->post_excerpt;
									}
								}
							}

							// Check empty $name_file
							if ( empty( $name_file ) ) {
								$name_file = basename( $file );
							}
						?>
							<div class="dep-file-sidebar">
								<span class="icon-attachment">
									<?php echo ova_dep_get_icon_attachment_file( $ext_file ); ?>
								</span>
								<span class="ova-file-name-size">
									<span class="ova-file-name">
										<a href="<?php echo esc_url( $file ); ?>" download>
											<?php echo esc_html( $name_file ); ?>
										</a>
									</span>
									<span class="ova-file-size">
										<span class="type">
											<?php echo esc_html( $ext_file ); ?>
										</span>
										<span class="file-size">
											(<?php echo ova_dep_get_file_size( $file ) . esc_html__( 'kb', 'ova-dep' ); ?>)
										</span>
									</span>
								</span>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_dep_show_image_sidebar', '1' ) && $image ): // Image in Sidebar ?>
							<div class="ova-media">
								<a href="<?php echo esc_url( $image_url ); ?>">
									<img src="<?php echo esc_url( $image ); ?>" class="img-responsive" alt="<?php echo esc_attr( get_the_title() ); ?>">
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
			<div class="ova_dep_content">
				<?php if ( have_posts() ) : while( have_posts() ) : the_post();
					the_content();
		 		endwhile; endif; wp_reset_postdata();

		 		// Share socials
		 		if ( get_theme_mod( 'single_dep_show_share_socials', '1' ) && has_filter( 'ova_share_social' ) ): ?>
			        <div class="share_social">
			        	<span class="ova_label second_font"><?php esc_html_e('Share Article ', 'ova-dep'); ?></span>
			        	<?php echo apply_filters('ova_share_social', get_the_permalink(), get_the_title() ); ?>
			        </div>
		        <?php endif;

		        // Comment
		        if ( get_theme_mod( 'single_dep_show_comment', '1' ) && comments_open( get_the_ID() ) ) {
		        	comments_template(); 
		        } ?>
			</div>
		</div>
	</div>
</div>
<?php get_footer();