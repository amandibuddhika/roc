<?php defined( 'ABSPATH' ) || exit();

$dir_ID 		= get_the_ID();
$sidebar 		= get_theme_mod( 'ova_dir_single_sidebar', 'right_sidebar' );
$show_comments 	= get_theme_mod( 'ova_dir_comments', 'yes' );
$zoom 			= get_theme_mod( 'ova_dir_single_zoom', 14 );
$latitude 		= get_post_meta( $dir_ID, 'ova_dir_met_latitude', true );
$longitude 		= get_post_meta( $dir_ID, 'ova_dir_met_longitude', true );

if ( ! $latitude ) {
	$latitude = get_theme_mod( 'ova_dir_latitude', 39.177972 );
}
if ( ! $longitude ) {
	$longitude = get_theme_mod( 'ova_dir_longitude', -100.36375 );
}
$data_map = array(
	'latitude' 	=> $latitude,
	'longitude' => $longitude,
	'zoom'		=> $zoom
);

$contact 		= get_post_meta( $dir_ID, 'ova_dir_contact_group', true );
$opening_hours 	= get_post_meta( $dir_ID, 'ova_dir_opening_group', true );
$gallery 		= get_post_meta( $dir_ID, 'ova_met_dir_gallery_image', true );
$category 		= get_the_terms( $dir_ID, 'cat_dir' );  
$tag 	  		= get_the_terms( $dir_ID, 'tag_dir' );  

get_header(); ?>
<div class="ova-dir-single">
	<div class="container">
		<div class="row_site">
			<div class="container_site">
				<div class="ova-dir-wrapper <?php printf( '%1$s', $sidebar ); ?>">
					<?php if ( 'left_sidebar' == $sidebar && is_active_sidebar( 'ova-dir-sidebar' ) ) : ?>
						<div class="ova-dir-sidebar-wrapper">
							<div class="ova-dir-sidebar">
								<?php dynamic_sidebar( 'ova-dir-sidebar' ); ?>
							</div>
						</div>
					<?php endif; ?>
					<div class="ova_dir_content">
						<?php if( have_posts() ) : while( have_posts() ) : the_post(); ?>
							<?php if ( get_theme_mod( 'single_dir_show_image', '1' ) && has_post_thumbnail() ): ?>
								<div class="thumbnail">
									<?php the_post_thumbnail('large'); ?>
								</div>
							<?php endif; ?>
							<div class="content">
								<?php the_content(); ?>
							</div>
							<?php if ( get_theme_mod( 'single_dir_show_contact', '1' ) && $contact ): ?>
								<div class="contact-box">
									<h2 class="title">
										<?php esc_html_e( 'Contact', 'ova-dir' ); ?>
									</h2>
									<ul class="contact-list">
										<?php foreach ( $contact as $key => $item ): ?>
											<li class="item">
												<?php if ( isset( $item['ova_dir_met_contact_icon'] ) ): ?>
													<i class="<?php echo esc_attr( $item['ova_dir_met_contact_icon'] ); ?>" aria-hidden="true"></i>
												<?php endif; ?>
												<?php if ( isset( $item['ova_dir_met_contact_link'] ) ): ?>
													<a href="<?php echo esc_url( $item['ova_dir_met_contact_link'] ); ?>" title="<?php echo esc_attr( $item['ova_dir_met_contact_label'] ); ?>">
														<?php echo esc_html( $item['ova_dir_met_contact_label'] ); ?>
													</a>
												<?php else: ?>
													<span>
														<?php echo esc_html( $item['ova_dir_met_contact_label'] ); ?>
													</span>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
				 		<?php endwhile; endif; wp_reset_postdata(); ?>
				 		<?php if ( get_theme_mod( 'single_dir_show_socials', '1' ) && has_filter( 'ova_share_social' ) ) {
					        apply_filters( 'ova_share_social', get_the_permalink(), get_the_title() );
				        } ?>
				        <?php if ( get_theme_mod( 'single_dir_show_map', '1' ) ): ?>
				        	<div id="ova_dir_single_google_map" data-map="<?php echo esc_attr( json_encode( $data_map ) ); ?>"></div>
				        <?php endif; ?>
				        <?php if ( get_theme_mod( 'single_dir_show_opening_hours', '1' ) && $opening_hours ): ?>
					        <div class="opening_hours">
					        	<h2 class="title">
					        		<?php esc_html_e( 'Opening hours', 'ova-dir' ); ?>
					        	</h2>
					        	<table class="table">
					        		<?php foreach ( $opening_hours as $key => $item ): ?>
						        		<tr>
						        			<?php if ( isset( $item['ova_dir_met_opening_day'] ) ): ?>
							        			<td class="day">
							        				<?php echo esc_html( $item['ova_dir_met_opening_day'] ); ?>	
							        			</td>
							        		<?php endif; ?>
							        		<?php if ( isset($item['ova_dir_met_opening_hours'] ) && isset( $item['ova_dir_met_closing_hours'] ) ): ?>
							        			<td class="time">
							        				<?php echo esc_html( $item['ova_dir_met_opening_hours'] .' - '. $item['ova_dir_met_closing_hours'] ); ?>
							        			</td>
						        			<?php endif; ?>
						        		</tr>
					        		<?php endforeach; ?>
					        	</table>
					        </div>
				        <?php endif; ?>
				        <?php if ( get_theme_mod( 'single_dir_show_gallery', '1' ) && $gallery ): ?>
					        <div class="gallery">
					        	<h2 class="title"><?php esc_html_e( 'Gallery', 'ova-dir' ) ?></h2>
					        	<div class="gallery-inner">
					        		<?php foreach ( $gallery as $image_id => $image_url ):
					        			$image_size_url = wp_get_attachment_image_url( $image_id, 'thumbnail' );
					        			$image_alt 		= get_post_meta($image_id, '_wp_attachment_image_alt', true);
										$image_title 	= get_the_title($image_id);
										if ( ! $image_alt ) {
											$image_alt = $image_title;
										}
					        		?>
					        			<a href="#" class="gallery-item" data-src="<?php echo esc_url( $image_url ); ?>" data-fancybox="gallery" data-thumb="<?php echo esc_url( $image_size_url ); ?>" data-caption="<?php echo esc_attr( $image_alt ); ?>">
											<img src="<?php echo esc_url( $image_size_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
										</a>
					        		<?php endforeach; ?>
					        	</div>
					        </div>
				        <?php endif; ?>
				        <?php if ( ( get_theme_mod( 'single_dir_show_category', '1' ) || get_theme_mod( 'single_dir_show_tag', '1' ) ) && ( !empty( $category[0]->name ) || !empty( $tag[0]->name ) ) ): ?>
					        <ul class="metabox">
					        	<?php if ( get_theme_mod( 'single_dir_show_category', '1' ) && $category[0]->name ): ?>
						        	<li class="item">
						        		<i class="far fa-folder"></i>
						        		<div class="text">
						        			<?php the_terms( $dir_ID, 'cat_dir' ); ?>
						        		</div>
						        	</li>
					        	<?php endif; ?>
					        	<?php if ( get_theme_mod( 'single_dir_show_tag', '1' ) && $tag[0]->name ): ?>
						        	<li class="item">
						        		<i class="fas fa-tags"></i></i>
						        		<div class="text">
						        			<?php the_terms( $dir_ID, 'tag_dir' ); ?>
						        		</div>
						        	</li>
						        <?php endif; ?>
					        </ul>
					    <?php endif;

					    // Comments
				        if ( get_theme_mod( 'single_dir_show_comments', '1' ) && comments_open( get_the_ID() ) ) {
				        	comments_template(); 
				        } ?>
					</div>
					<?php if ( 'right_sidebar' == $sidebar && is_active_sidebar( 'ova-dir-sidebar' ) ): ?>
					<div class="ova-dir-sidebar-wrapper">
						<div class="ova-dir-sidebar">
							<?php dynamic_sidebar( 'ova-dir-sidebar' ); ?>
						</div>
					</div>
				<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
<?php get_footer();