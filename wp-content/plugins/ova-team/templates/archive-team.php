<?php defined( 'ABSPATH' ) || exit();

// Columns
$columns = get_theme_mod( 'ova_team_layout', 'four_column' );

get_header(); ?>

<div class="container">
	<div class="row">
		<div class="archive_team <?php echo esc_attr( $columns ); ?>">
			<div class="content">
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
					$team_ID 	= get_the_id();
					$avatar 	= get_post_meta( $team_ID, 'ova_team_met_avatar', true );
					$job 		= get_post_meta( $team_ID, 'ova_team_met_job', true );
					$email 		= get_post_meta( $team_ID, 'ova_team_met_email', true );
					$phone 		= get_post_meta( $team_ID, 'ova_team_met_phone', true );
					$socials 	= get_post_meta( $team_ID, 'ova_team_met_group_icon', true );
				?>
					<div class="items elementor-items">
						<div class="content_info">
							<?php if ( get_theme_mod( 'archive_team_show_avata', '1' ) && $avatar ): ?>
								<div class="ova-media">
									<?php if ( get_theme_mod( 'archive_team_show_linkof_avata', '1' ) ): ?>
										<a href="<?php echo esc_url( get_the_permalink() ); ?>">
											<img src="<?php echo esc_url( $avatar ); ?>" class="img-responsive" alt="<?php echo get_the_title(); ?>">
										</a>
									<?php else: ?>
										<img src="<?php echo esc_url( $avatar ); ?>" class="img-responsive" alt="<?php echo get_the_title(); ?>">
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<div class="ova-info-content">
								<?php if ( get_theme_mod( 'archive_team_show_socials', '1' ) && !empty( $socials ) && is_array( $socials ) ): ?>
									<div class="ova-social">
										<ul>
											<?php foreach ( $socials as $social ):
												$icon_class 	= isset( $social['ova_team_met_class_icon_social'] ) ? $social['ova_team_met_class_icon_social'] : '';
												$link_social 	= isset( $social['ova_team_met_link_social'] ) ? $social['ova_team_met_link_social'] : '';
											?>
												<li>
													<a href="<?php echo esc_url( $link_social ); ?>" title="<?php echo esc_url( $link_social ); ?>">
														<i class="<?php echo esc_attr( $icon_class ); ?>"></i>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_team_show_name', '1' ) && get_the_title() ): ?>
									<?php if ( get_theme_mod( 'archive_team_show_linkof_name', '1' ) ): ?>
										<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="name second_font" >
											<?php echo esc_html( get_the_title() ); ?>
										</a>
									<?php else: ?>
										<div class="name second_font">
											<?php echo esc_html( get_the_title() ); ?>
										</div>
									<?php endif;
								endif; ?>
								<?php if ( get_theme_mod( 'archive_team_show_job', '1' ) && $job ): ?>
									<p class="job">
										<?php echo esc_html( $job ); ?>
									</p>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_team_show_email', '1' ) && $email ): ?>
									<div class="ova-email">
										<i class="fa fa-envelope-o"></i>
										<a href="mailto:<?php echo esc_attr( $email ); ?>" >
											<?php echo esc_html( $email ); ?>
										</a>
									</div>
								<?php endif; ?>
								<?php if ( get_theme_mod( 'archive_team_show_phone', '1' ) && $phone ): ?>
									<div class="ova-phone">
										<i class="fa fa-phone"></i>
										<a href="tel:<?php echo esc_attr( $phone ); ?>">
											<?php echo esc_html( $phone ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php endwhile; endif; wp_reset_postdata(); ?>
			</div>
			<?php if ( get_theme_mod( 'archive_team_show_pagination', '1' ) ) {
				egovt_pagination_theme();
			} ?>
		</div>
	</div>
</div>
<?php get_footer();