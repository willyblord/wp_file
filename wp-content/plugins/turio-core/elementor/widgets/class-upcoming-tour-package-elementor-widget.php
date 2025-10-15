<?php

namespace Elementor;

if (!defined('ABSPATH')) {
	exit;
} // Exit if accessed directly

use Elementor\Core\Schemes;

class Turio_Upcoming_Tour_Package extends Widget_Base
{

	public function get_name()
	{
		return 'turio_upcoming_package';
	}

	public function get_title()
	{
		return esc_html__('TX Upcoming Package', 'turio-core');
	}

	public function get_icon()
	{
		return 'eicon-image-box';
	}

	public function get_categories()
	{
		return ['turio_widgets'];
	}

	protected function register_controls()
	{
		// Start Package General Section Control
		$this->start_controls_section(
			'section_general',
			[
				'label' => esc_html__('General', 'turio-core')
			]
		);
        $this->add_control(
            'turio_upcoming_package_duration_style_select',
            [
                'label'     => esc_html__( 'Select Style', 'turio-core' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'default'   => 'style_one',
                'options'   => [
                    'style_one'      => esc_html__( 'Style One', 'turio-core' ),
                    'style_two'      => esc_html__( 'Style Two', 'turio-core' ),
                ],
            ]
        );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'turio_upcoming_tour_package_background',
				'label' => esc_html__('Background', 'turio-core'),
				'types' => ['classic', 'image'],
				'exclude' => ['gradient'],
				'selector' => '{{WRAPPER}} .upcoming-tour-area',
				'fields_options' => [
					'background' => [
						'label' => esc_html__('Background (Color/Image)', 'turio-core'),
						'default' => 'classic',
					],
				],
			]
		);
        $this->add_control(
			'turio_upcoming_package_heading_title',
			[
				'label'			=> esc_html('Heading Title','turio-core'),
				'type'			=> Controls_Manager::TEXTAREA,
				'placeholder'	=> esc_html__('Enter your heading title','turio-core'),
				'default'		=> esc_html__('Upcoming Best Tours','turio-core'),
				'label_block'	=> true,
			]
		);
        $this->add_control(
			'turio_upcoming_package_heading_description',
			[
				'label' 		=> esc_html__( 'Heading Description', 'turio-core' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'placeholder' 	=> esc_html__( 'Enter your heading description', 'turio-core' ),
				'default' 		=> esc_html__( 'Duis rutrum nisl urna maecenas vel libero faucibus nisi vene natis hendrerit aid lectus suspendissendt.', 'turio-core' ),
				'label_block'   => true,
			]
		);
        $this->add_control(
			'turio_upcoming_package_navigation_icon_switcher',
			[
				'label' 		=> esc_html__( 'Show Navigation (prev/next)', 'turio-core' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on'	 	=> esc_html__( 'Enable', 'turio-core' ),
				'label_off' 	=> esc_html__( 'Disable', 'turio-core' ),
				'return_value'  => 'yes',
				'default' 		=> 'yes',
			]
		);
		$this->add_control(
			'turio_upcoming_package_duration_switcher',
			[
				'label' 		=> esc_html__( 'Show Duration', 'turio-core' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on' 		=> esc_html__( 'Enable', 'turio-core' ),
				'label_off'     => esc_html__( 'Disable', 'turio-core' ),
				'return_value'  => 'yes',
				'default'    	=> 'yes',
			]
		);
		
		$this->add_control(
			'turio_upcoming_package_duration_icon_switcher',
			[
				'label' 		=> esc_html__( 'Show Duration Icon', 'turio-core' ),
				'type' 			=> \Elementor\Controls_Manager::SWITCHER,
				'label_on'	 	=> esc_html__( 'Enable', 'turio-core' ),
				'label_off' 	=> esc_html__( 'Disable', 'turio-core' ),
				'return_value'  => 'yes',
				'default' 		=> 'yes',
				'condition'		=> [
					'turio_upcoming_package_duration_switcher' 	=> 'yes'
				]
			]
		);
		
		$this->add_control(
			'turio_upcoming_package_button_text',
			[
				'label'  		=> esc_html__('Button Text','turio-core'),
				'type'    		=> Controls_Manager::TEXT,
				'default' 		=> esc_html__('Book Now','turio-core'),
				'label_block' 	=> true,
			]
		);


		// Start Package Destination Control
		$this->add_control(
			'turio_packages',
			[
				'label' => __('Select Tour', 'turio-core'),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'label_block' => true,
				'multiple'    => true,
				'options'     => turio_core()->get_post_list_by_post_type('turio-package'),
				'default'     => turio_core()->get_all_post_key('turio-package'),
			]
		);
		$this->add_control(
			'turio_package_post_per_page',
			[
				'label'  			=> esc_html__('Post Per Page','turio-core'),
				'type'    			=> Controls_Manager::NUMBER,
				'default' 			=> 6,
				'label_block' 		=> false,
			]
		);
		// Start Package Order By
		$this->add_control(
			'turio_package_order_by',
			[
				'label'   => esc_html__('Order By', 'turio-core'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'ID'         => esc_html__('Post Id', 'turio-core'),
					'author'     => esc_html__('Post Author', 'turio-core'),
					'title'      => esc_html__('Title', 'turio-core'),
					'date'       => esc_html__('Date', 'turio-core'),
					'rand'       => esc_html__('Random', 'turio-core'),
					'menu_order' => esc_html__('Menu Order', 'turio-core'),
				],
			]
		);

		// Start Package Order
		$this->add_control(
			'turio_package_order',
			[
				'label'   => esc_html__('Order', 'turio-core'),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'asc'  => esc_html__('Ascending', 'turio-core'),
					'desc' => esc_html__('Descending', 'turio-core')
				],
				'default' => 'desc',
			]
		);
		

		$this->end_controls_section();
		// End General Control Section

        $this->start_controls_section(
			'turio_upcoming_package_all_offer_button_section',
			[
				'label'   => esc_html__('All Offer Button', 'turio-core'),
			]
		);

        $this->add_control(
			'turio_upcoming_package_all_offer_button_text',
			[
				'label'  		=> esc_html__('Button Text','turio-core'),
				'type'    		=> Controls_Manager::TEXT,
				'default' 		=> esc_html__('View All Offer','turio-core'),
				'label_block' 	=> true,
			]
		);

       $this->add_control(
            'turio_upcoming_package_all_offer_button_link',
            [
                'label' => esc_html__( 'Button Link', 'turio-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'turio-core' ),
                'options' => [ 'url', 'is_external', 'nofollow' ],
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                    // 'custom_attributes' => '',
                ],
                'label_block' => true,
            ]
        );
        $this->end_controls_section();

		// Start Package Box Deisgn Style
		$this->start_controls_section(
			'turio_upcoming_package_box_design_style',
			[
				'label'   => esc_html__('Box Setting', 'turio-core'),
				'tab'      => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'turio_upcoming_package_box_design_border_radius_style',
			[
				'label'      => __('Border Radius', 'turio-core'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-beta' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .upcoming-tour-area .package-card-delta' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'turio_upcoming_package_box_design_box_shadow_style',
				'label' => esc_html__('Box Shadow', 'turio-core'),
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-beta,.upcoming-tour-area .package-card-delta',
			]
		);

		$this->end_controls_section();
		// End Package Box Design Style
        // heading Title

        $this->start_controls_section(
            'turio_package_details_heading_title',
            [
                'label' => esc_html__('Heading Title', 'turio-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'turio_package_details_heading_title_color',
            [
                'label'     => esc_html__('Color', 'turio-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .section-head-theta h2' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label'    => esc_html__('Typography', 'turio-core'),
                'name'     => 'turio_contact_details_heading_title_typography',
                'selector' => '{{WRAPPER}} .section-head-theta h2',

            ]
        );
        $this->add_responsive_control(
			'turio_package_heading_title_padding',
			[
				'label'      => __('Padding', 'turio-core'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .section-head-theta h2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_responsive_control(
			'turio_package_heading_title_margin',
			[
				'label'        => __('Margin', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .section-head-theta h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);
        
        $this->end_controls_section();

        // heading Description

        $this->start_controls_section(
            'turio_upcoming_package_heading_topper_description',
            [
                'label' => esc_html__('Heading Description', 'turio-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'turio_upcoming_package_heading_topper_description_color',
            [
                'label'     => esc_html__('Color', 'turio-core'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .section-head-theta p' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label'    => esc_html__('Typography', 'turio-core'),
                'name'     => 'turio_upcoming_package_heading_topper_description_typography',
                'selector' => '{{WRAPPER}} .section-head-theta p',

            ]
        );
        $this->add_responsive_control(
			'turio_upcoming_package_heading_description_padding',
			[
				'label'      => __('Padding', 'turio-core'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .section-head-theta p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_responsive_control(
			'turio_upcoming_package_heading_description_margin',
			[
				'label'        => __('Margin', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .section-head-theta p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);
        $this->end_controls_section();
		// Start Package Main Title Style

		$this->start_controls_section(
			'turio_package_main_title_style',
			[
				'label' => esc_html__('Title', 'turio-core'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'    => esc_html__('Typography', 'turio-core'),
				'name'     => 'turio_upcoming_package_main_title_style_typography',
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-body h3',

			]
		);

		$this->add_control(
			'turio_upcoming_package_main_title_style_color',
			[
				'label'     => esc_html__('Color', 'turio-core'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body h3' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			'turio_upcoming_package_main_title_margin',
			[
				'label'        => __('Margin', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .package-area .package-card-body h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);
		$this->add_responsive_control(
			'turio_upcoming_package_main_title_padding',
			[
				'label'        => __('Padding', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .package-area .package-card-body h3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->end_controls_section();
		//
		// Start Package Duration Style
		$this->start_controls_section(
			'turio_package_duration_style',
			[
				'label' 	=> esc_html__('Duration', 'turio-core'),
				'tab'  		=> Controls_Manager::TAB_STYLE,
				'condition'	=> [
					'turio_upcoming_package_duration_switcher' 	=> 'yes',
				]
			]
		);
		$this->add_control(
			'turio_package_duration_text_color',
			[
				'label'     => esc_html__('Color', 'turio-core'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-thumb p' => 'color: {{VALUE}};',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label'    => esc_html__('Typography', 'turio-core'),
				'name'     => 'turio_package_duration_text_style',
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-thumb p',

			]
		);
		
		$this->add_control(
			'turio_package_upcoming_duration_background_color',
			[
				'label'     => esc_html__('Background Color', 'turio-core'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .package-card-beta .package-thumb .card-lavel' => 'background: {{VALUE}};',
				]
			]
		);
		$this->add_control(
			'turio_package_upcoming_duration_background_hover_color',
			[
				'label'     => esc_html__('Hover Background', 'turio-core'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .package-card-beta .package-thumb .card-lavel:hover' => 'background: {{VALUE}};',
				]
			]
		);
		$this->add_control(
			'turio_package_upcoming_duration_text_hover_color',
			[
				'label'     => esc_html__('Hover Color', 'turio-core'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .package-card-beta .package-thumb .card-lavel:hover' => 'color: {{VALUE}};',
				]
			]
		);
		$this->add_responsive_control(
			'turio_package_upcoming_duration_padding',
			[
				'label'        => __('Padding', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .package-card-beta .package-thumb .card-lavel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);

		$this->add_responsive_control(
			'turio_package_upcoming_duration_margin',
			[
				'label'        => __('Margin', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .package-card-beta .package-thumb .card-lavel' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
		
		$this->end_controls_section();
		// End Package Duration Style
		// Start Package Button Setting
		$this->start_controls_section(
			'turio_package_button_style',
			[
				'label'   => esc_html__('Button', 'turio-core'),
				'tab'     => Controls_Manager::TAB_STYLE,
			]
		);


		$this->add_responsive_control(
			'turio_package_button_padding',
			[
				'label'      => __('Padding', 'turio-core'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_responsive_control(
			'turio_package_button_margin',
			[
				'label'        => __('Margin', 'turio-core'),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => ['px', '%'],
				'selectors'    => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_control(
			'turio_button_icon_switch',
			[
				'label' => esc_html__( 'Show Icon', 'turio-core' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'turio-core' ),
				'label_off' => esc_html__( 'Hide', 'turio-core' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
		$this->start_controls_tabs('_tab_button');

		$this->start_controls_tab(
			'_tab_button_normal',
			[
				'label' => __('Normal', 'turio-core'),
			]
		);

		$this->add_control(
			'button_color',
			[
				'label' => __('Color', 'turio-core'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a' => 'color: {{VALUE}};',

				],
			]
		);

		$this->add_control(
			'button_one_bg_color',
			[
				'label' => __('Background Color', 'turio-core'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'button_one_border_typhography',
				'label' => __('Border', 'turio-core'),
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'turio-core'),
				'name' => 'turio_package_button_typography',
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a',

			]
		);

		$this->add_responsive_control(
			'turio_package_button_border_radius',
			[
				'label'      => __('Border Radius', 'turio-core'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);


		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_button_active',
			[
				'label' => __('Hover', 'turio-core'),
			]
		);

		$this->add_control(
			'button_active_color',
			[
				'label' => __('Color', 'turio-core'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a:hover' => 'color: {{VALUE}};',

				],
			]
		);

		$this->add_control(
			'button_active_bg_color',
			[
				'label' => __('Background Color', 'turio-core'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a:hover' => 'background-color: {{VALUE}};',
				],
			]
		);


		$this->add_control(
			'button_active_border_color',
			[
				'label' => __('Border Color', 'turio-core'),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a:hover' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'turio-core'),
				'name' => 'turio_package_button_active_typography',
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a:hover',

			]
		);

		$this->add_responsive_control(
			'turio_package_button_active_border_radius',
			[
				'label'      => __('Border Radius', 'turio-core'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%'],
				'selectors'  => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .book-btn a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);


		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
		// End Package Button Style

		// Start Package Price Style
		$this->start_controls_section(
			'turio_package_price',
			[
				'label' => esc_html__('Price', 'turio-core'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'turio_package_price_style_color',
			[
				'label'  => esc_html__('Color', 'turio-core'),
				'type'   => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .p-card-info h6' => 'color : {{VALUE}};',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'turio-core'),
				'name' => 'turio_package_price_style_typography',
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-body .p-card-info h6',

			]
		);
		$this->end_controls_section();
		// End Package Price Style
		// Start Price Type Style
		$this->start_controls_section(
			'turio_package_price_type',
			[
				'label'   => esc_html__('Price Type'),
				'tab'     => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'turio_package_price_type_style',
			[
				'label'   => esc_html__('Color', 'turio-core'),
				'type'    => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming-tour-area .package-card-body .p-card-info span' => 'color : {{VALUE}}',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'label' => esc_html__('Typography', 'turio-core'),
				'name' => 'turio_package_price_type_style_typography',
				'selector' => '{{WRAPPER}} .upcoming-tour-area .package-card-body .p-card-info span',

			]
		);
		$this->end_controls_section();
		// End Price Type Style

		// Start  Navigation Icon Style
		$this->start_controls_section(
			'turio_upcoming_package_navigation_icon_style',
			[
				'label'  		=> esc_html__('Navigation (Prev/Next)','turio-core'),
				'tab'    		=> Controls_Manager::TAB_STYLE,
				'condition'		=> [
					'turio_upcoming_package_navigation_icon_switcher' => 'yes'
				]
			]
		);
        $this->add_control(
            'turio_upcoming_package_navigation_icon_style_color',
            [
                'label'     	=> esc_html__('Icon Color', 'turio-core'),
                'type'      	=> Controls_Manager::COLOR,
                'selectors' 	=> [
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-prev4' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-next4' => 'color: {{VALUE}};',
                  

                ],
            ]
        );
        
        $this->add_control(
            'turio_upcoming_package_navigation_icon_bg_style_color',
            [
                'label'     	=> esc_html__('Background Color', 'turio-core'),
                'type'      	=> Controls_Manager::COLOR,
                'selectors' 	=> [
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-prev4' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-next4' => 'background: {{VALUE}};',

                ],
            ]
        );

        $this->add_control(
            'turio_upcoming_package_navigation_icon_style_hover_color',
            [
                'label'     	=> esc_html__('Icon Color (Hover)', 'turio-core'),
                'type'      	=> Controls_Manager::COLOR,
                'selectors' 	=> [
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-prev4:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-next4:hover' => 'color: {{VALUE}};',
					
                ],
            ]
        );
        
        $this->add_control(
            'turio_upcoming_package_navigation_icon_style_bg_hover_color',
            [
                'label'     	=> esc_html__('Background Color (Hover)', 'turio-core'),
                'type'      	=> Controls_Manager::COLOR,
                'selectors' 	=> [
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-prev4::before' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .upcoming-tour-area .slider-arrows .testi-next4::before' => 'background: {{VALUE}};',
                ],
            ]
        );
       

		$this->end_controls_section();

         //All Offer Button Style Start
         $this->start_controls_section(
            'turio_upcoming_package_all_offer_btn_section',
            [
                'label' => esc_html__('All Offer Button', 'turio-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
                
            ]
        );
       
        $this->add_control(
            'turio_upcoming_package_all_offer_btn_color',
            [
                'label'     => esc_html__('Color', 'turio-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .button-outlined-primary' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'turio_upcoming_package_all_offer_btn_hover_color',
            [
                'label'     => esc_html__('Hover Color', 'turio-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .button-outlined-primary:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label'    => esc_html__('Typography', 'turio-core'),
                'name'     => 'turio_upcoming_package_all_offer_btn_typography',
                'selector' => '{{WRAPPER}} .button-outlined-primary',

            ]
        );
        $this->add_control(
            'turio_upcoming_package_all_offer_btn_background_color',
            [
                'label'     => esc_html__('Background Color', 'turio-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .button-outlined-primary' => 'background: {{VALUE}}',
                ],
            ]
        );
       
        $this->add_control(
            'turio_upcoming_package_all_offer_btn_background_hover_color',
            [
                'label'     => esc_html__('Hover Background Color', 'turio-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .button-outlined-primary:hover' => 'background: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'turio_upcoming_package_all_offer_btn_border_color',
				'label' => esc_html__( 'Border', 'turio-core' ),
				'selector' => '{{WRAPPER}} .button-outlined-primary',
			]
		);

       
        $this->add_responsive_control(
            'turio_upcoming_package_all_offer_btn_padding',
            [
                'label'      => __('Padding', 'turio-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .button-outlined-primary' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    
                ],
            ]
        );
        $this->add_responsive_control(
            'turio_upcoming_package_all_offer_btn_margin',
            [
                'label'      => __('Margin', 'turio-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .button-outlined-primary' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    
                ],
            ]
        );
        
       
        $this->end_controls_section();
	}
	protected function render()
	{

		$settings = $this->get_settings_for_display();
?>
        <?php if (is_admin()): ?>
            <script>
               var testimonialSliderOne = new Swiper('.upcoming-tour', {
                slidesPerView: 1,
                speed: 1000,
                spaceBetween: 20,
                loop: true,
                roundLengths: true,
                autoplay: {
                delay: 15000
                },
                navigation: {
                nextEl: '.testi-next4',
                prevEl: '.testi-prev4',
                },
                breakpoints: {
                480:{
                    slidesPerView: 1
                },
                576:{
                    slidesPerView: 2
                },
                992:{ 
                    slidesPerView: 2
                },
                1200:{
                    slidesPerView: 3
                },
                1400:{
                    slidesPerView: 3
                },
                
                }
            }); 
            </script>
        <?php endif ?>
            
        <div class="upcoming-tour-area pt-110 pb-110 chain">
            <div class="container">
                <div class="row d-flex justify-content-center align-items-center">
                    <div class="col-lg-5 d-flex justify-content-lg-start justify-content-center">
                        <div class="section-head-theta text-lg-start text-center">
                            <?php if( !empty( $settings['turio_upcoming_package_heading_title'] ) ) : ?>
                                <h2><?php echo esc_html( $settings['turio_upcoming_package_heading_title'] ) ?></h2>
                            <?php endif ?>
                            <?php if( !empty( $settings['turio_upcoming_package_heading_description'] ) ) : ?>
                                <p><?php echo wp_kses( $settings['turio_upcoming_package_heading_description'],wp_kses_allowed_html('post') )?></p>
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="col-lg-7 d-flex justify-content-lg-end justify-content-center">
                        <?php if ( 'yes' === $settings['turio_upcoming_package_navigation_icon_switcher'] ): ?>
                        <div class="slider-arrows text-center d-lg-flex flex-row justify-content-center d-none gap-5">
                            <div class="testi-prev4" tabindex="0" role="button" aria-label="Previous slide"><i class="bi bi-arrow-left"></i></div>
                            <div class="testi-next4" tabindex="0" role="button" aria-label="Next slide"><i class="bi bi-arrow-right"></i></div>
                        </div>
                        <?php endif ?>
                    </div>
                </div>
                <div class="row align-items-center justify-content-center fadeffect">
                    <div class="col-lg-12">
                        <div class="swiper upcoming-tour">
                            <div class="swiper-wrapper">
                                <?php
                                    $args = array(
                                        'post_type'      => 'turio-package',
                                        'orderby'        => $settings['turio_package_order_by'],
                                        'order'          => $settings['turio_package_order'],
                                        'post_status'    => 'publish',
                                        'post__in' 		 => $settings['turio_packages'],
                                        'posts_per_page' => $settings['turio_package_post_per_page'],
                                    );

                                $packageQuery = new \WP_Query($args);

                                if ($packageQuery->have_posts()) :
                                    $num = 0;
                                    while ($packageQuery->have_posts()) :
                                    $num++;
                                        $packageQuery->the_post();
                                        $package_info = get_post_meta(get_the_ID(), 'turio_turio_package_info_options', true);
                                ?>
                                <div class="swiper-slide">
                                    <div class="package-card-<?php echo $settings['turio_upcoming_package_duration_style_select']=='style_one' ? 'beta' : 'delta' ;?> wow animate fadeInUp" data-wow-duration="1500ms" data-wow-delay="<?php echo ($num+1)*2 ?>00ms">
                                        <div class="package-thumb">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php if (has_post_thumbnail()) : ?>
                                                    <?php the_post_thumbnail(); ?>
                                                <?php endif; ?>
                                            </a>
                                            <?php if (!empty($settings['turio_upcoming_package_duration_switcher']) && $settings['turio_upcoming_package_duration_switcher'] == 'yes'): ?>
                                                <p class="card-lavel">
                                                    <?php if (!empty($settings['turio_upcoming_package_duration_icon_switcher']) && $settings['turio_upcoming_package_duration_icon_switcher'] == 'yes'): ?>
                                                        <i class="bi bi-clock"></i> 
                                                    <?php endif ?> 
                                                    <?php if (!empty($package_info['tp_duration'])): ?>
                                                        <span><?php esc_html_e($package_info['tp_duration'],'turio-core'); ?></span>
                                                    <?php endif ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="package-card-body">
                                            <?php if (!empty(get_the_title())): ?>
                                                <h3 class="p-card-title">
                                                    <a href="<?php the_permalink(); ?>"> 
                                                    <?php echo esc_html__(substr(get_the_title(),'0','55'),'turio-core'); ?>
                                                    </a>
                                                </h3>
                                            <?php endif; ?>
                                            <div class="p-card-bottom">
												<?php if (!empty($settings['turio_upcoming_package_button_text'])): ?>
													<div class="book-btn">
														<a href="<?php the_permalink(); ?>">
														
															<?php esc_html_e($settings['turio_upcoming_package_button_text'],'turio-core'); ?>
														
														<?php if (!empty($settings['turio_button_icon_switch']) && $settings['turio_button_icon_switch'] == 'yes'): ?>
															<i class='bx bxs-right-arrow-alt'></i>
														<?php endif ?>
														</a>
													</div>
												<?php endif ?>
                                                <div class="p-card-info">
													<?php if (!empty($package_info['tp_range_price'])) : ?>
														<span><?php esc_html_e($package_info['tp_range_price'], 'turio-core'); ?></span>
													<?php endif ?>
													<h6>
														<?php
															if( function_exists('turio_get_package_price')) {
																turio_get_package_price();
															}
														?>
														<?php if (!empty($package_info['tp_price_type'])) : ?>
															<span><?php esc_html_e($package_info['tp_price_type'], 'turio-core'); ?></span>
														<?php endif ?>
													</h6>
												</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                endif;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row text-center d-flex justify-content-center">
                    <div class="col-md-4">
                         <?php if( !empty( $settings['turio_upcoming_package_all_offer_button_text'] ) ) : ?>
                            <a href="<?php echo esc_url($settings['turio_upcoming_package_all_offer_button_link']['url']) ?>" class="button-outlined-primary upcoming-btn mt-50">
                                <?php echo esc_html($settings['turio_upcoming_package_all_offer_button_text']) ?>
                            </a>
                         <?php endif ?>
                    </div>
                </div>
            </div>
        </div>



<?php
	}
}

Plugin::instance()->widgets_manager->register(new Turio_Upcoming_Tour_Package());
