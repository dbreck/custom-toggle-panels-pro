<?php
/**
 * RankMath Integration Admin Interface
 *
 * Handles the admin settings page for RankMath FAQ schema management
 *
 * @package CustomTogglePanelsPro
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * RankMath Admin Class
 */
class Custom_Toggle_RankMath_Admin {

    /**
     * Instance of this class
     *
     * @var Custom_Toggle_RankMath_Admin
     */
    private static $instance = null;

    /**
     * Integration class instance
     *
     * @var Custom_Toggle_RankMath_Integration
     */
    private $integration;

    /**
     * Get instance
     *
     * @return Custom_Toggle_RankMath_Admin
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->integration = Custom_Toggle_RankMath_Integration::get_instance();

        // Only initialize if RankMath is active
        if ( ! $this->integration->is_rankmath_active() ) {
            add_action( 'admin_notices', array( $this, 'rankmath_not_active_notice' ) );
            return;
        }

        $this->init_hooks();
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Add settings page
        add_action( 'admin_menu', array( $this, 'add_settings_page' ) );

        // Add meta box to toggle set edit screen
        add_action( 'add_meta_boxes', array( $this, 'add_schema_meta_box' ) );

        // Register settings
        add_action( 'admin_init', array( $this, 'register_settings' ) );

        // AJAX handlers
        add_action( 'wp_ajax_custom_toggle_create_schema', array( $this, 'ajax_create_schema' ) );
        add_action( 'wp_ajax_custom_toggle_update_schema', array( $this, 'ajax_update_schema' ) );
        add_action( 'wp_ajax_custom_toggle_delete_schema', array( $this, 'ajax_delete_schema' ) );
        add_action( 'wp_ajax_custom_toggle_bulk_generate', array( $this, 'ajax_bulk_generate' ) );

        // Enqueue admin scripts
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
    }

    /**
     * Show notice when RankMath Pro is not active
     */
    public function rankmath_not_active_notice() {
        $screen = get_current_screen();
        if ( ! $screen || ! in_array( $screen->id, array( 'toggle_panel_set', 'edit-toggle_panel_set', 'toggle-panel-sets_page_custom-toggle-rankmath' ) ) ) {
            return;
        }

        ?>
        <div class="notice notice-warning">
            <p>
                <strong><?php _e( 'RankMath Pro Required', 'custom-toggle-panels-pro' ); ?></strong><br>
                <?php _e( 'The FAQ Schema integration requires RankMath Pro to be installed and activated. Schema templates will not be available without it.', 'custom-toggle-panels-pro' ); ?>
            </p>
        </div>
        <?php
    }

    /**
     * Add settings page
     */
    public function add_settings_page() {
        add_submenu_page(
            'edit.php?post_type=toggle_panel_set',
            __( 'RankMath Integration', 'custom-toggle-panels-pro' ),
            __( 'RankMath Integration', 'custom-toggle-panels-pro' ),
            'manage_options',
            'custom-toggle-rankmath',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Register settings
     */
    public function register_settings() {
        register_setting(
            'custom_toggle_rankmath_settings',
            Custom_Toggle_RankMath_Integration::AUTO_MAINTAIN_OPTION,
            array(
                'type'              => 'boolean',
                'sanitize_callback' => 'rest_sanitize_boolean',
                'default'           => false,
            )
        );
    }

    /**
     * Render settings page
     */
    public function render_settings_page() {
        // Check permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'You do not have sufficient permissions to access this page.', 'custom-toggle-panels-pro' ) );
        }

        // Get all toggle sets with schema status
        $toggle_sets = $this->integration->get_all_toggle_sets_with_schema_status();
        $auto_maintain = $this->integration->is_auto_maintain_enabled();

        // Include the view
        require_once plugin_dir_path( __FILE__ ) . 'views/rankmath-settings.php';
    }

    /**
     * Add schema meta box to toggle set edit screen
     */
    public function add_schema_meta_box() {
        add_meta_box(
            'custom_toggle_schema_meta_box',
            __( 'FAQ Schema Template', 'custom-toggle-panels-pro' ),
            array( $this, 'render_schema_meta_box' ),
            'toggle_panel_set',
            'side',
            'default'
        );
    }

    /**
     * Render schema meta box
     *
     * @param WP_Post $post Current post object
     */
    public function render_schema_meta_box( $post ) {
        $template_id = $this->integration->get_schema_template_id( $post->ID );
        $has_template = (bool) $template_id;
        $is_out_of_sync = $has_template && $this->integration->is_schema_out_of_sync( $post->ID );
        $last_synced = get_post_meta( $post->ID, '_schema_last_synced', true );

        wp_nonce_field( 'custom_toggle_schema_meta_box', 'custom_toggle_schema_nonce' );

        ?>
        <div class="custom-toggle-schema-meta-box">
            <?php if ( $has_template ) : ?>
                <div class="schema-status">
                    <p>
                        <span class="dashicons dashicons-yes-alt" style="color: #46b450;"></span>
                        <strong><?php _e( 'Schema Template Active', 'custom-toggle-panels-pro' ); ?></strong>
                    </p>

                    <?php if ( $is_out_of_sync ) : ?>
                        <p class="description" style="color: #f0ad4e;">
                            <span class="dashicons dashicons-warning"></span>
                            <?php _e( 'Out of sync - update needed', 'custom-toggle-panels-pro' ); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ( $last_synced ) : ?>
                        <p class="description">
                            <?php
                            printf(
                                __( 'Last synced: %s', 'custom-toggle-panels-pro' ),
                                date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $last_synced )
                            );
                            ?>
                        </p>
                    <?php endif; ?>
                </div>

                <p>
                    <a href="<?php echo esc_url( admin_url( 'post.php?post=' . $template_id . '&action=edit' ) ); ?>" class="button button-secondary" target="_blank">
                        <?php _e( 'Edit in RankMath', 'custom-toggle-panels-pro' ); ?>
                        <span class="dashicons dashicons-external" style="margin-top: 3px;"></span>
                    </a>
                </p>

                <p>
                    <button type="button" class="button button-primary custom-toggle-update-schema" data-post-id="<?php echo esc_attr( $post->ID ); ?>">
                        <?php _e( 'Update Schema', 'custom-toggle-panels-pro' ); ?>
                    </button>
                </p>

                <p>
                    <button type="button" class="button button-link-delete custom-toggle-delete-schema" data-post-id="<?php echo esc_attr( $post->ID ); ?>" style="color: #b32d2e;">
                        <?php _e( 'Delete Schema Template', 'custom-toggle-panels-pro' ); ?>
                    </button>
                </p>

            <?php else : ?>
                <div class="schema-status">
                    <p class="description">
                        <span class="dashicons dashicons-info"></span>
                        <?php _e( 'No FAQ schema template exists for this toggle set.', 'custom-toggle-panels-pro' ); ?>
                    </p>
                </div>

                <p>
                    <button type="button" class="button button-primary custom-toggle-create-schema" data-post-id="<?php echo esc_attr( $post->ID ); ?>">
                        <?php _e( 'Generate Schema Template', 'custom-toggle-panels-pro' ); ?>
                    </button>
                </p>
            <?php endif; ?>

            <hr>

            <p class="description">
                <?php _e( 'FAQ schemas help search engines understand your Q&A content.', 'custom-toggle-panels-pro' ); ?>
            </p>
        </div>

        <style>
            .custom-toggle-schema-meta-box .schema-status {
                padding: 10px;
                background: #f6f7f7;
                border-radius: 3px;
                margin-bottom: 15px;
            }
            .custom-toggle-schema-meta-box .dashicons {
                vertical-align: middle;
            }
        </style>
        <?php
    }

    /**
     * Enqueue admin scripts and styles
     *
     * @param string $hook Current admin page hook
     */
    public function enqueue_admin_scripts( $hook ) {
        // Only load on our pages
        if ( ! in_array( $hook, array( 'toggle-panel-sets_page_custom-toggle-rankmath', 'post.php', 'post-new.php' ) ) ) {
            return;
        }

        $screen = get_current_screen();
        if ( $screen && $screen->post_type !== 'toggle_panel_set' && $hook !== 'toggle-panel-sets_page_custom-toggle-rankmath' ) {
            return;
        }

        // Enqueue JavaScript
        wp_enqueue_script(
            'custom-toggle-rankmath-admin',
            plugin_dir_url( __FILE__ ) . '../assets/js/rankmath-admin.js',
            array( 'jquery' ),
            '1.0.0',
            true
        );

        // Localize script
        wp_localize_script(
            'custom-toggle-rankmath-admin',
            'customToggleRankMath',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'custom_toggle_rankmath_nonce' ),
                'strings'  => array(
                    'creating'        => __( 'Creating schema template...', 'custom-toggle-panels-pro' ),
                    'updating'        => __( 'Updating schema template...', 'custom-toggle-panels-pro' ),
                    'deleting'        => __( 'Deleting schema template...', 'custom-toggle-panels-pro' ),
                    'generating_bulk' => __( 'Generating schema templates...', 'custom-toggle-panels-pro' ),
                    'confirm_delete'  => __( 'Are you sure you want to delete this schema template? This cannot be undone.', 'custom-toggle-panels-pro' ),
                    'error'           => __( 'An error occurred. Please try again.', 'custom-toggle-panels-pro' ),
                    'success'         => __( 'Operation completed successfully.', 'custom-toggle-panels-pro' ),
                ),
            )
        );

        // Enqueue CSS
        wp_enqueue_style(
            'custom-toggle-rankmath-admin',
            plugin_dir_url( __FILE__ ) . '../assets/css/rankmath-admin.css',
            array(),
            '1.0.0'
        );
    }

    /**
     * AJAX: Create schema template
     */
    public function ajax_create_schema() {
        // Verify nonce
        check_ajax_referer( 'custom_toggle_rankmath_nonce', 'nonce' );

        // Check permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'custom-toggle-panels-pro' ) ) );
        }

        // Get post ID
        $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
        if ( ! $post_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid post ID.', 'custom-toggle-panels-pro' ) ) );
        }

        // Create schema
        $result = $this->integration->create_schema_template( $post_id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        }

        wp_send_json_success( array(
            'message'     => __( 'FAQ schema template created successfully!', 'custom-toggle-panels-pro' ),
            'template_id' => $result,
            'edit_url'    => admin_url( 'post.php?post=' . $result . '&action=edit' ),
        ) );
    }

    /**
     * AJAX: Update schema template
     */
    public function ajax_update_schema() {
        // Verify nonce
        check_ajax_referer( 'custom_toggle_rankmath_nonce', 'nonce' );

        // Check permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'custom-toggle-panels-pro' ) ) );
        }

        // Get post ID
        $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
        if ( ! $post_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid post ID.', 'custom-toggle-panels-pro' ) ) );
        }

        // Get template ID
        $template_id = $this->integration->get_schema_template_id( $post_id );
        if ( ! $template_id ) {
            wp_send_json_error( array( 'message' => __( 'No schema template found.', 'custom-toggle-panels-pro' ) ) );
        }

        // Update schema
        $result = $this->integration->update_schema_template( $template_id, $post_id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        }

        wp_send_json_success( array(
            'message' => __( 'FAQ schema template updated successfully!', 'custom-toggle-panels-pro' ),
        ) );
    }

    /**
     * AJAX: Delete schema template
     */
    public function ajax_delete_schema() {
        // Verify nonce
        check_ajax_referer( 'custom_toggle_rankmath_nonce', 'nonce' );

        // Check permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'custom-toggle-panels-pro' ) ) );
        }

        // Get post ID
        $post_id = isset( $_POST['post_id'] ) ? intval( $_POST['post_id'] ) : 0;
        if ( ! $post_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid post ID.', 'custom-toggle-panels-pro' ) ) );
        }

        // Get template ID
        $template_id = $this->integration->get_schema_template_id( $post_id );
        if ( ! $template_id ) {
            wp_send_json_error( array( 'message' => __( 'No schema template found.', 'custom-toggle-panels-pro' ) ) );
        }

        // Delete schema
        $result = $this->integration->delete_schema_template( $template_id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( array( 'message' => $result->get_error_message() ) );
        }

        wp_send_json_success( array(
            'message' => __( 'FAQ schema template deleted successfully!', 'custom-toggle-panels-pro' ),
        ) );
    }

    /**
     * AJAX: Bulk generate schemas
     */
    public function ajax_bulk_generate() {
        // Verify nonce
        check_ajax_referer( 'custom_toggle_rankmath_nonce', 'nonce' );

        // Check permissions
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'Insufficient permissions.', 'custom-toggle-panels-pro' ) ) );
        }

        // Get all toggle sets without schemas
        $toggle_sets = $this->integration->get_all_toggle_sets_with_schema_status();
        $created = 0;
        $errors = array();

        foreach ( $toggle_sets as $toggle_set ) {
            // Skip if already has template or not published
            if ( $toggle_set['has_template'] || $toggle_set['status'] !== 'publish' ) {
                continue;
            }

            $result = $this->integration->create_schema_template( $toggle_set['id'] );

            if ( is_wp_error( $result ) ) {
                $errors[] = sprintf(
                    __( '%s: %s', 'custom-toggle-panels-pro' ),
                    $toggle_set['title'],
                    $result->get_error_message()
                );
            } else {
                $created++;
            }
        }

        $message = sprintf(
            _n(
                '%d schema template created.',
                '%d schema templates created.',
                $created,
                'custom-toggle-panels-pro'
            ),
            $created
        );

        if ( ! empty( $errors ) ) {
            $message .= ' ' . __( 'Some errors occurred:', 'custom-toggle-panels-pro' ) . ' ' . implode( ', ', $errors );
        }

        wp_send_json_success( array(
            'message' => $message,
            'created' => $created,
            'errors'  => $errors,
        ) );
    }
}

// Initialize
Custom_Toggle_RankMath_Admin::get_instance();
