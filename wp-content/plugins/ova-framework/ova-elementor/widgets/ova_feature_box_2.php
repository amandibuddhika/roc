<?php

namespace ova_framework\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Core\Schemes\Typography;
use Elementor\Group_Control_Typography;
use Elementor\Core\Schemes\Color;
use Elementor\Utils;


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class ova_feature_box_2 extends Widget_Base {

	public function get_name() {
		return 'ova_feature_box_2';
	}

	public function get_title() {
		return __( 'Ova Box Feature 2', 'ova-framework' );
	}

	public function get_icon() {
		return 'eicon-posts-ticker';
	}

	public function get_categories() {
		return [ 'ovatheme' ];
	}

	public function get_script_depends() {
		return [ 'script-elementor' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_heading_content',
			[
				'label' => esc_html__( 'Content', 'ova-framework' )
			]
		);
			$this->add_control(
				'class_icon',
				[
					'label' 	=> esc_html__( 'Class Icon', 'ova-framework' ),
					'type' 		=> \Elementor\Controls_Manager::TEXT,
					'default' 	=> 'flaticon-police-car-3',
				]
			);

			$this->add_control(
				'number',
				[
					'label' 	=> esc_html__( 'Number', 'ova-framework' ),
					'type' 		=> \Elementor\Controls_Manager::TEXT,
					'default' 	=> esc_html__( '911', 'ova-framework' ),
				]
			);
			
			$this->add_control(
				'title',
				[
					'label' 	=> esc_html__( 'Title', 'ova-framework' ),
					'type' 		=> \Elementor\Controls_Manager::TEXT,
					'default' 	=> esc_html__( 'Police Department', 'ova-framework' ),
				]
			);


			$this->add_control(
				'link',
				[
					'label' 	=> esc_html__( 'Link', 'ova-framework' ),
					'type' 		=> Controls_Manager::TEXT,
					'default' 	=> '#'
				]
			);

			$this->add_control(
				'target_link',
				[
					'label' 	=> esc_html__( 'Open in new window', 'ova-framework' ),
					'type' 		=> Controls_Manager::SWITCHER,
					'label_on' 	=> esc_html__( 'Yes', 'ova-framework' ),
					'label_off' => esc_html__( 'No', 'ova-framework' ),
					'default' 	=> 'no',
				]
			);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_icon',
			[
				'label' => esc_html__( 'Icon', 'ova-framework' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);
			$this->add_group_control(
				Group_Control_Typography::get_type(),
				[
					'name' 		=> 'icon_typography',
					'selector' 	=> '{{WRAPPER}} .ova_feature_box_2 .ova-content .icon i:before',
				]
			);

			$this->start_controls_tabs(
				'icon_tabs'
			);
				$this->start_controls_tab(
					'icon_normal_tab',
					[
						'label' => esc_html__( 'Normal', 'ova-framework' ),
					]
				);
					$this->add_control(
						'color_icon',
						[
							'label' 	=> esc_html__( 'Color ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content .icon i:before' => 'color : {{VALUE}};',
							],
						]
					);

					$this->add_control(
						'background_icon',
						[
							'label' 	=> esc_html__( 'Background ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content .icon' => 'background : {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();

				$this->start_controls_tab(
					'icon_hover_tab',
					[
						'label' => esc_html__( 'Hover', 'ova-framework' ),
					]
				);
					$this->add_control(
						'color_icon_hover',
						[
							'label' 	=> esc_html__( 'Color ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content:hover .icon i:before' => 'color : {{VALUE}};',
							],
						]
					);

					$this->add_control(
						'background_icon_hover',
						[
							'label' 	=> esc_html__( 'Background ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content:hover .icon' => 'background : {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();
			$this->end_controls_tabs();

		$this->end_controls_section();

		$this->start_controls_section(
			'section_number',
			[
				'label' => esc_html__( 'Number', 'ova-framework' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);
			$this->add_group_control(
				Group_Control_Typography::get_type(),
				[
					'name' 		=> 'number_typography',
					'selector' 	=> '{{WRAPPER}} .ova_feature_box_2 .ova-content .number',
				]
			);

			$this->add_responsive_control(
				'margin_number',
				[
					'label' 		=> esc_html__( 'Margin', 'ova-framework' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', 'em', '%' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ova_feature_box_2 .ova-content .number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->start_controls_tabs(
				'number_tabs'
			);
				$this->start_controls_tab(
					'number_normal_tab',
					[
						'label' => esc_html__( 'Normal', 'ova-framework' ),
					]
				);
					$this->add_control(
						'color_number',
						[
							'label' => __( 'Color ', 'ova-framework' ),
							'type' => Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content .number' => 'color : {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();

				$this->start_controls_tab(
					'number_hover_tab',
					[
						'label' => esc_html__( 'Hover', 'ova-framework' ),
					]
				);
					$this->add_control(
						'color_number_hover',
						[
							'label' 	=> esc_html__( 'Color ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content:hover .number' => 'color : {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();
			$this->end_controls_tabs();

		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_title',
			[
				'label' => esc_html__( 'Title', 'ova-framework' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);
			$this->add_group_control(
				Group_Control_Typography::get_type(),
				[
					'name' 		=> 'title_typography',
					'selector' 	=> '{{WRAPPER}} .ova_feature_box_2 .ova-content .title',
				]
			);

			$this->add_responsive_control(
				'margin_title',
				[
					'label' 		=> esc_html__( 'Margin', 'ova-framework' ),
					'type' 			=> Controls_Manager::DIMENSIONS,
					'size_units' 	=> [ 'px', 'em', '%' ],
					'selectors' 	=> [
						'{{WRAPPER}} .ova_feature_box_2 .ova-content .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->start_controls_tabs(
				'title_tabs'
			);
				$this->start_controls_tab(
					'title_normal_tab',
					[
						'label' => esc_html__( 'Normal', 'ova-framework' ),
					]
				);
					$this->add_control(
						'color_title',
						[
							'label' 	=> esc_html__( 'Color ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content .title' => 'color : {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();

				$this->start_controls_tab(
					'title_hover_tab',
					[
						'label' => esc_html__( 'Hover', 'ova-framework' ),
					]
				);
					$this->add_control(
						'color_title_hover',
						[
							'label' 	=> esc_html__( 'Color ', 'ova-framework' ),
							'type' 		=> Controls_Manager::COLOR,
							'selectors' => [
								'{{WRAPPER}} .ova_feature_box_2 .ova-content:hover .title' => 'color : {{VALUE}};',
							],
						]
					);
				$this->end_controls_tab();
			$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings();

		$class_icon = $settings['class_icon'];
		$number = $settings['number'];
		$title = $settings['title'];
		$link = $settings['link'];
		$target 	= '';
		if ( 'yes' == $settings['target_link'] ) {
			$target = ' target="_blank"';
		}
	
		?>
		<a class="ova_feature_box_2" href="<?php echo esc_attr( $link ) ?>"<?php echo esc_html( $target ); ?>>
			<span class="ova-content">
				<span class="wrap-icon">
					<span class="icon">
						<i class="<?php echo esc_attr( $class_icon ) ?>"></i>
					</span>
				</span>
				
				<span class="number second_font">
					<?php echo esc_html( $number ) ?>
				</span>
				<span class="title second_font">
					<?php echo esc_html( $title ) ?>
				</span>
			</span>
		</a>
		<?php
	}
}


