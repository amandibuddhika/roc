<?php defined( 'ABSPATH' ) || exit();

get_header();

$event_id 			= get_the_ID();
$map_address 		= get_post_meta( $event_id, 'ovaev_map_address', true );
$map_lat     		= get_post_meta( $event_id, 'ovaev_map_lat', true );
$map_lng     		= get_post_meta( $event_id, 'ovaev_map_lng', true );
$map_zoom    		= OVAEV_Settings::event_map_zoom();
$date_format 		= OVAEV_Settings::archive_event_format_date();
$time_format 		= OVAEV_Settings::archive_event_format_time();
$organizer_name 	= get_post_meta( $event_id, 'ovaev_organizer', true);
$organizer_phone 	= get_post_meta( $event_id, 'ovaev_phone', true);
$organizer_email 	= get_post_meta( $event_id, 'ovaev_email', true);
$organizer_website 	= get_post_meta( $event_id, 'ovaev_website', true);
$organizer_gallery 	= get_post_meta( $event_id, 'ovaev_gallery_id', true);

?>

<div class="single_event">
	<div class="container">
		<div class="event_content">
			<div class="row">
			<?php if ( 'yes' == OVAEV_Settings::single_event_show_sidebar() ): ?>
				<div class="col-lg-8">
			<?php else: ?>
				<div class="col-lg-12">
			<?php endif; ?>
					<div class="event_intro">
						<!-- Feature image -->
						<?php if ( 'yes' == OVAEV_Settings::single_event_show_image() ) {
							do_action( 'oavev_single_thumbnail' );
						} ?>
						<div class="wrap-date-time-loc">
							<?php 
								/**
								 * action oavev_single_time_loc
								 * Hooked oavev_single_time_loc_date
								 * Hooked oavev_single_time_loc_time
								 * Hooked oavev_single_time_loc_location
								 */
								do_action( 'oavev_single_time_loc' ); 
							?>
						</div>
						<!-- Type -->
						<?php if ( 'yes' == OVAEV_Settings::single_event_show_category() ) {
							do_action( 'oavev_single_type' );
						} ?>
						<div class="content">
							<?php if ( have_posts() ) : while( have_posts() ) : the_post();
								the_content();
							endwhile; endif; wp_reset_postdata(); ?>
						</div>
						<?php if ( $map_address || $organizer_name || $organizer_phone || $organizer_email || $organizer_website || $organizer_gallery ): ?>
							<div class="tab-Location">
								<ul class="nav nav-tabs" role="tablist">
									<?php if ( $map_address && 'yes' == OVAEV_Settings::single_event_show_map() ): ?>
									 	<li class="nav-item">
									    	<a class="nav-link second_font active" href="#location" role="tab" data-toggle="tab">
									    		<?php esc_html_e( 'Location','ovaev' ); ?>
									    	</a>
									  	</li>
									<?php endif; ?>
								  	<?php if ( $organizer_name || $organizer_phone || $organizer_email || $organizer_website ): ?>
								  		<?php if ( 'yes' == OVAEV_Settings::single_event_show_contact_details() ): ?>
										  	<li class="nav-item">
										    	<a class="nav-link second_font" href="#contact" role="tab" data-toggle="tab">
										    		<?php esc_html_e( 'Contact Details','ovaev' ); ?>
										    	</a>
										 	</li>
									 	<?php endif; ?>
								 	<?php endif; ?>
								 	<?php if ( $organizer_gallery != '' && 'yes' == OVAEV_Settings::single_event_show_gallery() ): ?>
									  	<li class="nav-item">
									    	<a class="nav-link second_font" href="#gallery" role="tab" data-toggle="tab">
									    		<?php esc_html_e( 'Gallery','ovaev' ); ?>
									    	</a>
									  	</li>
								  	<?php endif; ?>
								</ul>

								<!-- Tab panes -->
								<div class="tab-content">
									<?php if ( $map_address && 'yes' == OVAEV_Settings::single_event_show_map() ): ?>
							  			<div role="tabpanel" 
							  				class="tab-pane in active" 
							  				id="location" 
							  				style="height: 500px;" 
							  				data-address="<?php echo esc_attr( $map_address ); ?>" 
							  				data-lat="<?php echo esc_attr( $map_lat ); ?>" 
							  				data-lng="<?php echo esc_attr( $map_lng ); ?>" 
							  				data-zoom="<?php echo esc_attr( $map_zoom ); ?>"
							  			></div>
								  	<?php endif; ?>
									<?php if ( $organizer_name || $organizer_phone || $organizer_email || $organizer_website ): ?>
										<?php if ( 'yes' == OVAEV_Settings::single_event_show_contact_details() ): ?>
									  		<div role="tabpanel" class="tab-pane fade" id="contact">
									  			<div class="row">
									  				<?php if ( 'yes' == OVAEV_Settings::single_event_show_organizer_name() || 'yes' == OVAEV_Settings::single_event_show_organizer_phone() ): ?>
														<div class="col-lg-6 col-md-6 col-sm-12">
															<div class="contact">
																<ul class="info-contact">
																	<?php if ( $organizer_name != '' && 'yes' == OVAEV_Settings::single_event_show_organizer_name() ): ?>
						 												<li>
																			<span>
																				<?php esc_html_e( 'Organizer Name:','ovaev' ); ?>
																			</span>
																			<span class="info">
																				<?php echo esc_html( $organizer_name ); ?>
																			</span>
																		</li>
																	<?php endif; ?>
																	<?php if ( $organizer_phone != '' && 'yes' == OVAEV_Settings::single_event_show_organizer_phone() ): ?>
																	<li>
																		<span>
																			<?php esc_html_e( 'Phone:','ovaev' ); ?>
																		</span>
																		<a href="tel:<?php echo esc_attr( $organizer_phone ); ?>" class="info">
																			<?php echo esc_html( $organizer_phone ); ?>
																		</a>
																	</li>
																	<?php endif; ?>
																</ul>
															</div>
														</div>
													<?php endif; ?>
													<?php if ( 'yes' == OVAEV_Settings::single_event_show_organizer_email() || 'yes' == OVAEV_Settings::single_event_show_organizer_website() ): ?>
														<div class="col-lg-6 col-md-6 col-sm-12">
															<div class="contact">
																<ul class="info-contact">
																	<?php if ( $organizer_email != '' && 'yes' == OVAEV_Settings::single_event_show_organizer_email() ): ?>
																		<li>
																			<span>
																				<?php esc_html_e( 'Email:','ovaev' ); ?>
																			</span>
																			<a href="mailto:<?php echo esc_attr( $organizer_email ); ?>" class="info">
																				<?php echo esc_html( $organizer_email ); ?>
																			</a>
																		</li>
																	<?php endif; ?>
																	<?php if ( $organizer_website != '' && 'yes' == OVAEV_Settings::single_event_show_organizer_website() ): ?>
																		<li>
																			<span>
																				<?php esc_html_e( 'Website:','ovaev' ); ?>
																			</span>
																			<a href="<?php echo esc_url( $organizer_website ); ?>" class="info">
																				<?php echo esc_html( $organizer_website ); ?>
																			</a>
																		</li>
																	<?php endif; ?>
																</ul>
															</div>
														</div>
													<?php endif; ?>
									  			</div>
									  		</div>
									  	<?php endif; ?>
							  		<?php endif; ?>
							  		<?php if ( $organizer_gallery != '' && 'yes' == OVAEV_Settings::single_event_show_gallery() ): ?>
							 		 	<div role="tabpanel" class="tab-pane fade" id="gallery">
							 		 		<div class="row">
							 		 			<?php foreach ( $organizer_gallery as $items ): ?>
							 		 				<div class="col-lg-6 col-md-6 col-sm-6 col-6">
														<div class="gallery-items">
															<?php
																$img_url = wp_get_attachment_image_url( $items, 'large' );
															?>
															<a href="<?php echo esc_url( $img_url ); ?>" data-gal="prettyPhoto[gal]">
																<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
															</a> 
														</div>
													</div>
							 		 			<?php endforeach; ?>
							 		 		</div>
							 		 	</div>
					 		 		<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
						<!-- end tab-location -->

						<!-- Tags -->
						<?php if ( 'yes' == OVAEV_Settings::single_event_show_tag() ) {
							do_action( 'oavev_single_tags' );
						} ?>

						<!-- Navigation -->
						<?php if ( 'yes' == OVAEV_Settings::single_event_show_navigation() ) {
							do_action( 'oavev_single_nav' );
						} ?>

						<!-- Share -->
						<?php if ( 'yes' == OVAEV_Settings::single_event_show_share_social() ) {
							do_action( 'oavev_single_share' );
						} ?>

						<!-- Related -->
						<?php if ( 'yes' == OVAEV_Settings::single_event_show_related_events() ) {
							do_action( 'oavev_single_related' );
						} ?>
						
				        <?php
				        	if ( 'yes' == OVAEV_Settings::single_event_show_comment() && comments_open( get_the_ID() ) ) {
					        	comments_template(); 
					        }
				        ?>
					</div>
					<!-- end event_intro -->
				</div>
				<?php if ( 'yes' == OVAEV_Settings::single_event_show_sidebar() ): ?>
					<div class="col-lg-4 wrap-sidebar-event">
						<div class="sidebar-event sidebar">
							<?php dynamic_sidebar( 'event-sidebar' ); ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>


<?php get_footer( );
