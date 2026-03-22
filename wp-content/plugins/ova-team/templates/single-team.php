<?php defined( 'ABSPATH' ) || exit();

global $post;

$team_ID 		= get_the_ID();
$avatar 		= get_post_meta( $team_ID, 'ova_team_met_avatar', true );
$job 			= get_post_meta( $team_ID, 'ova_team_met_job', true );
$email 			= get_post_meta( $team_ID, 'ova_team_met_email', true );
$phone 			= get_post_meta( $team_ID, 'ova_team_met_phone', true );
$list_social 	= get_post_meta( $team_ID, 'ova_team_met_group_icon', true );
$signature 		= get_post_meta( $team_ID, 'ova_team_met_signature', true );
$expertise 		= get_post_meta( $team_ID, 'ova_team_met_expertise', true );
$experience 	= get_post_meta( $team_ID, 'ova_team_met_experience', true );
$signature 		= get_post_meta( $team_ID, 'ova_team_met_signature', true );
$excerpt_1 		= get_post_meta( $team_ID, 'ova_team_met_excerpt_1', true );
$excerpt_2 		= get_post_meta( $team_ID, 'ova_team_met_excerpt_2', true );
$class_icon_bg 	= get_post_meta( $team_ID, 'ova_team_met_class_icon_bg', true );

get_header(); ?>

<div class="container">
	<div class="row">
		<div class="ova_team_single">
			<div class="ova_info">
				<?php if ( get_theme_mod( 'single_team_show_avata', '1' ) ): ?>
					<div class="image-team">
						<?php if ( $avatar ): ?>
							<img src="<?php echo esc_url( $avatar ); ?>" class="img-responsive" alt="">
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="content_info">
					<div class="ova-info-content">
						<?php if ( get_theme_mod( 'single_team_show_name', '1' ) && get_the_title() ): ?>
							<p class="name second_font">
								<?php echo esc_html( get_the_title() ); ?>
							</p>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_team_show_job', '1' ) && $job ): ?>
							<p class="job">
								<?php echo esc_html( $job ); ?>
							</p>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_team_show_expertise', '1' ) && $expertise ): ?>
							<div class="ova-expertise">
								<label>
									<?php echo esc_html__( 'Expertise:', 'ova-team' ); ?>
								</label>
								<span><?php echo esc_html( $expertise ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( get_theme_mod( 'single_team_show_experience', '1' ) && $experience ): ?>
							<div class="ova-experience">
								<label>
									<?php echo esc_html__( 'Experience:', 'ova-team' ); ?>
								</label>
								<span><?php echo esc_html( $experience ); ?></span>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_team_show_email', '1' ) && $email ): ?>
							<div class="ova-email">
								<label>
									<?php echo esc_html__( 'Email:', 'ova-team' ); ?>
								</label>
								<a href="mailto:<?php echo esc_attr( $email ); ?>">
									<?php echo esc_html( $email ); ?>
								</a>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_team_show_phone', '1' ) && $phone ): ?>
							<div class="ova-phone">
								<label>
									<?php echo esc_html__( 'Phone:', 'ova-team' ); ?>
								</label>
								<a href="tel:<?php echo esc_attr( $phone ); ?>">
									<?php echo esc_html( $phone ); ?>
								</a>
							</div>
						<?php endif; ?>
						<?php if ( get_theme_mod( 'single_team_show_socials', '1' ) ): ?>
							<div class="ova-social">
								<ul>
									<?php if ( ! empty( $list_social ) ): 
										foreach ( $list_social as $social ):
											$icon_class 	= isset( $social['ova_team_met_class_icon_social'] ) ? $social['ova_team_met_class_icon_social'] : '';
											$link_social 	= isset( $social['ova_team_met_link_social'] ) ? $social['ova_team_met_link_social'] : '';
									?>
											<li>
												<a href="<?php echo esc_url( $link_social ); ?>" title="<?php echo esc_url( $link_social ); ?>">
													<i class="<?php echo esc_attr( $icon_class ); ?>"></i>
												</a>
											</li>
									<?php endforeach;
									endif; ?>
								</ul>
							</div>
						<?php endif; ?>
					</div>
					<?php if ( get_theme_mod( 'single_team_show_excerpt1', '1' ) || get_theme_mod( 'single_team_show_excerpt2', '1' ) || get_theme_mod( 'single_team_show_signature', '1' ) ): ?>
						<div class="ova-excerpt-team">
							<?php if ( get_theme_mod( 'single_team_show_excerpt1', '1' ) && $excerpt_1 ): ?>
								<div class="excerpt-1">
									<p>
										<?php echo wp_kses_post( $excerpt_1 ); ?>
									</p>
								</div>
							<?php endif; ?>

							<?php if ( get_theme_mod( 'single_team_show_excerpt2', '1' ) && $excerpt_2 ): ?>
								<div class="excerpt-2">
									<p>
										<?php echo wp_kses_post( $excerpt_2 ); ?>
									</p>
								</div>
							<?php endif; ?>
							<?php if ( get_theme_mod( 'single_team_show_signature', '1' ) && $signature ): ?>
								<img src="<?php echo esc_url( $signature ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( get_theme_mod( 'single_team_show_icon', '1' ) && $class_icon_bg ): ?>
					<div class="icon_bg">
						<i class="<?php echo esc_attr( $class_icon_bg ); ?>"></i>
					</div>
				<?php endif; ?>
			</div>
			<div class="ova_team_content">
				<?php if ( have_posts() ) : while( have_posts() ) : the_post();
					the_content();
				endwhile; endif; wp_reset_postdata(); ?>
			</div>
		</div>
	</div>
</div>
<?php get_footer();