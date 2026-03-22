<?php defined( 'ABSPATH' ) || exit();

// Get columns
$columns = get_theme_mod( 'ova_dep_layout', 'three_column' );

get_header(); ?>
<div class="container">
	<div class="row">
		<div class="ova_dep_wrap archive_dep <?php echo esc_attr( $columns ); ?>">
			<div class="content">
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
					// Department ID
					$dep_ID = get_the_id();

					// Class icon
					$icon = get_post_meta( $dep_ID, 'ova_dep_met_class_icon', true );

					// Title
					$title = get_the_title();

					// Excerpt
					$excerpt = get_the_excerpt();

					// Thumbnail
					$thumbnail = get_the_post_thumbnail( $dep_ID, 'large', [ 'class'=> 'img-responsive' ]);
				?>
					<div class="items elementor-items">
						<div class="wp-item">
							<?php if ( get_theme_mod( 'archive_dep_show_thumbnail', '1' ) ): ?>
								<div class="ova-media">
									<?php if ( get_theme_mod( 'archive_dep_show_linkof_thumbnail', '1' ) ): ?>
										<a href="<?php echo esc_url( get_the_permalink( $dep_ID ) ); ?>">
											<?php echo wp_kses_post( $thumbnail ); ?>
										</a>
									<?php else:
										echo wp_kses_post( $thumbnail );
									endif; ?>
								</div>
							<?php endif; ?>
							<div class="ova-content">
								<?php if ( get_theme_mod( 'archive_dep_show_icon', '1' ) && $icon ): ?>
								<div class="icon">
									<span>
										<i class="<?php echo esc_attr( $icon ); ?>"></i>
									</span>
								</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_dep_show_title', '1' ) && $title ): ?>
									<h2 class="title">
										<?php if ( get_theme_mod( 'archive_dep_show_linkof_title', '1' ) ): ?>
											<a href="<?php echo get_the_permalink( $dep_ID ); ?>" class="second_font">
												<?php echo esc_html( $title ); ?>
											</a>
										<?php else:
											echo esc_html( $title );
										endif; ?>
									</h2>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_dep_show_excerpt', '1' ) && $excerpt ): ?>
									<div class="descption">
										<?php echo wp_kses_post( $excerpt ); ?>
									</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_dep_show_read_more', '1' ) ): ?>
									<a class="second_font readmore" href="<?php echo get_the_permalink( $dep_ID ); ?>" >
										<?php echo esc_html__( 'Read More', 'ova-dep' ); ?>
										<i data-feather="arrow-right"></i>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endwhile; endif; wp_reset_postdata(); ?>
			</div>
			<?php if ( get_theme_mod( 'archive_dep_show_pagination', '1' ) ) {
				egovt_pagination_theme();
			} ?>
		</div>
	</div>
</div>
<?php get_footer();