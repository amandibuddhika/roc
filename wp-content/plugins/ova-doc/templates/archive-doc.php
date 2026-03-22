<?php defined( 'ABSPATH' ) || exit();

// Image URL
$img_url 	= get_theme_mod( 'doc_image_sidebar', '' );
$img_link 	= get_theme_mod( 'doc_link_image', '#' );

// Columns
$columns = get_theme_mod( 'ova_doc_layout', 'four_column' );

// Get categories
$categories = get_categories([
	'taxonomy' => 'cat_doc',
   	'orderby'  => 'name',
   	'order'    => 'ASC'
]);

// Current term ID
$term_id = get_queried_object_id();

get_header(); ?>
<div class="ova_doc_wrap archive-doc <?php echo esc_attr( $columns ); ?>">
	<?php if ( get_theme_mod( 'archive_doc_show_sidebar', '1' ) ): ?>
		<div class="ova-doc-sidebar">
			<div class="ova_info">
				<?php if ( get_theme_mod( 'archive_doc_show_menu_sidebar', '1' ) ): ?>
					<div class="ova-list-cat">
						<p class="title-list-cat second_font">
							<?php echo esc_html__( 'Document Filter', 'ova-doc' ); ?>
						</p>
						<ul>
							<li class="<?php echo ( $term_id == 0 ) ? esc_attr( 'active' ) : ''; ?>">
								<a href="<?php echo esc_url( get_post_type_archive_link( 'ova_doc' ) ); ?>">
									<?php echo esc_html__( 'All Document', 'ova-doc' ); ?>
								</a>
							</li>
							<?php if ( $categories ):
								foreach ( $categories as $cat ):
									$active = ( $term_id == $cat->term_id ) ? 'active' : '';
							?>
								<li class="<?php echo esc_attr( $active ); ?>">
									<a href="<?php echo esc_url( get_term_link( $cat->term_id ) ); ?>">
										<?php echo esc_html( $cat->cat_name ); ?>
									</a>
								</li>
							<?php endforeach;
							endif; ?>
						</ul>
					</div>
				<?php endif; ?>
				<?php if ( get_theme_mod( 'archive_doc_show_image_sidebar', '1' ) && $img_url ): ?>
					<div class="ova-media">
						<a href="<?php echo esc_url( $img_link ); ?>">
							<img src="<?php echo esc_url( $img_url ); ?>" class="img-responsive" alt="<?php echo get_the_title(); ?>">
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
	<div class="ova_doc_content">
		<div class="doc-list-item">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); 
			$doc_ID = get_the_id();
		?>
			<div class="items-doc">
				<div class="item">
					<div class="doc-icon-title">
						<?php if ( get_theme_mod( 'archive_doc_show_icon', '1' ) ): ?>
							<div class="icon-doc">
								<i class="flaticon-files-1"></i>
							</div>
						<?php endif; ?>
						<div class="doc-title-item">
							<?php if ( get_theme_mod( 'archive_doc_show_title', '1' ) ): ?>
								<h2 class="doc-title">
									<?php if ( get_theme_mod( 'archive_doc_show_linkof_title', '1' ) ): ?>
										<a href="<?php echo get_the_permalink(); ?>">
											<?php echo get_the_title(); ?>
										</a>
									<?php else:
										echo get_the_title();
									endif; ?>
								</h2>
							<?php endif; ?>
							<?php if ( get_theme_mod( 'archive_doc_show_date', '1' ) || get_theme_mod( 'archive_doc_show_category', '1' ) ): ?>
								<div class="doc-meta">
									<?php if ( get_theme_mod( 'archive_doc_show_date', '1' ) ): ?>
										<span class=" doc-meta-general">
											<?php the_time( get_option( 'date_format' ) ); ?>
										</span>
									<?php endif; ?>
									<?php if ( get_theme_mod( 'archive_doc_show_category', '1' ) ): ?>
										<span class=" doc-categories">
											<?php get_category_doc_by_id_doc( $doc_ID ); ?>
									    </span>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( get_theme_mod( 'archive_doc_show_view_button', '1' ) ): ?>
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
		<?php if ( get_theme_mod( 'archive_doc_show_pagination', '1' ) ) {
			egovt_pagination_theme();
		} ?>
	</div>
</div>
<?php get_footer();