<?php

if ( !defined( 'ABSPATH' ) ) {
	exit;
}

class OVAEV_get_data {
	public function __construct() {

		add_filter( 'OVAEV_event', array( $this, 'OVAEV_event' ), 10, 0 );
		add_filter( 'OVAEV_event_type', array( $this, 'OVAEV_event_type' ), 10, 1 );

		add_filter( 'OVAEV_search_event', array( $this, 'OVAEV_search_event' ), 10, 1 );

	}


	private function OVAEV_query_base( $paged = '',  $show_past = 'yes', $order = 'ASC', $orderby = 'title'  ){

		$args_base = $args_paged = $args_type = $args_orderby = $args_past = array();

		$args_base = array(
			'post_type' => 'event',
			'post_status' => 'publish',
			'order'	=> $order
		);

		if( is_tax( 'event_type' ) ||  get_query_var( 'event_type' ) != '' ){
			$args_type = array( 
				'tax_query' => array(
					array(
						'taxonomy' => 'event_type',
						'field'    => 'slug',
						'terms'    => get_query_var( 'event_type' ),
					)
				)
			);
		}

		if( is_tax( 'event_tag' ) ||  get_query_var( 'event_tag' ) != '' ){
			$args_type = array( 
				'tax_query' => array(
					array(
						'taxonomy' => 'event_tag',
						'field'    => 'slug',
						'terms'    => get_query_var( 'event_tag' ),
					)
				)
			);
		}
		
		$args_paged = ( $paged != '' ) ? array( 'paged' => $paged ) : array();
		
		if( $show_past == 'no' ){
			$args_past = array(
				'meta_query' => array(
					array(
						'key' => 'ovaev_end_date_time',
						'value' => current_time( 'timestamp' ),
						'compare' => '>'
					)
				)
			);
		}

		switch ($orderby) {
			case 'title':
			$args_orderby =  array( 'orderby' => 'title' );
			break;

			case 'event_custom_sort':
			$args_orderby =  array( 'orderby' => 'meta_value_num', 'meta_key' => $orderby, 'meta_type' => 'NUMERIC' );
			break;

			case 'ovaev_start_date':
			$args_orderby =  array( 'orderby' => 'meta_value_num', 'meta_key' => 'ovaev_start_date_time', 'meta_type' => 'NUMERIC' );
			break;
			
			case 'ID':
			$args_orderby =  array( 'orderby' => 'ID');
			break;
			
			default:
			break;
		}
		return array_merge_recursive( $args_base, $args_paged, $args_type, $args_past, $args_orderby );
	}


	public function OVAEV_event(){

		$paged     = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
		$show_past = OVAEV_Settings::ovaev_show_past();
		$order     = OVAEV_Settings::archive_event_order();
		$orderby   = OVAEV_Settings::archive_event_orderby();

		$args_basic = $this->OVAEV_query_base( $paged, $show_past, $order, $orderby);
		
		$event = new WP_Query( $args_basic );
		
		return $event;
	}


	/**
	 * Categories Event Type
	 */
	public function OVAEV_event_type($selected){

		$args = array(
			'show_option_all'   => '' ,
			'show_option_none'   => esc_html__( 'All Event Type', 'ovaev' ),
			'post_type'         => 'event',
			'post_status'       => 'publish',
			'posts_per_page'    => '-1',
			'option_none_value' => '',
			'orderby'           => 'ID',
			'order'             => 'ASC',
			'show_count'        => 0,
			'hide_empty'        => 0,
			'child_of'          => 0,
			'exclude'           => '',
			'include'           => '',
			'echo'              => 1,
			'selected'          => $selected,
			'hierarchical'      => 1,
			'name'              => 'ovaev_type',
			'id'                => '',
			'depth'             => 0,
			'tab_index'         => 0,
			'taxonomy'          => 'event_type',
			'hide_if_empty'     => false,
			'value_field'       => 'slug',

		);

		$event_type = new WP_Query( $args );
		
		return wp_dropdown_categories($args);
	}


	/**
	 * Search Event
	 */
	public function OVAEV_search_event( $params ) {
		$type 		= isset( $params['ovaev_type'] ) ? sanitize_text_field( $params['ovaev_type'] ) : '' ;
		$from_date 	= isset( $params['ovaev_start_date_search'] ) ? sanitize_text_field( $params['ovaev_start_date_search'] ) : '' ;
		$to_date 	= isset( $params['ovaev_end_date_search'] ) ? sanitize_text_field( $params['ovaev_end_date_search'] ) : '' ;
		
		$paged     = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
		$show_past = OVAEV_Settings::ovaev_show_past();
		$order     = OVAEV_Settings::archive_event_order();
		$orderby   = OVAEV_Settings::archive_event_orderby();

		// Init query
		$args_basic = $args_tax = $args_date = array();

		// Query base
		$args_basic = $this->OVAEV_query_base( $paged, $show_past, $order, $orderby );

		// Query Taxonomy
		if ( $type ) {
			$args_tax = array(
				'tax_query' => array(
					array(
						'taxonomy' 	=> 'event_type',
						'field'    	=> 'slug',
						'terms' 	=> $type
					)
				)
			);
		}

		// Query Date
		if ( $from_date && $to_date ) {
			$args_date = array(
				'meta_query' => array(
					array(
						array(
							'key' 		=> 'ovaev_start_date_time',
							'value' 	=> array( strtotime( $from_date ) - 1, strtotime( $to_date ) +(24*60*60) + 1 ),
							'type' 		=> 'numeric',
							'compare' 	=> 'BETWEEN'
						)
					)
				)
			);
		} elseif ( $from_date && !$to_date ) {
			$args_date = array(
				'meta_query' => array(
					array(
						array(
							'key' 		=> 'ovaev_start_date_time',
							'value' 	=> strtotime( $from_date ),
							'compare' 	=> '>='
						)
					)
				)
			);
		} elseif ( !$from_date && $to_date ) {
			$args_date = array(
				'meta_query' => array(
					'key' 		=> 'ovaev_end_date_time',
					'value' 	=> strtotime( $to_date ) + (24*60*60),
					'compare' 	=> '<='
				)
			);
		}

		// Merge query
		$args = array_merge_recursive( $args_basic, $args_tax, $args_date);

		// Get events
		$events = new WP_Query( $args );

		return $events;
	}

	public static function get_order_rent_time( $category ){

		if( ! $category ) return [];

		$args_base = array();

		if( $category == 'all' ){
			$args_base= array(
				'post_type' => 'event',
				'post_status' => 'publish',
				'orderby'	=> 'id',
				'order'	=> 'ASC',
				'posts_per_page' => '-1'
			);
		} else {
			$args_base= array(
				'post_type' => 'event',
				'post_status' => 'publish',
				'orderby'	=> 'id',
				'order'	=> 'ASC',
				'posts_per_page' => '-1',
				'tax_query' => array(
					array(
						'taxonomy' => 'event_type',
						'field'    => 'slug',
						'terms'    => $category,
					)
				),
			);
		}


		$events = new WP_Query( $args_base );

		$events_array = array();

		 if($events->have_posts() ) : while ( $events->have_posts() ) : $events->the_post();
				
			$id = get_the_id();
			$start_date = get_post_meta( $id, 'ovaev_start_date', true );
			$end_date = get_post_meta( $id, 'ovaev_end_date', true );	

			$item =  array(  
				'endDate' => date( 'Y-m-d', strtotime( $end_date ) ) ,
				'startDate' => date( 'Y-m-d', strtotime( $start_date ) ) ,
				'url' => get_post_type_archive_link( 'event' ).'?ovaev_start_date_search='.$start_date.'&ovaev_end_date_search=&ovaev_type=&post_type=event&search_event=search-event',
				
			);

			array_push($events_array, $item);

		 endwhile; endif; wp_reset_postdata();
	 
	    return json_encode( $events_array );

	}


}
new OVAEV_get_data();