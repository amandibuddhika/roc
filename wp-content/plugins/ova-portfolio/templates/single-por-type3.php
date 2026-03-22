<?php defined( 'ABSPATH' ) || exit;

global $post;

$id 		= get_the_ID();
$gallery 	= get_post_meta( $id, 'ova_por_met_gallery', true );
$date 		= get_post_meta( $id, 'ova_por_met_date', true );
$location 	= get_post_meta( $id, 'ova_por_met_location', true );
$department = get_post_meta( $id, 'ova_por_met_department', true );

?>
<div class="wrap-portfolio">
	<div class="single-por type3">
		<div class="wrap-content-por">
			<div class="por-gallery-share">
				<?php if ( !empty( $gallery ) && is_array( $gallery ) && get_theme_mod( 'single_por_show_gallery', '1' ) ):
					$i = 0;
					$data_gallery = [];
				?>
					<div class="por-gallery">
						<?php foreach ( $gallery as $img_id => $val ):
							$img_alt = "";

							if ( ! empty( $img_id ) ) {
								$img_alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true );

								if ( empty( $img_alt ) ) {
									$img_alt = get_the_title( $img_id );
								}
							}

							array_push( $data_gallery , array(
			                    'src'       => $val,
			                    'caption'   => $img_alt,
			                    'thumb'     => $val,
			                ));
						?>
							<div class="item-gallery">
								<a class="por-gallery-fancybox" href="javascript:void(0)" data-index="<?php echo esc_attr( $i ); ?>">
									<img src="<?php echo esc_url( $val ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>">
								</a>
							</div>
						<?php $i++; endforeach; ?>
						<input type="hidden" class="ova-data-gallery" data-gallery="<?php echo esc_attr( json_encode( $data_gallery ) ); ?>">
					</div>
				<?php endif; ?>
			</div>
			<div class="content-info">
				<div class="content">
					<?php if( have_posts() ) : while( have_posts() ) : the_post();
						the_content();
					endwhile; endif; wp_reset_postdata(); ?>
				</div>
				<?php if ( get_theme_mod( 'single_por_show_category', '1' ) || get_theme_mod( 'single_por_show_date', '1' ) || get_theme_mod( 'single_por_show_location', '1' ) || get_theme_mod( 'single_por_show_department', '1' ) || get_theme_mod( 'single_por_show_share_social', '1' ) ): ?>
					<div class="info-por">
						<?php if ( !empty( get_the_terms( $id, 'cat_por' ) ) && get_theme_mod( 'single_por_show_category', '1' ) ): ?>
							<div class="category">
								<label class="second_font">
									<?php esc_html_e( 'Category', 'ova-por' ); ?>
								</label>
								<?php get_category_por_by_id_por( $id ); ?>
							</div>
						<?php endif; ?>
						<?php if ( $date && get_theme_mod( 'single_por_show_date', '1' ) ): ?>
							<div class="date">
								<label class="second_font">
									<?php esc_html_e( 'Date', 'ova-por' ); ?>
								</label>
								<span><?php echo esc_html( $date ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $location && get_theme_mod( 'single_por_show_location', '1' ) ): ?>
							<div class="location">
								<label class="second_font">
									<?php esc_html_e( 'Location', 'ova-por' ); ?>
								</label>
								<span><?php echo esc_html( $location ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( $department && get_theme_mod( 'single_por_show_department', '1' ) ): ?>
							<div class="department">
								<label class="second_font"><?php esc_html_e( 'Department', 'ova-por' ); ?></label>
								<span><?php echo esc_html( $department ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( has_filter( 'ova_share_social' ) && get_theme_mod( 'single_por_show_share_social', '1' ) ): ?>
					        <div class="share_social">
					        	<span class="ova_label second_font">
					        		<?php esc_html_e( 'Share Article ', 'ova-por' ); ?>
					        	</span>
					        	<?php echo apply_filters( 'ova_share_social', get_the_permalink(), get_the_title() ); ?>
					        </div>
				        <?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( get_theme_mod( 'single_por_show_next_perv', '1' ) ):
			$prev_post = get_previous_post();
			$next_post = get_next_post();

			if ( $next_post || $prev_post ):
		?>
			<div class="single-foot-por">
				<div class="ova-next-pre-post">
					<?php if ( $prev_post ): ?>
						<a class="pre" href="<?php echo esc_attr( get_permalink( $prev_post->ID ) ); ?>" title="<?php esc_html_e( 'Previous', 'ova-por' ); ?>">
							<span class="num-1">
								<span class="icon"><i class="arrow_carrot-left"></i></span>
							</span>
							<span class="num-2">
								<span class="second_font text-label">
									<?php esc_html_e( 'Previous', 'ova-por' ); ?>
								</span>
								<span class="second_font title">
									<?php echo esc_html( get_the_title( $prev_post->ID ) ); ?>
								</span>
							</span>
						</a>
					<?php endif; ?>
					<a class="ova-slash" href="<?php echo get_post_type_archive_link( 'ova_por' ); ?>" title="<?php esc_html_e( 'Slash', 'ova-por' ); ?>">
						<?php if ( $prev_post && $next_post ): ?>
							<span></span>
							<span></span>
							<span></span>
						<?php endif; ?>
					</a>
					<?php if ( $next_post ): ?>
						<a class="next" href="<?php echo esc_attr( get_permalink( $next_post->ID ) ); ?> " title="<?php esc_html_e( 'Next', 'ova-por' ); ?>">
							<span class="num-1">
								<span class="icon"><i class="arrow_carrot-right"></i></span>
							</span>
							<span class="num-2">
								<span class="second_font text-label">
									<?php esc_html_e( 'Next', 'ova-por' ); ?>
								</span>
								<span class="second_font title">
									<?php echo esc_html( get_the_title( $next_post->ID ) ); ?>
								</span>
							</span>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endif;
		endif; ?>
	</div>
</div>
<?php
	if ( get_theme_mod( 'single_por_show_related_projects', '1' ) ) {
		get_portfolio_related_by_id( $id );
	}
?>