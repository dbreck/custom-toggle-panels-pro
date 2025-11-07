<?php
/**
 * Handle shortcodes for the plugin.
 */
class Custom_Toggle_Panels_Pro_Shortcodes {

    /**
     * Initialize the class and set its properties.
     */
    public function __construct() {
    }

    /**
     * Initialize hooks.
     */
    public function init() {
        add_shortcode( 'custom_toggle', array( $this, 'toggle_panel_shortcode' ) );
    }

    /**
     * Shortcode callback for toggle panels.
     */
    public function toggle_panel_shortcode( $atts ) {
        $atts = shortcode_atts(
            array(
                'id' => 0,
                'set' => '', // Allow lookup by post slug as well
            ),
            $atts,
            'custom_toggle'
        );
        
        $post_id = 0;
        
        // Get post by ID
        if ( ! empty( $atts['id'] ) && is_numeric( $atts['id'] ) ) {
            $post_id = intval( $atts['id'] );
        }
        
        // Get post by slug if ID not provided
        if ( empty( $post_id ) && ! empty( $atts['set'] ) ) {
            $post = get_page_by_path( $atts['set'], OBJECT, 'toggle_panel_set' );
            if ( $post ) {
                $post_id = $post->ID;
            }
        }
        
        // Return empty if no valid post found
        if ( empty( $post_id ) ) {
            return '<p>' . __( 'Toggle panel set not found.', 'custom-toggle-panels-pro' ) . '</p>';
        }
        
        // Get panel settings
        $settings = get_post_meta( $post_id, '_toggle_settings', true );
        if ( empty( $settings ) || ! is_array( $settings ) ) {
            $settings = array(
                'theme_color' => '#f26d3e',
                'is_accordion' => true,
                'default_open' => 'first'
            );
        }
        
        // Get toggle items
        $toggle_items = get_post_meta( $post_id, '_toggle_items', true );
        if ( empty( $toggle_items ) || ! is_array( $toggle_items ) ) {
            return '<p>' . __( 'No toggle items found.', 'custom-toggle-panels-pro' ) . '</p>';
        }
        
        // Start output
        $output = '<div class="custom-toggle-container" data-accordion="' . ( $settings['is_accordion'] ? 'true' : 'false' ) . '" data-default-open="' . esc_attr( $settings['default_open'] ) . '">';
        
        // Process each toggle item
        $count = 0;
        foreach ( $toggle_items as $item ) {
            $count++;
            $item_class = '';
            
            // Simply determine if this item should be open by default and set the arrow accordingly
            if (($settings['default_open'] === 'first' && $count === 1) || $settings['default_open'] === 'all') {
                $item_class = ' active';
                $icon = '▲'; // UP arrow for open state
            } else {
                $icon = '▼'; // DOWN arrow for closed state
            }
            
            $output .= '<div class="custom-toggle-item">';
            $output .= '<div class="custom-toggle-header">';
            // Keep label in DOM for backwards compat but hidden via CSS. Use <p> tag per design.
            $output .= '<p class="service-number" style="color: ' . esc_attr( $settings['theme_color'] ) . ';">' . esc_html( $item['label'] ) . '</p>';
            // Title as <p> with sizing handled in CSS
            $output .= '<p class="service-title" style="color: ' . esc_attr( $settings['theme_color'] ) . ';">' . 'Q: ' . esc_html( $item['title'] ) . '</p>';
            // Icon is now drawn with CSS (plus/minus) – no text content
            $output .= '<div class="toggle-icon" style="color: ' . esc_attr( $settings['theme_color'] ) . ';"></div>';
            $output .= '</div>';
            $output .= '<div class="custom-toggle-content' . $item_class . '">' . wpautop( $item['content'] ) . '</div>';
            $output .= '</div>';
        }
        
        $output .= '</div>';
        
        return $output;
    }
}
