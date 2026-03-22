<?php defined( 'ABSPATH' ) || exit();

$sev_ID 	= get_the_ID();
$file_url 	= get_post_meta( $sev_ID, 'ova_sev_met_file_sev_sidebar', true );
$file_id 	= get_post_meta( $sev_ID, 'ova_sev_met_file_sev_sidebar_id', true );
$img_link 	= get_post_meta( $sev_ID, 'ova_sev_met_link_image', true );
$img_url 	= get_post_meta( $sev_ID, 'ova_sev_met_image', true );

// Archive link
$link_archive 	= get_post_type_archive_link( 'ova_sev' );
$link_all 		= get_theme_mod( 'ova_sev_link_all_service' ) ? get_theme_mod( 'ova_sev_link_all_service' ) : $link_archive;

// Orderby & Order
$orderby 	= get_theme_mod( 'ova_doc_orderby', 'sort_order' );
$order 		= get_theme_mod( 'ova_doc_order', 'ASC' );

// Query get services
$args_query = array(
	'post_type' 		=> 'ova_sev',
	'posts_per_page' 	=> -1,
	'order' 			=> $order,
	'suppress_filters' 	=> false
);

if ( 'sort_order' === $orderby ) {
	$args_query['orderby'] 		= 'meta_value_num';
	$args_query['meta_type'] 	= 'NUMERIC';
	$args_query['meta_key'] 	= 'ova_sev_met_order_sev';
} else {
	$args_query['orderby'] = $orderby;
}

if ( apply_filters( 'ova_dep_ft_get_service_by_category', false ) ) {
	// Get categories
	$category_ids = array();

	// Get cat_sev
	$terms = get_the_terms( $sev_ID, 'cat_sev' );

	if (  $terms && is_array( $terms ) ) {
		foreach ( $terms as $term ) {
			array_push( $category_ids, $term->term_id );
		}
	}
	
	// Query get department by category
	if ( $category_ids && is_array( $category_ids ) ) {
		$args_query['tax_query'] = array(
			array(
				'taxonomy' => 'cat_sev',
				'field'    => 'term_id',
				'terms'    => $category_ids,
			)
		);
	}
}

// Get services
$services = get_posts( $args_query );

get_header(); ?>
<div class="container">
	<div class="row">
		<div class="ova_sev_wrap ova_sev_single">
			<?php if ( get_theme_mod( 'single_sev_show_sidebar', '1' ) ): // Sidebar ?>
				<div class="ova-sev-show-sidebar"></div>
			<?php endif; ?>
			<div class="ova_sev_content">
				<?php if ( have_posts() ) : while( have_posts() ) : the_post();
					the_content();
				endwhile; endif; wp_reset_postdata(); ?>

				<?php if ( get_theme_mod( 'single_sev_show_share_socials', '1' ) && has_filter( 'ova_share_social' ) ): // Share socials ?>
			        <div class="share_social">
			        	<span class="ova_label second_font">
			        		<?php esc_html_e( 'Share Article ', 'ova-sev' ); ?>
			        	</span>
			        	<?php echo apply_filters( 'ova_share_social', get_the_permalink(), get_the_title() ); ?>
			        </div>
		        <?php endif; ?>
		        <?php if ( get_theme_mod( 'single_sev_show_comment', '1' ) && comments_open( get_the_ID() ) ) {
		        	comments_template();
		        } ?>
			</div>
			<?php if ( get_theme_mod( 'single_sev_show_sidebar', '1' ) ): // Sidebar ?>
				<div class="ova-sev-sidebar">
					<div class="ova_info">
						<?php if ( get_theme_mod( 'single_sev_show_menu_sidebar', '1' ) ): ?>
							<div class="ova-list-sev">
								<h3 class="title-list-sev second_font">
									<a href="<?php echo esc_attr( $link_all ); ?>">
										<i data-feather="chevron-left"></i>
										<?php echo esc_html__( 'All Services', 'ova-sev' ); ?>
									</a>
								</h3>
								<ul>
								<?php if ( !empty( $services ) && is_array( $services ) ):
									foreach ( $services as $service ):
										$class_active = ( $sev_ID == $service->ID ) ? 'active' : '';
								?>
									<li class="<?php echo esc_attr( $class_active ); ?>">
										<a class="second_font" href="<?php echo get_the_permalink( $service->ID ); ?>">
											<?php  echo esc_html( $service->post_title ) ;?>
										</a>
									</li>
								<?php endforeach;
								endif; ?>
								</ul>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_sev_show_file_sidebar', '1' ) && $file_url ): 
								$name_file 	= basename( $file_url );
								$ext_file 	= pathinfo( $name_file, PATHINFO_EXTENSION );

								if ( $file_id ) {
									// Get post from $file_id
									$files = ova_dep_get_name_files( $file_id );

									if ( !empty( $files ) ) {
										foreach ( $files as $file ) {
											$name_file = $file->post_title ? $file->post_title : $file->post_excerpt;
										}
									}
								}

								// Check empty $name_file
								if ( empty( $name_file ) ) {
									$name_file = basename( $file_url );
								}
							?>
								<div class="sev-file-sidebar">
									<span class="icon-attachment">
										<?php echo ova_doc_get_icon_attachment_file( $ext_file ); ?>
									</span>

									<span class="ova-file-name-size">
										<span class="ova-file-name">
											<a href="<?php echo esc_url( $file_url ); ?>" download>
												<?php echo esc_html( $name_file ); ?>
											</a>
										</span>
										<span class="ova-file-size">
											<span class="type">
												<?php echo esc_html( $ext_file ); ?>
											</span>
											<span class="file-size">
												(<?php echo ova_doc_get_file_size( $file_url ) . esc_html__( 'kb', 'ova-sev' ); ?>)
											</span>
										</span>
									</span>
								</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_sev_show_image_sidebar', '1' ) && $img_url ): ?>
							<div class="ova-media">
								<a href="<?php echo esc_url( $img_link ); ?>">
									<img src="<?php echo esc_url( $img_url ); ?>" class="img-responsive" alt="<?php echo get_the_title(); ?>">
								</a>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php get_footer();