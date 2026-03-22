<?php get_header(); 
	$single_layout = apply_filters( 'egovt_theme_sidebar','' );

	$post_show_leave_your_comment = get_theme_mod( 'post_show_leave_your_comment', '1' );
?>

	<div class="wrap_site <?php echo esc_attr($single_layout); ?>">

		<div id="main-content" class="main">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post();

				get_template_part( 'content/post', 'default' );

				if( $post_show_leave_your_comment ) {
					if ( comments_open() || get_comments_number() ) {
				    	comments_template();
				    }
				}
				
			endwhile; else :
			    get_template_part( 'content/content', 'none' );
			endif;

			?>
		</div>

		<?php get_sidebar(); ?>
	</div>

<?php 
get_footer();