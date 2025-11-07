<?php
/**
 * Register custom post types for the plugin.
 */
class Custom_Toggle_Panels_Pro_Post_Types {

    /**
     * Initialize the class and set its properties.
     */
    public function __construct() {
    }

    /**
     * Initialize hooks.
     */
    public function init() {
        add_action( 'init', array( $this, 'register_post_types' ) );
    }

    /**
     * Register the custom post type.
     */
    public function register_post_types() {
        $labels = array(
            'name'                  => _x( 'Toggle Panel Sets', 'Post Type General Name', 'custom-toggle-panels-pro' ),
            'singular_name'         => _x( 'Toggle Panel Set', 'Post Type Singular Name', 'custom-toggle-panels-pro' ),
            'menu_name'             => __( 'Toggle Panels', 'custom-toggle-panels-pro' ),
            'name_admin_bar'        => __( 'Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'archives'              => __( 'Toggle Panel Set Archives', 'custom-toggle-panels-pro' ),
            'attributes'            => __( 'Toggle Panel Set Attributes', 'custom-toggle-panels-pro' ),
            'parent_item_colon'     => __( 'Parent Toggle Panel Set:', 'custom-toggle-panels-pro' ),
            'all_items'             => __( 'All Toggle Panel Sets', 'custom-toggle-panels-pro' ),
            'add_new_item'          => __( 'Add New Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'add_new'               => __( 'Add New', 'custom-toggle-panels-pro' ),
            'new_item'              => __( 'New Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'edit_item'             => __( 'Edit Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'update_item'           => __( 'Update Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'view_item'             => __( 'View Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'view_items'            => __( 'View Toggle Panel Sets', 'custom-toggle-panels-pro' ),
            'search_items'          => __( 'Search Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'not_found'             => __( 'Not found', 'custom-toggle-panels-pro' ),
            'not_found_in_trash'    => __( 'Not found in Trash', 'custom-toggle-panels-pro' ),
            'featured_image'        => __( 'Featured Image', 'custom-toggle-panels-pro' ),
            'set_featured_image'    => __( 'Set featured image', 'custom-toggle-panels-pro' ),
            'remove_featured_image' => __( 'Remove featured image', 'custom-toggle-panels-pro' ),
            'use_featured_image'    => __( 'Use as featured image', 'custom-toggle-panels-pro' ),
            'insert_into_item'      => __( 'Insert into toggle panel set', 'custom-toggle-panels-pro' ),
            'uploaded_to_this_item' => __( 'Uploaded to this toggle panel set', 'custom-toggle-panels-pro' ),
            'items_list'            => __( 'Toggle Panel Sets list', 'custom-toggle-panels-pro' ),
            'items_list_navigation' => __( 'Toggle Panel Sets list navigation', 'custom-toggle-panels-pro' ),
            'filter_items_list'     => __( 'Filter toggle panel sets list', 'custom-toggle-panels-pro' ),
        );
        
        $args = array(
            'label'                 => __( 'Toggle Panel Set', 'custom-toggle-panels-pro' ),
            'description'           => __( 'Custom toggle panels with accordions', 'custom-toggle-panels-pro' ),
            'labels'                => $labels,
            'supports'              => array( 'title' ),
            'hierarchical'          => false,
            'public'                => false,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 20,
            'menu_icon'             => 'dashicons-editor-justify',
            'show_in_admin_bar'     => false,
            'show_in_nav_menus'     => false,
            'can_export'            => true,
            'has_archive'           => false,
            'exclude_from_search'   => true,
            'publicly_queryable'    => false,
            'capability_type'       => 'page',
            'show_in_rest'          => false,
        );
        
        register_post_type( 'toggle_panel_set', $args );
    }
}
