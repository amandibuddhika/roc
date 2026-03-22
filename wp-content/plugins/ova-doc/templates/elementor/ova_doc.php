<?php defined( 'ABSPATH' ) || exit;

$category 		= isset( $args['category'] ) ? $args['category'] : '';
$show_icon 		= isset( $args['show_icon'] ) ? $args['show_icon'] : '';
$show_title 	= isset( $args['show_title'] ) ? $args['show_title'] : '';
$linkof_title 	= isset( $args['linkof_title'] ) ? $args['linkof_title'] : '';
$show_date 		= isset( $args['show_date'] ) ? $args['show_date'] : '';
$show_readmore  = isset( $args['show_readmore'] ) ? $args['show_readmore'] : '';
$text_readmore  = isset( $args['text_readmore'] ) ? $args['text_readmore'] : '';

// Query
$args_new = array(
	'post_type' 		=> 'ova_doc',
	'post_status' 		=> 'publish',
	'posts_per_page' 	=> isset( $args['total_count'] ) ? $args['total_count'] : -1
);

// Category
if ( is_array( $category ) ) {
	if ( !in_array( 'all', $category ) ) {
		$args_new['tax_query'] = array(
            array(
                'taxonomy' => 'cat_doc',
                'field'    => 'slug',
                'terms'    => $category,
            )
        );
	}
} else {
	if ( 'all' != $category ) {
		$args_new['tax_query'] = array(
            array(
                'taxonomy' => 'cat_doc',
                'field'    => 'slug',
                'terms'    => $category,
            )
        );
	}
}

// Order & Orderby
$args_doc_order = [];

if( $args['orderby_post'] === 'ova_doc_met_order_doc' ) {
	$args_doc_order = [
		'meta_key'   => $args['orderby_post'],
		'orderby'    => 'meta_value_num',
		'meta_type'  => 'NUMERIC',
		'order'   	 => $args['order'],
	];
} else { 
	$args_doc_order = [
		'orderby' => $args['orderby_post'],
		'order'   => $args['order'],
	];
}

$args_doc   = array_merge( $args_new, $args_doc_order );
$list_docs  = new \WP_Query( $args_doc );

?>
<div class="ova-document-list">
	<?php if ( 'yes' == $show_icon ): ?>
		<div class="icon-doc">
			<i class="flaticon-google-docs"></i>
		</div>
	<?php endif; ?>
	<div class="list-doc">
		<?php 
		if ( $list_docs->have_posts() ): while ( $list_docs->have_posts() ) : $list_docs->the_post();
			$title 			= get_the_title();
			$date_str 		= get_post_time();
			$date_format 	= get_option( 'date_format' );
			$date 			= date_i18n( $date_format, $date_str );
		?>
			<div class="item">
				<?php if ( 'yes' == $show_title && $title ): ?>
					<h3 class="title">
						<?php if ( 'yes' == $linkof_title ): ?>
							<a href="<?php echo esc_url( get_the_permalink() ); ?>">
								<?php echo esc_html( $title ); ?>
							</a>
						<?php else:
							echo esc_html( $title );
						endif; ?>
					</h3>
				<?php endif; ?>
				<?php if ( 'yes' == $show_date && $date ): ?>
					<p class="date">
						<?php echo esc_html( $date ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endwhile; endif; wp_reset_postdata(); ?>
		<?php if ( 'yes' == $show_readmore && $text_readmore ): ?>
			<div class="readmore">
				<a href="<?php echo get_post_type_archive_link('ova_doc'); ?>" class="second_font">
					<?php echo esc_html( $text_readmore ); ?>
					<i data-feather="chevron-right"></i>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>