<?php defined( 'ABSPATH' ) || exit();

get_header();

// Get type
$type = isset( $_GET['single_type_portfolio'] ) ? sanitize_text_field( $_GET['single_type_portfolio'] ) : '';
if ( !$type ) $type = get_theme_mod( 'ova_por_single_type', 'type1' );

// Get template
if ( $type == 'type1' ) {
	ovapor_get_template( 'single-por-type1.php' );
} elseif ( $type == 'type2' ) {
	ovapor_get_template( 'single-por-type2.php' );
} elseif ( $type == 'type3' ) {
	ovapor_get_template( 'single-por-type3.php' );
}

get_footer( );