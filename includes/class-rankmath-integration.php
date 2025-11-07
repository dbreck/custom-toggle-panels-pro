<?php
/**
 * RankMath FAQ Schema Integration
 *
 * Handles creation and maintenance of RankMath FAQ schema templates
 * from toggle panel Q&A pairs.
 *
 * @package CustomTogglePanelsPro
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * RankMath Integration Class
 */
class Custom_Toggle_RankMath_Integration {

    /**
     * Instance of this class
     *
     * @var Custom_Toggle_RankMath_Integration
     */
    private static $instance = null;

    /**
     * Option name for auto-maintain setting
     *
     * @var string
     */
    const AUTO_MAINTAIN_OPTION = 'custom_toggle_auto_maintain_schemas';

    /**
     * Get instance
     *
     * @return Custom_Toggle_RankMath_Integration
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
        // Only initialize if RankMath is active
        if ( ! $this->is_rankmath_active() ) {
            return;
        }

        $this->init_hooks();
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Auto-maintenance hooks (only if enabled)
        if ( $this->is_auto_maintain_enabled() ) {
            add_action( 'save_post_toggle_panel_set', array( $this, 'auto_update_schema' ), 10, 3 );
            add_action( 'before_delete_post', array( $this, 'auto_delete_schema' ) );
        }
    }

    /**
     * Check if RankMath Pro is active
     *
     * @return bool
     */
    public function is_rankmath_active() {
        // Check if RankMath free version is active
        if ( ! class_exists( 'RankMath' ) ) {
            return false;
        }

        // Check for Pro version - try multiple methods
        // Method 1: Check for RankMathPro class
        if ( class_exists( 'RankMathPro' ) ) {
            return true;
        }

        // Method 2: Check for Pro constant (may not be defined yet on early hooks)
        if ( defined( 'RANK_MATH_PRO_VERSION' ) ) {
            return true;
        }

        // Method 3: Check if Pro plugin file exists and is active
        if ( ! function_exists( 'is_plugin_active' ) ) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }
        if ( is_plugin_active( 'seo-by-rank-math-pro/rank-math-pro.php' ) ) {
            return true;
        }

        return false;
    }

    /**
     * Check if auto-maintain is enabled
     *
     * @return bool
     */
    public function is_auto_maintain_enabled() {
        return (bool) get_option( self::AUTO_MAINTAIN_OPTION, false );
    }

    /**
     * Get all toggle FAQs formatted for schema
     *
     * @param int $post_id Toggle panel set post ID
     * @return array Array of formatted FAQ items
     */
    public function get_toggle_faqs( $post_id ) {
        $toggle_items = get_post_meta( $post_id, '_toggle_items', true );

        if ( empty( $toggle_items ) || ! is_array( $toggle_items ) ) {
            return array();
        }

        $faqs = array();

        foreach ( $toggle_items as $item ) {
            // Skip items without required fields
            if ( empty( $item['title'] ) || empty( $item['content'] ) ) {
                continue;
            }

            $question = $this->clean_question_text( $item['title'] );
            $answer = $this->clean_answer_text( $item['content'] );

            // Skip if cleaning resulted in empty strings
            if ( empty( $question ) || empty( $answer ) ) {
                continue;
            }

            $faqs[] = array(
                '@type'          => 'Question',
                'name'           => $question,
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text'  => $answer,
                ),
            );
        }

        return $faqs;
    }

    /**
     * Clean question text for schema
     *
     * Removes "Q: " prefix and strips tags
     *
     * @param string $text Raw question text
     * @return string Cleaned text
     */
    private function clean_question_text( $text ) {
        // Remove "Q: " prefix (case insensitive)
        $text = preg_replace( '/^Q:\s*/i', '', $text );

        // Strip all HTML tags - questions should be plain text
        $text = wp_strip_all_tags( $text );

        // Decode HTML entities
        $text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );

        // Normalize whitespace
        $text = preg_replace( '/\s+/', ' ', $text );

        return trim( $text );
    }

    /**
     * Clean answer text for schema
     *
     * Removes "A: " or "A:&nbsp;" prefix and preserves basic HTML
     *
     * @param string $text Raw answer text
     * @return string Cleaned text with basic HTML
     */
    private function clean_answer_text( $text ) {
        // Remove "A: " or "A:&nbsp;" prefix (case insensitive)
        $text = preg_replace( '/^A:(&nbsp;|\s)*/i', '', $text );

        // Preserve basic HTML tags that are useful for schema
        $allowed_tags = array(
            'p'      => array(),
            'br'     => array(),
            'strong' => array(),
            'b'      => array(),
            'em'     => array(),
            'i'      => array(),
            'ul'     => array(),
            'ol'     => array(),
            'li'     => array(),
            'a'      => array(
                'href'   => array(),
                'title'  => array(),
                'target' => array(),
            ),
        );

        $text = wp_kses( $text, $allowed_tags );

        // Normalize whitespace
        $text = preg_replace( '/\s+/', ' ', $text );

        return trim( $text );
    }

    /**
     * Create RankMath FAQ schema template
     *
     * @param int $toggle_set_id Toggle panel set post ID
     * @return int|WP_Error Schema template post ID on success, WP_Error on failure
     */
    public function create_schema_template( $toggle_set_id ) {
        // Validate toggle set exists
        $toggle_set = get_post( $toggle_set_id );
        if ( ! $toggle_set || $toggle_set->post_type !== 'toggle_panel_set' ) {
            return new WP_Error( 'invalid_toggle_set', __( 'Invalid toggle panel set.', 'custom-toggle-panels-pro' ) );
        }

        // Check if schema already exists
        $existing_template_id = get_post_meta( $toggle_set_id, '_linked_schema_template_id', true );
        if ( $existing_template_id && get_post( $existing_template_id ) ) {
            return new WP_Error( 'schema_exists', __( 'Schema template already exists for this toggle set.', 'custom-toggle-panels-pro' ) );
        }

        // Get FAQs
        $faqs = $this->get_toggle_faqs( $toggle_set_id );
        if ( empty( $faqs ) ) {
            return new WP_Error( 'no_faqs', __( 'No valid Q&A pairs found in this toggle set.', 'custom-toggle-panels-pro' ) );
        }

        // Create schema template post
        $template_id = wp_insert_post( array(
            'post_type'   => 'rank_math_schema',
            'post_title'  => sprintf( __( 'FAQ Schema - %s', 'custom-toggle-panels-pro' ), $toggle_set->post_title ),
            'post_status' => 'publish',
        ) );

        if ( is_wp_error( $template_id ) ) {
            return $template_id;
        }

        // Build schema data
        $schema_data = array(
            '@type'      => 'FAQPage',
            'mainEntity' => $faqs,
            'metadata'   => array(
                'title'              => sprintf( __( 'FAQ - %s', 'custom-toggle-panels-pro' ), $toggle_set->post_title ),
                'type'               => 'template',
                'shortcode'          => uniqid( 's-' ),
                'isPrimary'          => false,
                'displayConditions'  => array(), // Empty = manual configuration in RankMath
            ),
        );

        // Save schema data as post meta
        add_post_meta( $template_id, 'rank_math_schema_FAQPage', $schema_data );

        // Create linking meta fields
        update_post_meta( $toggle_set_id, '_linked_schema_template_id', $template_id );
        update_post_meta( $template_id, '_source_toggle_panel_id', $toggle_set_id );
        update_post_meta( $template_id, '_generated_by', 'custom-toggle-panels-pro' );

        // Update sync tracking
        $this->update_sync_tracking( $toggle_set_id );

        return $template_id;
    }

    /**
     * Update existing RankMath schema template
     *
     * @param int $template_id Schema template post ID
     * @param int $toggle_set_id Toggle panel set post ID
     * @return bool|WP_Error True on success, WP_Error on failure
     */
    public function update_schema_template( $template_id, $toggle_set_id ) {
        // Validate schema template exists
        $template = get_post( $template_id );
        if ( ! $template || $template->post_type !== 'rank_math_schema' ) {
            return new WP_Error( 'invalid_template', __( 'Invalid schema template.', 'custom-toggle-panels-pro' ) );
        }

        // Validate toggle set exists
        $toggle_set = get_post( $toggle_set_id );
        if ( ! $toggle_set || $toggle_set->post_type !== 'toggle_panel_set' ) {
            return new WP_Error( 'invalid_toggle_set', __( 'Invalid toggle panel set.', 'custom-toggle-panels-pro' ) );
        }

        // Get FAQs
        $faqs = $this->get_toggle_faqs( $toggle_set_id );
        if ( empty( $faqs ) ) {
            return new WP_Error( 'no_faqs', __( 'No valid Q&A pairs found in this toggle set.', 'custom-toggle-panels-pro' ) );
        }

        // Get existing schema data to preserve metadata
        $existing_schema = get_post_meta( $template_id, 'rank_math_schema_FAQPage', true );

        // Build updated schema data
        $schema_data = array(
            '@type'      => 'FAQPage',
            'mainEntity' => $faqs,
            'metadata'   => isset( $existing_schema['metadata'] ) ? $existing_schema['metadata'] : array(
                'title'              => sprintf( __( 'FAQ - %s', 'custom-toggle-panels-pro' ), $toggle_set->post_title ),
                'type'               => 'template',
                'shortcode'          => uniqid( 's-' ),
                'isPrimary'          => false,
                'displayConditions'  => array(),
            ),
        );

        // Update title in metadata
        $schema_data['metadata']['title'] = sprintf( __( 'FAQ - %s', 'custom-toggle-panels-pro' ), $toggle_set->post_title );

        // Update post title if needed
        if ( $template->post_title !== sprintf( __( 'FAQ Schema - %s', 'custom-toggle-panels-pro' ), $toggle_set->post_title ) ) {
            wp_update_post( array(
                'ID'         => $template_id,
                'post_title' => sprintf( __( 'FAQ Schema - %s', 'custom-toggle-panels-pro' ), $toggle_set->post_title ),
            ) );
        }

        // Update schema data
        update_post_meta( $template_id, 'rank_math_schema_FAQPage', $schema_data );

        // Update sync tracking
        $this->update_sync_tracking( $toggle_set_id );

        return true;
    }

    /**
     * Delete RankMath schema template
     *
     * @param int $template_id Schema template post ID
     * @return bool|WP_Error True on success, WP_Error on failure
     */
    public function delete_schema_template( $template_id ) {
        // Get linked toggle set ID
        $toggle_set_id = get_post_meta( $template_id, '_source_toggle_panel_id', true );

        // Delete the schema template post
        $result = wp_delete_post( $template_id, true );

        if ( ! $result ) {
            return new WP_Error( 'delete_failed', __( 'Failed to delete schema template.', 'custom-toggle-panels-pro' ) );
        }

        // Clean up linking meta on toggle set
        if ( $toggle_set_id ) {
            delete_post_meta( $toggle_set_id, '_linked_schema_template_id' );
            delete_post_meta( $toggle_set_id, '_schema_content_hash' );
            delete_post_meta( $toggle_set_id, '_schema_last_synced' );
        }

        return true;
    }

    /**
     * Update sync tracking meta fields
     *
     * @param int $toggle_set_id Toggle panel set post ID
     */
    private function update_sync_tracking( $toggle_set_id ) {
        $toggle_items = get_post_meta( $toggle_set_id, '_toggle_items', true );
        $content_hash = md5( serialize( $toggle_items ) );

        update_post_meta( $toggle_set_id, '_schema_content_hash', $content_hash );
        update_post_meta( $toggle_set_id, '_schema_last_synced', current_time( 'timestamp' ) );
    }

    /**
     * Check if schema template is out of sync
     *
     * @param int $toggle_set_id Toggle panel set post ID
     * @return bool True if out of sync
     */
    public function is_schema_out_of_sync( $toggle_set_id ) {
        $template_id = get_post_meta( $toggle_set_id, '_linked_schema_template_id', true );
        if ( ! $template_id || ! get_post( $template_id ) ) {
            return false; // No template exists
        }

        $toggle_items = get_post_meta( $toggle_set_id, '_toggle_items', true );
        $current_hash = md5( serialize( $toggle_items ) );
        $stored_hash = get_post_meta( $toggle_set_id, '_schema_content_hash', true );

        return $current_hash !== $stored_hash;
    }

    /**
     * Get schema template ID for toggle set
     *
     * @param int $toggle_set_id Toggle panel set post ID
     * @return int|false Template ID or false if not exists
     */
    public function get_schema_template_id( $toggle_set_id ) {
        $template_id = get_post_meta( $toggle_set_id, '_linked_schema_template_id', true );

        if ( ! $template_id ) {
            return false;
        }

        // Verify template still exists
        $template = get_post( $template_id );
        if ( ! $template || $template->post_type !== 'rank_math_schema' ) {
            // Clean up orphaned meta
            delete_post_meta( $toggle_set_id, '_linked_schema_template_id' );
            return false;
        }

        return (int) $template_id;
    }

    /**
     * Auto-update schema when toggle set is saved
     *
     * @param int     $post_id Post ID
     * @param WP_Post $post    Post object
     * @param bool    $update  Whether this is an update
     */
    public function auto_update_schema( $post_id, $post, $update ) {
        // Skip autosaves and revisions
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( wp_is_post_revision( $post_id ) ) {
            return;
        }

        // Only process published posts
        if ( $post->post_status !== 'publish' ) {
            return;
        }

        // Check if schema template exists
        $template_id = $this->get_schema_template_id( $post_id );
        if ( ! $template_id ) {
            return; // No template to update
        }

        // Check if content actually changed
        if ( ! $this->is_schema_out_of_sync( $post_id ) ) {
            return; // No changes needed
        }

        // Update the schema template
        $result = $this->update_schema_template( $template_id, $post_id );

        if ( ! is_wp_error( $result ) ) {
            // Add admin notice
            add_action( 'admin_notices', function() use ( $post ) {
                printf(
                    '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
                    sprintf(
                        __( 'FAQ schema template automatically updated for "%s".', 'custom-toggle-panels-pro' ),
                        esc_html( $post->post_title )
                    )
                );
            } );
        }
    }

    /**
     * Auto-delete schema when toggle set is deleted
     *
     * @param int $post_id Post ID being deleted
     */
    public function auto_delete_schema( $post_id ) {
        $post = get_post( $post_id );

        // Only process toggle panel sets
        if ( ! $post || $post->post_type !== 'toggle_panel_set' ) {
            return;
        }

        // Check if schema template exists
        $template_id = $this->get_schema_template_id( $post_id );
        if ( ! $template_id ) {
            return; // No template to delete
        }

        // Delete the schema template
        $this->delete_schema_template( $template_id );
    }

    /**
     * Get all toggle panel sets with their schema status
     *
     * @return array Array of toggle sets with schema info
     */
    public function get_all_toggle_sets_with_schema_status() {
        $toggle_sets = get_posts( array(
            'post_type'      => 'toggle_panel_set',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        ) );

        $results = array();

        foreach ( $toggle_sets as $toggle_set ) {
            $template_id = $this->get_schema_template_id( $toggle_set->ID );
            $has_template = (bool) $template_id;
            $is_out_of_sync = $has_template && $this->is_schema_out_of_sync( $toggle_set->ID );
            $last_synced = get_post_meta( $toggle_set->ID, '_schema_last_synced', true );

            $results[] = array(
                'id'             => $toggle_set->ID,
                'title'          => $toggle_set->post_title,
                'status'         => $toggle_set->post_status,
                'has_template'   => $has_template,
                'template_id'    => $template_id,
                'is_out_of_sync' => $is_out_of_sync,
                'last_synced'    => $last_synced ? date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $last_synced ) : '',
            );
        }

        return $results;
    }
}

// Initialize
Custom_Toggle_RankMath_Integration::get_instance();
