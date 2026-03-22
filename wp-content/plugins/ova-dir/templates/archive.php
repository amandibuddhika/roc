<?php defined( 'ABSPATH' ) || exit();

$sidebar = get_theme_mod( 'ova_dir_archive_sidebar', 'right_sidebar' );
$columns = get_theme_mod( 'ova_dir_layout', 'two_column' );

get_header(); ?>

<div class="ova-dir-archive <?php echo esc_attr( $columns ); ?>">
	<div class="container">
		<div class="row_site">
			<div class="container_site">
				<div class="ova-dir-wrapper <?php printf( '%1$s', $sidebar ); ?>">
					<?php if ( 'left_sidebar' == $sidebar && is_active_sidebar( 'ova-dir-sidebar' ) ): ?>
						<div class="ova-dir-sidebar-wrapper">
							<div class="ova-dir-sidebar">
								<?php dynamic_sidebar( 'ova-dir-sidebar' ); ?>
							</div>
						</div>
					<?php endif; ?>
					<div class="ova_dir_archive_content">
						<?php global $wp_query;
							ova_dir_get_items_archive( $wp_query );

							if ( get_theme_mod( 'archive_dir_show_pagination', '1' ) ) {
								$args = array(
									'type'      => 'list',
									'next_text' => '<i class="arrow_carrot-right" aria-hidden="true"></i><span class="visuallyhidden">Next</span>',
									'prev_text' => '<i class="arrow_carrot-left" aria-hidden="true"></i><span class="visuallyhidden">Previous</span>'
								);

								the_posts_pagination( $args );
							}
						?>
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