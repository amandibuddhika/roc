<?php defined( 'ABSPATH' ) || exit();

global $post;

$doc_ID 		= get_the_ID();
$list_document 	= get_post_meta( $doc_ID, 'ova_doc_met_list_document', true );
$img_url 		= get_theme_mod( 'doc_image_sidebar', '' );
$img_link 		= get_theme_mod( 'doc_link_image', '#' );

if ( apply_filters( 'ova_doc_sidebar_show_sub_category', 'yes' ) != 'yes' ) {
	$args['parent'] = 0;
}

$categories = get_categories([
	'taxonomy' => 'cat_doc',
	'orderby'  => 'name',
	'order'    => 'ASC',
]);

get_header(); ?>

<div class="container">
	<div class="row">
		<div class="ova_doc_wrap ova_doc_single">
			<?php if ( get_theme_mod( 'single_doc_show_sidebar', '1' ) ): ?>
				<div class="ova-doc-sidebar">
					<div class="ova_info">
						<?php if ( get_theme_mod( 'single_doc_show_menu_sidebar', '1' ) ): ?>
							<div class="ova-list-cat">
								<p class="title-list-cat second_font">
									<?php echo esc_html__( 'Document Filter', 'ova-doc' ); ?>
								</p>
								<ul>
									<li>
										<a href="<?php echo esc_url( get_post_type_archive_link( 'ova_doc' ) ); ?>">
											<?php echo esc_html__( 'All Document', 'ova-doc' ); ?>
										</a>
									</li>
									<?php if ( !empty( $categories ) && is_array( $categories ) ):
										foreach ( $categories as $cat ):
									?>
										<li>
											<a class="second_font" href="<?php echo esc_url( get_term_link( $cat->term_id ) ); ?>">
												<?php echo esc_html( $cat->cat_name ); ?>
											</a>
										</li>
									<?php endforeach;
									endif; ?>
								</ul>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_doc_show_image_sidebar', '1' ) && $img_url ): ?>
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
				<?php if ( get_theme_mod( 'single_doc_show_date', '1' ) || get_theme_mod( 'single_doc_show_category', '1' ) ): ?>
					<div class="doc-meta">
						<?php if ( get_theme_mod( 'single_doc_show_date', '1' ) ): ?>
							<span class=" doc-meta-general">
								<?php the_time( get_option( 'date_format' ) ); ?>
							</span>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_doc_show_category', '1' ) ): ?>
							<span class=" doc-categories">
								<?php get_category_doc_by_id_doc( $doc_ID ); ?>			       
						    </span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( have_posts() ) : while( have_posts() ) : the_post();
					the_content();
		 		endwhile; endif; wp_reset_postdata();

		 		// List document
		 		if ( ! empty( $list_document ) ): ?>
					<ul class="ova-list-attachment">
	 					<?php foreach ( $list_document as $file_id => $document ):
							$name_file 	= basename( $document );
							$ext_file 	= pathinfo( $name_file, PATHINFO_EXTENSION );

							// Get post from $file_id
							$files = ova_doc_get_name_files( $file_id );

							if ( !empty( $files ) ) {
								foreach ( $files as $file ) {
									$name_file = $file->post_title ? $file->post_title : $file->post_excerpt;
								}
							}

							// Check empty $name_file
							if ( empty( $name_file ) ) {
								$name_file = basename( $document );
							}
						?>
						<li>
							<span class="icon-attachment">
								<?php echo ova_doc_get_icon_attachment_file( $ext_file ); ?>
							</span>
							<span class="ova-file-name-size">
								<span class="ova-file-name">
									<?php echo esc_html( $name_file ); ?>
								</span>
								<span class="ova-file-size">
									<span class="type">
										<?php echo esc_html( $ext_file ); ?>
									</span>
									<span class="file-size">
										(<?php echo ova_doc_get_file_size( $document ) . esc_html__( 'kb', 'ova-doc' ); ?>)
									</span>
								</span>
							</span>
							<span class="ova-download">
								<a href="<?php echo esc_url( $document ); ?>">
									<?php echo esc_html__( '[ download ]', 'ova-doc' ); ?>
								</a>
							</span>
						</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( get_theme_mod( 'single_doc_show_share_socials', '1' ) && has_filter( 'ova_share_social' ) ): ?>
			        <div class="share_social">
			        	<span class="ova_label second_font">
			        		<?php esc_html_e( 'Share Article ', 'ova-doc' ); ?>
			        	</span>
			        	<?php echo apply_filters( 'ova_share_social', get_the_permalink(), get_the_title() ); ?>
			        </div>
		        <?php endif;
			        if ( get_theme_mod( 'single_doc_show_comment', '1' ) && comments_open( get_the_ID() ) ) {
			        	comments_template(); 
			        }
		        ?>
			</div>
		</div>
	</div>
</div>
<?php get_footer();