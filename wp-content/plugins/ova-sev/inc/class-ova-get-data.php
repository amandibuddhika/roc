<?php

if ( !defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'pre_get_posts', 'ova_sev_post_per_page_archive' );
function ova_sev_post_per_page_archive( $query ) {
	if ( ! is_admin() && $query->is_main_query() ) { 
		// Archive
		if ( is_post_type_archive( 'ova_sev' ) || is_tax('cat_sev') ) {

			if( $query->is_post_type_archive( 'ova_sev' ) || $query->is_tax('cat_sev') ) {
				
				$query->set('post_type', 'ova_sev' );
				$query->set('posts_per_page', get_theme_mod( 'ova_sev_total_record', 9 ) );

				$orderby 	= get_theme_mod( 'ova_sev_orderby', 'sort_order' );
				$order 		= get_theme_mod( 'ova_sev_order', 'ASC' );

				$query->set('order', $order );

				if ( $orderby === 'sort_order' ) {
					$query->set('orderby', 'meta_value_num' );
					$query->set('meta_type', 'NUMERIC' );
		        	$query->set('meta_key', 'ova_sev_met_order_sev' );
				} else {
					$query->set('orderby', $orderby );
				}
	    	}

		}
	}
}

function get_category_sev_by_id_sev( $id_sev = '' ){

	if( $id_sev === '' ) return;

	$cat_sevs = get_the_terms( $id_sev, 'cat_sev' );
	$i = 0;

	if( ! empty( $cat_sevs ) ){
		$count_cat = count( $cat_sevs );
		?>
		<span class="separator-in sev-meta-general">
			<?php esc_html_e( '- In', 'ova-sev' ) ?>
		</span>
		<?php
		foreach ($cat_sevs as $cat_sev) {
			$i++;
			$separator = ( $count_cat !== $i ) ? "," : "";

			$link = get_term_link($cat_sev->term_id);
			$name = $cat_sev->name;
			?>
				<span class="cat-sev">
					<a href="<?php echo esc_url( $link ) ?>"><?php echo esc_html( $name ) ?></a>
				</span>
				<span class="separator">
					<?php echo esc_html( $separator ) ?>
				</span>

			<?php
		}
	}
}

function ova_sev_get_icon_attachment_file( $ext_file = '' ){
	if( $ext_file == '' ) return '<i class="flaticon-file-2"></i>';

	if( $ext_file === 'docx' || $ext_file === 'doc' ){
		$icon = '<i class="flaticon-doc"></i>';
	} elseif( $ext_file === 'jpg' || $ext_file === 'gif' || $ext_file === 'png' ){
		$icon = '<i class="flaticon-file-5"></i>';
	} elseif( $ext_file === 'pdf' ){
		$icon = '<i class="flaticon-pdf"></i>';
	} else{
		$icon = '<i class="flaticon-file-2"></i>';
	}

	return $icon;
}

function ova_sev_get_file_size( $url_file = '' ){
	if( $url_file === '' ) return;
	$upload_dir = wp_upload_dir();
	$path_upload_full = $upload_dir['path'];

	$path_upload_sub = substr( $path_upload_full, 0, strpos( $path_upload_full, 'wp-content/uploads' ) );


	$position = strpos( $url_file, 'wp-content/uploads' );
	$sub_str = substr( $url_file, $position );
	$path_file = $path_upload_sub . $sub_str;

	$file_size_byte = filesize( $path_file );
	$file_size_kb = $file_size_byte * 0.0009765625;
	$file_size_kb = round( $file_size_kb );

	return $file_size_kb;
}
