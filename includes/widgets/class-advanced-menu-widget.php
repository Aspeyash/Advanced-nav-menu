<?php
/**
 * Advanced Menu Widget for Elementor.
 *
 * @package AdvancedMenuWidget
 */

namespace AMW\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Advanced_Menu_Widget
 *
 * Renders any registered WordPress nav menu with full Elementor styling controls.
 * All layout-relevant controls (layout direction, alignment, sizing, colors, dividers)
 * are responsive and can be set independently per Desktop / Tablet / Mobile (Portrait).
 */
class Advanced_Menu_Widget extends Widget_Base {

	/**
	 * Widget machine name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'advanced_menu_widget';
	}

	/**
	 * Widget title shown in the editor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Advanced Menu', 'advanced-menu-widget' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-nav-menu';
	}

	/**
	 * Categories the widget is grouped under.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'advanced-menu-widget', 'general' );
	}

	/**
	 * Editor search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'menu', 'nav', 'navigation', 'wp menu', 'horizontal', 'vertical', 'responsive' );
	}

	/**
	 * Stylesheets this widget depends on.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'amw-advanced-menu' );
	}

	/**
	 * Get all registered WP nav menus as id => name pairs.
	 *
	 * @return array
	 */
	private function get_available_menus() {
		$menus   = wp_get_nav_menus();
		$options = array( '0' => esc_html__( '— Select a Menu —', 'advanced-menu-widget' ) );

		if ( empty( $menus ) || is_wp_error( $menus ) ) {
			return $options;
		}

		foreach ( $menus as $menu ) {
			$options[ $menu->slug ] = $menu->name;
		}

		return $options;
	}

	/**
	 * Register all controls (content + style).
	 */
	protected function register_controls() {
		$this->register_content_controls();
		$this->register_wrapper_style_controls();
		$this->register_item_style_controls();
		$this->register_submenu_style_controls();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT TAB
	 * ------------------------------------------------------------------- */

	/**
	 * Content tab — Menu Settings.
	 */
	protected function register_content_controls() {
		$this->start_controls_section(
			'section_menu_settings',
			array(
				'label' => esc_html__( 'Menu Settings', 'advanced-menu-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'menu',
			array(
				'label'       => esc_html__( 'Select Menu', 'advanced-menu-widget' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $this->get_available_menus(),
				'default'     => '0',
				'description' => esc_html__( 'Choose a menu created in Appearance → Menus.', 'advanced-menu-widget' ),
			)
		);

		// Responsive layout — pick Horizontal or Vertical per device.
		// selectors_dictionary maps the chosen value to a CSS bundle that:
		//   - sets flex-direction on the menu
		//   - exposes CSS vars used by submenu positioning + divider direction
		$this->add_responsive_control(
			'layout',
			array(
				'label'                => esc_html__( 'Layout', 'advanced-menu-widget' ),
				'type'                 => Controls_Manager::CHOOSE,
				'options'              => array(
					'horizontal' => array(
						'title' => esc_html__( 'Horizontal', 'advanced-menu-widget' ),
						'icon'  => 'eicon-ellipsis-h',
					),
					'vertical'   => array(
						'title' => esc_html__( 'Vertical', 'advanced-menu-widget' ),
						'icon'  => 'eicon-ellipsis-v',
					),
				),
				'default'              => 'horizontal',
				'tablet_default'       => 'horizontal',
				'mobile_default'       => 'vertical',
				'toggle'               => false,
				'description'          => esc_html__( 'Choose layout per device. You can use horizontal on desktop and switch to vertical on mobile.', 'advanced-menu-widget' ),
				'selectors_dictionary' => array(
					'horizontal' => 'flex-direction: row; --amw-submenu-top: 100%; --amw-submenu-left: 0; --amw-divr: 1; --amw-divb: 0;',
					'vertical'   => 'flex-direction: column; --amw-submenu-top: 0; --amw-submenu-left: 100%; --amw-divr: 0; --amw-divb: 1;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .amw-nav .amw-menu' => '{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'enable_horizontal_scroll',
			array(
				'label'        => esc_html__( 'Enable Horizontal Scroll', 'advanced-menu-widget' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'advanced-menu-widget' ),
				'label_off'    => esc_html__( 'No', 'advanced-menu-widget' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Keep items in a single row and scroll horizontally instead of wrapping. Best paired with horizontal layout.', 'advanced-menu-widget' ),
				'prefix_class' => 'amw-scroll-',
			)
		);

		$this->add_control(
			'hide_scrollbar',
			array(
				'label'        => esc_html__( 'Hide Scrollbar', 'advanced-menu-widget' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'advanced-menu-widget' ),
				'label_off'    => esc_html__( 'No', 'advanced-menu-widget' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Hide the WebKit / Firefox scrollbar while scrolling still works.', 'advanced-menu-widget' ),
				'prefix_class' => 'amw-hide-sb-',
				'condition'    => array(
					'enable_horizontal_scroll' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE TAB — Menu Wrapper
	 * ------------------------------------------------------------------- */

	/**
	 * Style tab — wrapper-level controls.
	 */
	protected function register_wrapper_style_controls() {
		$this->start_controls_section(
			'section_style_wrapper',
			array(
				'label' => esc_html__( 'Menu Wrapper', 'advanced-menu-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'wrapper_width',
			array(
				'label'      => esc_html__( 'Width', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 2000 ),
					'%'  => array( 'min' => 0, 'max' => 100 ),
					'vw' => array( 'min' => 0, 'max' => 100 ),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_height',
			array(
				'label'      => esc_html__( 'Height', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh', 'auto' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 2000 ),
					'vh' => array( 'min' => 0, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_background',
			array(
				'label'     => esc_html__( 'Background Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_margin',
			array(
				'label'      => esc_html__( 'Margin', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'wrapper_border',
				'selector' => '{{WRAPPER}} .amw-nav',
			)
		);

		$this->add_responsive_control(
			'wrapper_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'wrapper_box_shadow',
				'selector' => '{{WRAPPER}} .amw-nav',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE TAB — Menu Items (Normal / Hover / Active)
	 * ------------------------------------------------------------------- */

	/**
	 * Style tab — per-item controls with state tabs.
	 */
	protected function register_item_style_controls() {
		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => esc_html__( 'Menu Items', 'advanced-menu-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// Items alignment — responsive, applies to top-level menu only.
		$this->add_responsive_control(
			'menu_items_alignment',
			array(
				'label'     => esc_html__( 'Items Alignment', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start'    => array(
						'title' => esc_html__( 'Start', 'advanced-menu-widget' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'        => array(
						'title' => esc_html__( 'Center', 'advanced-menu-widget' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'      => array(
						'title' => esc_html__( 'End', 'advanced-menu-widget' ),
						'icon'  => 'eicon-text-align-right',
					),
					'space-between' => array(
						'title' => esc_html__( 'Space Between', 'advanced-menu-widget' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'default'   => 'flex-start',
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'item_typography',
				'selector' => '{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a',
			)
		);

		$this->add_responsive_control(
			'item_width',
			array(
				'label'      => esc_html__( 'Item Width', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'auto' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 800 ),
					'%'  => array( 'min' => 0, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_height',
			array(
				'label'      => esc_html__( 'Item Height', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'auto' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 400 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a' => 'height: {{SIZE}}{{UNIT}}; display: flex; align-items: center;',
				),
			)
		);

		$this->add_responsive_control(
			'item_padding',
			array(
				'label'      => esc_html__( 'Item Padding', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_border_radius',
			array(
				'label'      => esc_html__( 'Item Border Radius', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'item_border',
				'label'    => esc_html__( 'Item Border', 'advanced-menu-widget' ),
				'selector' => '{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a',
			)
		);

		// State tabs: Normal / Hover / Active.
		$this->start_controls_tabs( 'item_state_tabs' );

		// --- Normal tab. ---
		$this->start_controls_tab(
			'item_tab_normal',
			array(
				'label' => esc_html__( 'Normal', 'advanced-menu-widget' ),
			)
		);

		$this->add_responsive_control(
			'item_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_background_color',
			array(
				'label'     => esc_html__( 'Background Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// --- Hover tab. ---
		$this->start_controls_tab(
			'item_tab_hover',
			array(
				'label' => esc_html__( 'Hover', 'advanced-menu-widget' ),
			)
		);

		$this->add_responsive_control(
			'item_text_color_hover',
			array(
				'label'     => esc_html__( 'Text Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a:hover, {{WRAPPER}} .amw-nav .amw-menu > .menu-item > a:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_background_color_hover',
			array(
				'label'     => esc_html__( 'Background Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item > a:hover, {{WRAPPER}} .amw-nav .amw-menu > .menu-item > a:focus' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		// --- Active tab. ---
		$this->start_controls_tab(
			'item_tab_active',
			array(
				'label' => esc_html__( 'Active', 'advanced-menu-widget' ),
			)
		);

		$this->add_responsive_control(
			'item_text_color_active',
			array(
				'label'     => esc_html__( 'Active Item Text Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .current-menu-item > a, {{WRAPPER}} .amw-nav .amw-menu > .current_page_item > a, {{WRAPPER}} .amw-nav .amw-menu > .current-menu-ancestor > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_background_color_active',
			array(
				'label'     => esc_html__( 'Active Item Background Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .current-menu-item > a, {{WRAPPER}} .amw-nav .amw-menu > .current_page_item > a, {{WRAPPER}} .amw-nav .amw-menu > .current-menu-ancestor > a' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		// Item divider toggle and styling. Direction auto-adapts based on responsive layout
		// via the --amw-divr / --amw-divb CSS variables set by the layout control.
		$this->add_control(
			'item_divider_heading',
			array(
				'label'     => esc_html__( 'Item Divider', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'show_item_divider',
			array(
				'label'        => esc_html__( 'Show Divider', 'advanced-menu-widget' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'advanced-menu-widget' ),
				'label_off'    => esc_html__( 'No', 'advanced-menu-widget' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Divider direction follows the layout per device automatically (vertical line for horizontal layouts, horizontal line for vertical layouts).', 'advanced-menu-widget' ),
			)
		);

		$this->add_control(
			'item_divider_style',
			array(
				'label'     => esc_html__( 'Divider Style', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'solid',
				'options'   => array(
					'solid'  => esc_html__( 'Solid', 'advanced-menu-widget' ),
					'dashed' => esc_html__( 'Dashed', 'advanced-menu-widget' ),
					'dotted' => esc_html__( 'Dotted', 'advanced-menu-widget' ),
					'double' => esc_html__( 'Double', 'advanced-menu-widget' ),
				),
				'condition' => array(
					'show_item_divider' => 'yes',
				),
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item:not(:last-child)' => 'border-right-style: {{VALUE}}; border-bottom-style: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_divider_color',
			array(
				'label'     => esc_html__( 'Divider Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e0e0e0',
				'condition' => array(
					'show_item_divider' => 'yes',
				),
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item:not(:last-child)' => 'border-right-color: {{VALUE}}; border-bottom-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_divider_size',
			array(
				'label'      => esc_html__( 'Divider Size', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 20 ),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1,
				),
				'condition'  => array(
					'show_item_divider' => 'yes',
				),
				'selectors'  => array(
					// Multiplier vars (--amw-divr / --amw-divb) are set by the layout control;
					// this auto-zeros the wrong side per device without extra controls.
					'{{WRAPPER}} .amw-nav .amw-menu > .menu-item:not(:last-child)' => 'border-right-width: calc({{SIZE}}{{UNIT}} * var(--amw-divr, 0)); border-bottom-width: calc({{SIZE}}{{UNIT}} * var(--amw-divb, 0));',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE TAB — Submenu / Dropdown
	 * ------------------------------------------------------------------- */

	/**
	 * Style tab — submenu controls.
	 */
	protected function register_submenu_style_controls() {
		$this->start_controls_section(
			'section_style_submenu',
			array(
				'label' => esc_html__( 'Submenu / Dropdown', 'advanced-menu-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'submenu_background_color',
			array(
				'label'     => esc_html__( 'Submenu Background Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .sub-menu' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'submenu_item_text_color',
			array(
				'label'     => esc_html__( 'Submenu Item Text Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .sub-menu .menu-item > a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'submenu_item_text_color_hover',
			array(
				'label'     => esc_html__( 'Submenu Item Hover Color', 'advanced-menu-widget' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .amw-nav .sub-menu .menu-item > a:hover, {{WRAPPER}} .amw-nav .sub-menu .menu-item > a:focus' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'submenu_item_padding',
			array(
				'label'      => esc_html__( 'Submenu Item Padding', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav .sub-menu .menu-item > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'submenu_border_radius',
			array(
				'label'      => esc_html__( 'Submenu Border Radius', 'advanced-menu-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .amw-nav .sub-menu' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'submenu_box_shadow',
				'selector' => '{{WRAPPER}} .amw-nav .sub-menu',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * RENDER
	 * ------------------------------------------------------------------- */

	/**
	 * Render widget output on the front-end (and editor preview).
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$menu_slug = ! empty( $settings['menu'] ) ? $settings['menu'] : '0';

		if ( '0' === $menu_slug || empty( $menu_slug ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="amw-empty-state">' . esc_html__( 'Please select a menu from the widget settings.', 'advanced-menu-widget' ) . '</div>';
			}
			return;
		}

		// Verify the menu still exists.
		$menu_object = wp_get_nav_menu_object( $menu_slug );
		if ( ! $menu_object ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="amw-empty-state">' . esc_html__( 'The selected menu no longer exists.', 'advanced-menu-widget' ) . '</div>';
			}
			return;
		}

		$h_scroll_on = ( 'yes' === ( $settings['enable_horizontal_scroll'] ?? '' ) );

		$this->add_render_attribute(
			'nav',
			array(
				'class'      => array( 'amw-nav' ),
				'aria-label' => esc_attr__( 'Primary Navigation', 'advanced-menu-widget' ),
			)
		);

		$wp_nav_args = array(
			'menu'        => $menu_slug,
			'container'   => false,
			'menu_class'  => 'amw-menu menu',
			'fallback_cb' => '__return_empty_string',
			'echo'        => false,
		);

		$menu_markup = wp_nav_menu( $wp_nav_args );

		if ( empty( $menu_markup ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="amw-empty-state">' . esc_html__( 'Selected menu has no items.', 'advanced-menu-widget' ) . '</div>';
			}
			return;
		}

		echo '<nav ' . $this->get_render_attribute_string( 'nav' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( $h_scroll_on ) {
			echo '<div class="amw-scroll-wrapper">';
		}

		// wp_nav_menu output is sanitized by WordPress.
		echo $menu_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( $h_scroll_on ) {
			echo '</div>';
		}

		echo '</nav>';
	}
}
