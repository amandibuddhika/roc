<?php

if ( !defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Query get posts
 */
add_action( 'pre_get_posts', 'ova_doc_post_per_page_archive' );
if ( !function_exists( 'ova_doc_post_per_page_archive' ) ) {
	function ova_doc_post_per_page_archive( $query ) {
		if ( ! is_admin() && $query->is_main_query() ) { 
			// Archive
			if ( is_post_type_archive( 'ova_doc' ) || is_tax('cat_doc') ) {
				if ( $query->is_post_type_archive( 'ova_doc' ) || $query->is_tax('cat_doc') ) {
					$query->set('post_type', 'ova_doc' );
					$query->set('posts_per_page', get_theme_mod( 'ova_doc_total_record', 8 ) );

					$orderby 	= get_theme_mod( 'ova_doc_orderby', 'sort_order' );
					$order 		= get_theme_mod( 'ova_doc_order', 'ASC' );

					$query->set('order', $order );

					if ( $orderby === 'sort_order' ) {
						$query->set('orderby', 'meta_value_num' );
						$query->set('meta_type', 'NUMERIC' );
			        	$query->set('meta_key', 'ova_doc_met_order_doc' );
					} else {
						$query->set('orderby', $orderby );
					}
		    	}

			}
		}
	}
}

/**
 * Get category by document ID
 */
if ( !function_exists( 'get_category_doc_by_id_doc' ) ) {
	function get_category_doc_by_id_doc( $id_doc = '' ){
		if ( $id_doc === '' ) return;

		$cat_docs 	= get_the_terms( $id_doc, 'cat_doc' );
		$i 			= 0;

		if ( !empty( $cat_docs ) ):
			$count_cat = count( $cat_docs );
		?>
			<span class="separator-in doc-meta-general">
				<?php esc_html_e( '- In', 'ova-doc' ); ?>
			</span>
			<?php foreach ( $cat_docs as $cat_doc ):
				$i++;
				$separator 	= ( $count_cat !== $i ) ? "," : "";
				$link 		= get_term_link($cat_doc->term_id);
				$name 		= $cat_doc->name;
			?>
				<span class="cat-doc">
					<a href="<?php echo esc_url( $link ); ?>">
						<?php echo esc_html( $name ); ?>
					</a>
				</span>
				<span class="separator">
					<?php echo esc_html( $separator ); ?>
				</span>
			<?php endforeach;
		endif;
	}
}


/**
 * Get icon attachment file
 */
if ( !function_exists( 'ova_doc_get_icon_attachment_file' ) ) {
	function ova_doc_get_icon_attachment_file( $ext_file = '' ) {
		if ( $ext_file == '' ) return '<i class="flaticon-file-2"></i>';

		if ( $ext_file === 'docx' || $ext_file === 'doc' ){
			$icon = '<i class="flaticon-doc"></i>';
		} elseif ( $ext_file === 'jpg' || $ext_file === 'gif' || $ext_file === 'png' ) {
			$icon = '<i class="flaticon-file-5"></i>';
		} elseif ( $ext_file === 'pdf' ) {
			$icon = '<i class="flaticon-pdf"></i>';
		} else {
			$icon = '<i class="flaticon-file-2"></i>';
		}

		return apply_filters( 'ova_doc_get_icon_attachment_file', $icon, $ext_file );
	}
}

/**
 * Get file size
 */
if ( !function_exists( 'ova_doc_get_file_size' ) ) {
	function ova_doc_get_file_size( $url_file = '' ){
		if ( $url_file === '' ) return;

		$upload_dir 		= wp_upload_dir();
		$path_upload_full 	= $upload_dir['path'];
		$path_upload_sub 	= substr( $path_upload_full, 0, strpos( $path_upload_full, 'wp-content/uploads' ) );
		$position 			= strpos( $url_file, 'wp-content/uploads' );
		$sub_str 			= substr( $url_file, $position );
		$path_file 			= $path_upload_sub . $sub_str;
		$file_size_byte 	= filesize( $path_file );
		$file_size_kb 		= $file_size_byte * 0.0009765625;
		$file_size_kb 		= round( $file_size_kb );

		return apply_filters( 'ova_doc_get_file_size', $file_size_kb, $url_file );
	}
}