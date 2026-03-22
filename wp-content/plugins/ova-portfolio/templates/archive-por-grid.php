<?php defined( 'ABSPATH' ) || exit();

// Default term
$term_id = get_queried_object_id();

// Columns
$columns = get_theme_mod( 'ova_por_layout', 'three_column' );

// Posts per age
$post_per_page = get_theme_mod( 'ova_por_total_record', 9 ); ?>

<div class="wrap-portfolio">
	<div class="archive-por">
		<?php if ( 0 == $term_id && get_theme_mod( 'archive_por_show_filter', '1' ) ): ?>
			<ul class="list-cat-por">
				<li data-filter="*" class="active">
					<a class="second_font" href="<?php echo esc_url( get_post_type_archive_link( 'ova_por' ) ); ?>">
						<?php echo esc_html__( 'All', 'ova-por' ); ?>
					</a>
				</li>
			<?php
			// Get get_categories
			$categories = get_categories([
				'taxonomy' 	=> 'cat_por',
				'orderby' 	=> 'name',
				'order'   	=> 'ASC'
			]);

			if ( $categories ):
				foreach ( $categories as $term ): ?>
					<li data-filter=".<?php echo esc_attr( $term->term_id ) ?>" class="<?php echo $term_id == $term->term_id ? esc_attr( 'active' ) : ''; ?>">
						<a class="second_font" href="#">
							<?php echo esc_html( $term->cat_name ); ?>
						</a>
					</li>
			<?php endforeach;
			endif; ?>
			</ul>
		<?php endif; ?>
		<div class="content-por <?php echo esc_attr( $columns ); ?> grid-portfolio">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
				$id = get_the_id();

				// Thumbnail url
				$thumbnail_url = get_the_post_thumbnail_url( $id, 'post-thumbnail' );
				if ( !$thumbnail_url ) {
					$thumbnail_url = OVAPOR_PLUGIN_URI.'assets/img/placeholder.jpg';
				}

				// Thumbnail alt
				$thumbnail_alt = get_post_meta( get_post_thumbnail_id( $id ), '_wp_attachment_image_alt', true );
				if ( !$thumbnail_alt ) $thumbnail_alt = get_the_title( $id );

				// Get category id
				$category_id = get_cat_id_por_by_id_por( $id );

				// Get gallery images
				$gallery = get_post_meta( $id, 'ova_por_met_gallery', true );
			?>
				<div class="ovapor-item <?php echo esc_attr( $category_id ); ?>">
					<?php if ( get_theme_mod( 'archive_por_show_thumbnail', '1' ) ): ?>
						<?php if ( get_theme_mod( 'archive_por_show_linkof_image', '1' ) ): ?>
							<a href="<?php echo esc_url( get_the_permalink( $id ) ); ?>">
								<?php if ( !empty( $gallery ) && get_theme_mod( 'archive_por_show_countof_image', '1' ) ): ?>
									<span class="number-gallery">
										<?php if ( get_theme_mod( 'archive_por_show_image_icon', '1' ) ): ?>
											<i data-feather="image"></i>
										<?php endif; ?>
										<span>
											<?php echo esc_html( count( $gallery ) ); ?>
										</span>
									</span>
								<?php endif; ?>
								<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $thumbnail_alt ); ?>">
							</a>
						<?php else: ?>
							<?php if ( !empty( $gallery ) && get_theme_mod( 'archive_por_show_countof_image', '1' ) ): ?>
								<span class="number-gallery">
									<?php if ( get_theme_mod( 'archive_por_show_image_icon', '1' ) ): ?>
										<i data-feather="image"></i>
									<?php endif; ?>
									<span>
										<?php echo esc_html( count( $gallery ) ); ?>
									</span>
								</span>
							<?php endif; ?>
							<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( $thumbnail_alt ); ?>">
						<?php endif; ?>
						<?php if ( get_theme_mod( 'archive_por_show_category', '1' ) || get_theme_mod( 'archive_por_show_title', '1' ) ): ?>
							<div class="content-item">
								<?php if ( get_theme_mod( 'archive_por_show_category', '1' ) ): ?>
									<div class="category">
										<?php get_category_por_by_id_por( $id ); ?>
									</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_por_show_title', '1' ) ): ?>
									<h2 class="title">
										<?php if ( get_theme_mod( 'archive_por_show_linkof_title', '1' ) ): ?>
											<a class="second_font" href="<?php echo esc_url( get_the_permalink( $id ) ); ?>">
												<?php echo esc_html( get_the_title( $id ) ); ?>
											</a>
										<?php else: ?>
											<?php echo esc_html( get_the_title( $id ) ); ?>
										<?php endif; ?>
									</h2>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_por_show_arrow_icon', '1' ) ): ?>
									<div class="readmore">
										<a href="<?php echo esc_url( get_the_permalink( $id ) ); ?>">
											<i data-feather="arrow-right"></i>
										</a>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endwhile; endif; wp_reset_postdata(); ?>
		</div>
        <?php if ( get_theme_mod( 'archive_por_show_load_more', '1' ) ): ?>
			<div class="ova_more_por" data-paged="2" data-perpage="<?php echo esc_attr( $post_per_page ); ?>" data-cat="<?php echo esc_attr( $term_id ); ?>" data-type="grid_porfolio">
	            <span class="ova-load-more-por second_font">
	            	<?php esc_html_e( 'Load More','ova-por' ); ?>
	            </span>
	            <div class="ova-loader"></div> 
	        </div>
	        <div class="ova-nodata">
	        	<span><?php esc_html_e( 'No Data','ova-por' ); ?></span>
	        </div>
	    <?php endif; ?>
	</div>
</div>