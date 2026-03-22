<?php namespace ova_ovaev_elementor\Widgets;

defined( 'ABSPATH' ) || exit; // Exit if accessed directly

class ova_events_cat extends \Elementor\Widget_Base {

	public function get_name() {		
		return 'ova_events_cat';
	}

	public function get_title() {
		return esc_html__( 'Events Grid', 'ovaev' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return [ 'ovaev' ];
	}

	protected function register_controls() {
		// Get event types
		$types = get_categories([
			'taxonomy' 	=> 'event_type',
           	'orderby' 	=> 'name',
           	'order'   	=> 'ASC'
		]);

		// Event types
		$event_types = [ 'all' => esc_html__( 'All categories', 'ovaev' ) ];

		if ( !empty( $types ) && is_array( $types ) ) {
			foreach ( $types as $type ) {
				$event_types[$type->slug] = $type->cat_name;
			}
		}

		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'ovaev' )
			]
		);

			$this->add_control(
				'category',
				[
					'label'   	=> esc_html__( 'Category', 'ovaev' ),
					'type'    	=> \Elementor\Controls_Manager::SELECT2,
					'multiple' 	=> true,
					'default' 	=> 'all',
					'options' 	=> $event_types
				]
			);


			$this->add_control(
				'total_count',
				[
					'label'   => esc_html__( 'Post Total', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'min'     => 1,
					'default' => 3
				]
			);

			$this->add_control(
				'time_event',
				[
					'label'   => esc_html__('Choose time', 'ovaev'),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						''     		=> esc_html__( 'All', 'ovaev' ),
						'current'  	=> esc_html__( 'Current', 'ovaev' ),
						'upcoming' 	=> esc_html__( 'Upcoming', 'ovaev' ),
						'past'     	=> esc_html__( 'Past', 'ovaev' )
					]
				]
			);

			$this->add_control(
				'version',
				[
					'label' 	=> esc_html__( 'Version', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::SELECT,
					'options' 	=> [
						'version_1' => esc_html__( 'List', 'ovaev' ),
						'version_2' => esc_html__( 'Grid', 'ovaev' ),
						'version_3' => esc_html__( 'List 2', 'ovaev' )
 					],
 					'default' 	=> 'version_1'
				]
			);

			$this->add_control(
				'column',
				[
					'label' 	=> esc_html__( 'Column', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::SELECT,
					'default' 	=> 'two_column',
					'options' 	=> [
						'two_column' 	=> esc_html__( 'Two Columns', 'ovaev' ),
						'three_column' 	=> esc_html__( 'Three Columns', 'ovaev' )
 					],
 					'condition' => [
 						'version' => 'version_2'
 					],
				]
			);

			$this->add_control(
				'order_by',
				[
					'label'   => esc_html__( 'Order By', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'title',
					'options' => [
						'title'             	=> esc_html__( 'Title', 'ovaev' ),
						'event_custom_sort' 	=> esc_html__( 'Custom Sort', 'ovaev' ),
						'ovaev_start_date_time' => esc_html__( 'Start Date', 'ovaev' ),
						'ID'                	=> esc_html__( 'ID', 'ovaev' )				
					]
				]
			);

			$this->add_control(
				'order',
				[
					'label'   => esc_html__( 'Order', 'ovaev' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'DESC',
					'options' => [
						'DESC' => esc_html__( 'Descending', 'ovaev' ),
						'ASC'  => esc_html__( 'Ascending', 'ovaev' )
					]
				]
			);

			$this->add_control(
				'show_title',
				[
					'label'        => esc_html__( 'Show Heading', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
					'condition' => [
 						'version!' => 'version_3'
 					]
				]
			);

			$this->add_control(
				'title',
				[
					'label'       => esc_html__( 'Heading', 'ovaev' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => esc_html__( 'Upcoming Events', 'ovaev' ),
					'condition' => [
 						'version!' 		=> 'version_3',
 						'show_title' 	=> 'yes'
 					],
				]
			);

			$this->add_control(
				'show_read_more',
				[
					'label'        => esc_html__( 'Show Read More', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
					'condition' => [
 						'version' => 'version_2'
 					]
				]
			);

			$this->add_control(
				'text_read_more',
				[
					'label'       	=> esc_html__( 'Read More', 'ovaev' ),
					'type'        	=> \Elementor\Controls_Manager::TEXT,
					'default'     	=> esc_html__( 'See All Events', 'ovaev' ),
					'condition' 	=> [
 						'version' 			=> 'version_2',
 						'show_read_more' 	=> 'yes'
 					]
				]
			);

			$this->add_control(
				'show_event_title',
				[
					'label'        => esc_html__( 'Show Title', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes'
				]
			);

			$this->add_control(
				'show_date',
				[
					'label'        => esc_html__( 'Show Date', 'ovaev' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes'
				]
			);

			$this->add_control(
				'show_thumbnail',
				[
					'label'        	=> esc_html__( 'Show Thumbnail', 'ovaev' ),
					'type'         	=> \Elementor\Controls_Manager::SWITCHER,
					'return_value' 	=> 'yes',
					'default'      	=> 'yes',
					'condition' 	=> [
 						'version' 	=> [ 'version_2' ]
 					]
				]
			);

			$this->add_control(
				'show_category',
				[
					'label'        	=> esc_html__( 'Show Category', 'ovaev' ),
					'type'         	=> \Elementor\Controls_Manager::SWITCHER,
					'return_value' 	=> 'yes',
					'default'      	=> 'yes',
					'condition' 	=> [
 						'version' 	=> [ 'version_2' ]
 					]
				]
			);

			$this->add_control(
				'show_full_date',
				[
					'label'        	=> esc_html__( 'Show Full Date', 'ovaev' ),
					'type'         	=> \Elementor\Controls_Manager::SWITCHER,
					'return_value' 	=> 'yes',
					'default'      	=> 'yes',
					'condition' 	=> [
 						'version' 	=> [ 'version_2' ]
 					]
				]
			);

			$this->add_control(
				'show_location',
				[
					'label'        	=> esc_html__( 'Show Location', 'ovaev' ),
					'type'         	=> \Elementor\Controls_Manager::SWITCHER,
					'return_value' 	=> 'yes',
					'default'      	=> 'yes',
					'condition' 	=> [
 						'version' 	=> [ 'version_2' ]
 					]
				]
			);

			$this->add_control(
				'show_more_details',
				[
					'label'        	=> esc_html__( 'Show More Details', 'ovaev' ),
					'type'         	=> \Elementor\Controls_Manager::SWITCHER,
					'return_value' 	=> 'yes',
					'default'      	=> 'yes',
					'condition' 	=> [
 						'version' 	=> [ 'version_2' ]
 					]
				]
			);
			
		$this->end_controls_section();

		// Heading
		$this->start_controls_section(
			'style_heading',
			[
				'label' 	=> esc_html__( 'Heading', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	 => [ 'version_1', 'version_2' ],
					'show_title' => 'yes'
				]
			]
		);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'heading_v1_typography',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element .title-event',
				]
			);

			$this->add_control(
				'heading_color',
				[
					'label' 	=> esc_html__( 'Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element .title-event' => 'color: {{VALUE}}',
					]
				]
			);

			$this->add_responsive_control(
				'heading_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element .title-event' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Heading

		/* Style - Version 1 */
		// Item
		$this->start_controls_section(
			'item_v1_style',
			[
				'label' 	=> esc_html__( 'Item', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_1' ]
				]
			]
		);

			$this->add_control(
				'item_v1_color',
				[
					'label' 	=> esc_html__( 'Background', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item' => 'background-color: {{VALUE}}',
					]
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' 		=> 'item_v1_border',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_1 .item',
				]
			);

			$this->add_responsive_control(
				'item_v1_border_radius',
				[
					'label' 		=> esc_html__( 'Border Radius', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name' 		=> 'item_v1_box_shadow',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_1 .item'
				]
			);

			$this->add_responsive_control(
				'item_v1_padding',
				[
					'label' 		=> esc_html__( 'Padding', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

			$this->add_responsive_control(
				'item_v1_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Item

		// Title
		$this->start_controls_section(
			'title_v1_style',
			[
				'label' 	=> esc_html__( 'Title', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_1' ]
				]
			]
		);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'title_v1_typography',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_1 .item .title a',
				]
			);

			$this->start_controls_tabs(
				'title_v1_tabs'
			);

				$this->start_controls_tab(
					'title_v1_normal_tab',
					[
						'label' => esc_html__( 'Normal', 'ovaev' )
					]
				);

					$this->add_control(
						'title_v1_color',
						[
							'label' 	=> esc_html__( 'Color', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ovaev-event-element.version_1 .item .title a' => 'color: {{VALUE}}',
							]
						]
					);

				$this->end_controls_tab();

				$this->start_controls_tab(
					'title_v1_hover_tab',
					[
						'label' => esc_html__( 'Hover', 'ovaev' )
					]
				);

					$this->add_control(
						'title_v1_color_hover',
						[
							'label' 	=> esc_html__( 'Color', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ovaev-event-element.version_1 .item .title a:hover' => 'color: {{VALUE}}',
							]
						]
					);

				$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->add_responsive_control(
				'title_v1_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Title

		// Date
		$this->start_controls_section(
			'date_v1_style',
			[
				'label' 	=> esc_html__( 'Date', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_1' ]
				]
			]
		);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'date_v1_typography',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_1 .item .time-event span',
				]
			);

			$this->add_control(
				'date_v1_color',
				[
					'label' 	=> esc_html__( 'Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item .time-event span' => 'color: {{VALUE}}',
					]
				]
			);

			$this->add_responsive_control(
				'date_v1_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_1 .item .time-event span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Date
		/* End Style - Version 1 */

		/* Style - Version 2 */
		$this->start_controls_section(
			'content_section',
			[
				'label' 	=> esc_html__( 'Content', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_2' ]
				]
			]
		);

			$this->add_control(
				'day_color',
				[
					'label' 	=> esc_html__( ' Background Day Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-content.content-grid .date-event .date' => 'background-color: {{VALUE}}',
					]
				]
			);

			$this->add_control(
				'event_type_color',
				[
					'label' 	=> esc_html__( 'Hover Events Type Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .post_cat .event_type:hover' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_control(
				'title_color',
				[
					'label' 	=> esc_html__( 'Hover Title Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .event_title a:hover' => 'color: {{VALUE}}',
						'{{WRAPPER}} .ovaev-event-element.version_3 .item .title a:hover' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_control(
				'icon_color',
				[
					'label' 	=> esc_html__( 'Icon Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .time-event svg ' => 'color: {{VALUE}}',
						'{{WRAPPER}} .ovaev-event-element.version_3 svg ' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_control(
				'readmore_color',
				[
					'label' 	=> esc_html__( 'Hover More Detail Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-content.content-grid .desc .event_post .button_event .view_detail:hover' => 'background-color: {{VALUE}};border-color: {{VALUE}}'
					]
				]
			);

		$this->end_controls_section();
		/* End Style - Version 2 */

		/* Style - Version 3 */
		// Item
		$this->start_controls_section(
			'item_v3_style',
			[
				'label' 	=> esc_html__( 'Item', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_3' ]
				]
			]
		);

			$this->add_control(
				'item_v3_color',
				[
					'label' 	=> esc_html__( 'Background', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item' => 'background-color: {{VALUE}}',
					]
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' 		=> 'item_v3_border',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_3 .item',
				]
			);

			$this->add_responsive_control(
				'item_v3_border_radius',
				[
					'label' 		=> esc_html__( 'Border Radius', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name' 		=> 'item_v3_box_shadow',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_3 .item'
				]
			);

			$this->add_responsive_control(
				'item_v3_padding',
				[
					'label' 		=> esc_html__( 'Padding', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

			$this->add_responsive_control(
				'item_v3_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Item

		// Title
		$this->start_controls_section(
			'title_v3_style',
			[
				'label' 	=> esc_html__( 'Title', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_3' ]
				]
			]
		);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'title_v3_typography',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_3 .item .title a',
				]
			);

			$this->start_controls_tabs(
				'title_v3_tabs'
			);

				$this->start_controls_tab(
					'title_v3_normal_tab',
					[
						'label' => esc_html__( 'Normal', 'ovaev' )
					]
				);

					$this->add_control(
						'title_v3_color',
						[
							'label' 	=> esc_html__( 'Color', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ovaev-event-element.version_3 .item .title a' => 'color: {{VALUE}}',
							]
						]
					);

				$this->end_controls_tab();

				$this->start_controls_tab(
					'title_v3_hover_tab',
					[
						'label' => esc_html__( 'Hover', 'ovaev' )
					]
				);

					$this->add_control(
						'title_v3_color_hover',
						[
							'label' 	=> esc_html__( 'Color', 'ovaev' ),
							'type' 		=> \Elementor\Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ovaev-event-element.version_3 .item .title a:hover' => 'color: {{VALUE}}',
							]
						]
					);

				$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->add_responsive_control(
				'title_v3_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Title

		// Date
		$this->start_controls_section(
			'date_v3_style',
			[
				'label' 	=> esc_html__( 'Date', 'ovaev' ),
				'tab' 		=> \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => [
					'version' 	=> [ 'version_3' ]
				]
			]
		);

			$this->add_control(
				'icon_v3_options',
				[
					'label' => esc_html__( 'Icon', 'ovaev' ),
					'type' 	=> \Elementor\Controls_Manager::HEADING
				]
			);

			$this->add_control(
				'icon_v3_size',
				[
					'label' 		=> esc_html__( 'Icon Size', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::SLIDER,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'range' => [
						'px' => [
							'min' => 0,
							'max' => 1000,
							'step' => 5,
						],
						'%' => [
							'min' => 0,
							'max' => 100,
						],
					],
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element.version_3 svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
						'{{WRAPPER}} .ovaev-event-element.version_3 i' => 'font-size: {{SIZE}}{{UNIT}};'
					],
				]
			);

			$this->add_control(
				'icon_v3_color',
				[
					'label' 	=> esc_html__( 'Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element.version_3 svg' => 'fill: {{VALUE}}',
						'{{WRAPPER}} .ovaev-event-element.version_3 i' => 'color: {{VALUE}}'
					]
				]
			);

			$this->add_control(
				'date_v3_options',
				[
					'label' 	=> esc_html__( 'Date', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::HEADING,
					'separator' => 'before'
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name' 		=> 'date_v3_typography',
					'selector' 	=> '{{WRAPPER}} .ovaev-event-element.version_3 .item .time-event span',
				]
			);

			$this->add_control(
				'date_v3_color',
				[
					'label' 	=> esc_html__( 'Color', 'ovaev' ),
					'type' 		=> \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item .time-event span' => 'color: {{VALUE}}',
					]
				]
			);

			$this->add_responsive_control(
				'date_v3_margin',
				[
					'label' 		=> esc_html__( 'Margin', 'ovaev' ),
					'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', '%', 'em', 'rem', 'custom' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ovaev-event-element.version_3 .item .time-event span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					]
				]
			);

		$this->end_controls_section(); // End Date
		/* End Style - Version 3 */
	}


	protected function render() {
		$settings = $this->get_settings();
		$template = apply_filters( 'el_elementor_ova_event', 'elementor/ovaev_events_cat.php' );

		ob_start();
		ovaev_get_template( $template, $settings );
		echo ob_get_clean();
	}
}