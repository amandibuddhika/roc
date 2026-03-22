<?php defined( 'ABSPATH' ) || exit();

// Get columns
$columns = get_theme_mod( 'ova_sev_layout', 'three_column' );

get_header(); ?>
<div class="container">
	<div class="row">
		<div class="ova_sev_wrap archive_sev <?php echo esc_attr( $columns ); ?>">
			<div class="content">
				<div class="wp-content">
					<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
						// Service ID
						$sev_ID = get_the_id();

						// Class icon
						$icon = get_post_meta( $sev_ID, 'ova_sev_met_class_icon', true );

						// Class icon hover
						$icon_hover = get_post_meta( $sev_ID, 'ova_sev_met_class_icon_hover', true );

						// Title
						$title = get_the_title();

						// Excerpt
						$excerpt = get_the_excerpt();
					?>
						<div class="items elementor-items">
							<div class="wp-items">
								<?php if ( get_theme_mod( 'archive_sev_show_main_icon', '1' ) && $icon ): ?>
									<div class="icon">
										<span class="<?php echo esc_attr( $icon ); ?>"></span>
									</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_sev_show_title', '1' ) && $title ): ?>
									<h3 class="title">
										<?php if ( get_theme_mod( 'archive_sev_show_linkof_title', '1' ) ): ?>
											<a class="second_font" href="<?php echo esc_url( get_the_permalink() ); ?>">
												<?php echo esc_html( $title ); ?>
											</a>
										<?php else:
											echo esc_html( $title );
										endif; ?>
									</h3>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_sev_show_excerpt', '1' ) || get_theme_mod( 'archive_sev_show_read_more', '1' ) ): ?>
									<div class="content-sub">
										<?php if ( get_theme_mod( 'archive_sev_show_excerpt', '1' ) && $excerpt ): ?>
											<p class="excerpt">
												<?php echo wp_kses_post( $excerpt ); ?>
											</p>
										<?php endif; ?>
										<?php if ( get_theme_mod( 'archive_sev_show_read_more', '1' ) ): ?>
											<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="second_font readmore">
												<?php echo esc_html__( 'Read More', 'ova-sev' ); ?>
												<i data-feather="arrow-right"></i>
											</a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_sev_show_gray_icon', '1' ) && ! empty( $icon_hover ) ): ?>
									<div class="icon-hide">
										<span class="<?php echo esc_attr( $icon_hover ); ?>"></span>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endwhile; endif; wp_reset_postdata(); ?>
				</div>
			</div>
			<?php if ( get_theme_mod( 'archive_sev_show_pagination', '1' ) ) {
				egovt_pagination_theme();
			} ?>
		</div>
	</div>
</div>
<?php get_footer();