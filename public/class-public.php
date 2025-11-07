<?php

/**
 * The public-facing functionality of the plugin.
 */
class Custom_Toggle_Panels_Pro_Public
{

    /**
     * Initialize the class and set its properties.
     */
    public function __construct() {}

    /**
     * Initialize hooks.
     */
    public function init()
    {
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Enqueue scripts and styles for the public side.
     */
    public function enqueue_scripts()
    {
        // Only enqueue if there's a toggle panel on the page
        global $post;
        $has_shortcode = false;

        if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'custom_toggle')) {
            $has_shortcode = true;
        }

        if ($has_shortcode) {
            // Enqueue CSS
            wp_enqueue_style(
                'custom-toggle-panels-pro',
                CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_URL . 'public/css/toggle-styles.css',
                array(),
                CUSTOM_TOGGLE_PANELS_PRO_VERSION,
                'all'
            );

            // Check if GSAP is already loaded (by theme or other plugins)
            if (
                !wp_script_is('gsap', 'enqueued') &&
                !wp_script_is('gsap-core', 'enqueued') &&
                !wp_script_is('yte-gsap-core', 'enqueued')
            ) {
                // Enqueue GSAP only if not already loaded
                wp_enqueue_script(
                    'gsap',
                    'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js',
                    array(),
                    '3.12.2',
                    true
                );
            }

            // Determine GSAP dependency
            $gsap_dependency = 'jquery';
            if (wp_script_is('yte-gsap-core', 'enqueued')) {
                $gsap_dependency = array('jquery', 'yte-gsap-core');
            } elseif (wp_script_is('gsap-core', 'enqueued')) {
                $gsap_dependency = array('jquery', 'gsap-core');
            } elseif (wp_script_is('gsap', 'enqueued')) {
                $gsap_dependency = array('jquery', 'gsap');
            }

            // Enqueue JS
            wp_enqueue_script(
                'custom-toggle-panels-pro',
                CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_URL . 'public/js/toggle-script.js',
                $gsap_dependency,
                CUSTOM_TOGGLE_PANELS_PRO_VERSION,
                true
            );
        }
    }
}
