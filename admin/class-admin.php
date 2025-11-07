<?php
/**
 * The admin-specific functionality of the plugin.
 */
class Custom_Toggle_Panels_Pro_Admin {

    /**
     * Initialize the class and set its properties.
     */
    public function __construct() {
    }

    /**
     * Initialize hooks.
     */
    public function init() {
        // Add meta boxes
        add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
        
        // Save post meta
        add_action( 'save_post_toggle_panel_set', array( $this, 'save_meta_boxes' ) );
        
        // Enqueue scripts and styles
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
    }

    /**
     * Register the meta boxes for toggle panel sets.
     */
    public function add_meta_boxes() {
        add_meta_box(
            'toggle_panel_settings',
            __( 'Toggle Panel Settings', 'custom-toggle-panels-pro' ),
            array( $this, 'render_settings_meta_box' ),
            'toggle_panel_set',
            'normal',
            'high'
        );
        
        add_meta_box(
            'toggle_panel_items',
            __( 'Toggle Panel Items', 'custom-toggle-panels-pro' ),
            array( $this, 'render_items_meta_box' ),
            'toggle_panel_set',
            'normal',
            'default'
        );
        
        add_meta_box(
            'toggle_panel_shortcode',
            __( 'Shortcode', 'custom-toggle-panels-pro' ),
            array( $this, 'render_shortcode_meta_box' ),
            'toggle_panel_set',
            'side',
            'default'
        );
    }

    /**
     * Render the settings meta box.
     */
    public function render_settings_meta_box( $post ) {
        // Add nonce for security
        wp_nonce_field( 'toggle_panel_settings_nonce', 'toggle_panel_settings_nonce' );
        
        // Get saved settings
        $settings = get_post_meta( $post->ID, '_toggle_settings', true );
        if ( empty( $settings ) || ! is_array( $settings ) ) {
            $settings = array(
                'theme_color' => '#f26d3e',
                'is_accordion' => true,
                'default_open' => 'first'
            );
        }
        
        // Output settings fields
        ?>
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="theme_color"><?php _e( 'Theme Color', 'custom-toggle-panels-pro' ); ?></label>
                </th>
                <td>
                    <input type="color" id="theme_color" name="toggle_settings[theme_color]" value="<?php echo esc_attr( $settings['theme_color'] ); ?>" />
                    <p class="description"><?php _e( 'This color will be used for the left labels and toggle icons.', 'custom-toggle-panels-pro' ); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label><?php _e( 'Accordion Mode', 'custom-toggle-panels-pro' ); ?></label>
                </th>
                <td>
                    <fieldset>
                        <legend class="screen-reader-text"><?php _e( 'Accordion Mode', 'custom-toggle-panels-pro' ); ?></legend>
                        <label>
                            <input type="radio" name="toggle_settings[is_accordion]" value="1" <?php checked( $settings['is_accordion'], true ); ?> />
                            <?php _e( 'On (only one toggle open at a time)', 'custom-toggle-panels-pro' ); ?>
                        </label>
                        <br />
                        <label>
                            <input type="radio" name="toggle_settings[is_accordion]" value="0" <?php checked( $settings['is_accordion'], false ); ?> />
                            <?php _e( 'Off (multiple toggles can be open)', 'custom-toggle-panels-pro' ); ?>
                        </label>
                    </fieldset>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label><?php _e( 'Default State', 'custom-toggle-panels-pro' ); ?></label>
                </th>
                <td>
                    <fieldset>
                        <legend class="screen-reader-text"><?php _e( 'Default State', 'custom-toggle-panels-pro' ); ?></legend>
                        <label>
                            <input type="radio" name="toggle_settings[default_open]" value="first" <?php checked( $settings['default_open'], 'first' ); ?> />
                            <?php _e( 'First toggle open', 'custom-toggle-panels-pro' ); ?>
                        </label>
                        <br />
                        <label>
                            <input type="radio" name="toggle_settings[default_open]" value="all" <?php checked( $settings['default_open'], 'all' ); ?> />
                            <?php _e( 'All toggles open', 'custom-toggle-panels-pro' ); ?>
                        </label>
                        <br />
                        <label>
                            <input type="radio" name="toggle_settings[default_open]" value="none" <?php checked( $settings['default_open'], 'none' ); ?> />
                            <?php _e( 'All toggles closed', 'custom-toggle-panels-pro' ); ?>
                        </label>
                    </fieldset>
                </td>
            </tr>
        </table>
        <?php
    }

    /**
     * Render the items meta box.
     */
    public function render_items_meta_box( $post ) {
        // Get saved items
        $toggle_items = get_post_meta( $post->ID, '_toggle_items', true );
        if ( empty( $toggle_items ) || ! is_array( $toggle_items ) ) {
            $toggle_items = array(
                array(
                    'label' => 'SERVICE 1',
                    'title' => '',
                    'content' => '',
                    'order' => 1
                )
            );
        }
        
        // Output template
        ?>
        <div id="toggle-items-container">
            <?php foreach ( $toggle_items as $index => $item ) : ?>
                <div class="toggle-item" data-index="<?php echo esc_attr( $index ); ?>">
                    <div class="toggle-item-header">
                        <span class="toggle-item-handle dashicons dashicons-menu"></span>
                        <h3 class="toggle-item-title">
                            <?php echo ! empty( $item['title'] ) ? esc_html( $item['title'] ) : __( 'New Toggle Item', 'custom-toggle-panels-pro' ); ?>
                        </h3>
                        <button type="button" class="toggle-item-toggle button button-secondary">
                            <span class="dashicons dashicons-arrow-down"></span>
                        </button>
                    </div>
                    <div class="toggle-item-content">
                        <p>
                            <label for="toggle_item_label_<?php echo esc_attr( $index ); ?>">
                                <?php _e( 'Left Label (H3)', 'custom-toggle-panels-pro' ); ?>:
                            </label>
                            <input type="text" id="toggle_item_label_<?php echo esc_attr( $index ); ?>" 
                                  name="toggle_items[<?php echo esc_attr( $index ); ?>][label]" 
                                  value="<?php echo esc_attr( $item['label'] ); ?>" 
                                  class="widefat toggle-item-label" 
                                  placeholder="<?php esc_attr_e( 'e.g. SERVICE 1', 'custom-toggle-panels-pro' ); ?>" />
                        </p>
                        <p>
                            <label for="toggle_item_title_<?php echo esc_attr( $index ); ?>">
                                <?php _e( 'Header (H3)', 'custom-toggle-panels-pro' ); ?>:
                            </label>
                            <input type="text" id="toggle_item_title_<?php echo esc_attr( $index ); ?>" 
                                  name="toggle_items[<?php echo esc_attr( $index ); ?>][title]" 
                                  value="<?php echo esc_attr( $item['title'] ); ?>" 
                                  class="widefat toggle-item-title-input" 
                                  placeholder="<?php esc_attr_e( 'e.g. SELLER REPRESENTATION', 'custom-toggle-panels-pro' ); ?>" />
                        </p>
                        <p>
                            <label for="toggle_item_content_<?php echo esc_attr( $index ); ?>">
                                <?php _e( 'Content', 'custom-toggle-panels-pro' ); ?>:
                            </label>
                            <?php
                            $content = $item['content'];
                            $editor_id = 'toggle_item_content_' . $index;
                            $settings = array(
                                'textarea_name' => 'toggle_items[' . $index . '][content]',
                                'textarea_rows' => 5,
                                'teeny' => true,
                                'quicktags' => true,
                            );
                            wp_editor( $content, $editor_id, $settings );
                            ?>
                        </p>
                        <p class="toggle-item-actions">
                            <input type="hidden" name="toggle_items[<?php echo esc_attr( $index ); ?>][order]" 
                                  value="<?php echo esc_attr( $index ); ?>" 
                                  class="toggle-item-order" />
                            <button type="button" class="button button-secondary toggle-item-remove">
                                <?php _e( 'Remove', 'custom-toggle-panels-pro' ); ?>
                            </button>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <p>
            <button type="button" id="add-toggle-item" class="button button-primary">
                <?php _e( 'Add New Toggle Item', 'custom-toggle-panels-pro' ); ?>
            </button>
        </p>
        
        <!-- Template for new items -->
        <script type="text/template" id="toggle-item-template">
            <div class="toggle-item" data-index="{{index}}">
                <div class="toggle-item-header">
                    <span class="toggle-item-handle dashicons dashicons-menu"></span>
                    <h3 class="toggle-item-title">
                        <?php _e( 'New Toggle Item', 'custom-toggle-panels-pro' ); ?>
                    </h3>
                    <button type="button" class="toggle-item-toggle button button-secondary">
                        <span class="dashicons dashicons-arrow-down"></span>
                    </button>
                </div>
                <div class="toggle-item-content">
                    <p>
                        <label for="toggle_item_label_{{index}}">
                            <?php _e( 'Left Label (H3)', 'custom-toggle-panels-pro' ); ?>:
                        </label>
                        <input type="text" id="toggle_item_label_{{index}}" 
                              name="toggle_items[{{index}}][label]" 
                              value="SERVICE {{next_num}}" 
                              class="widefat toggle-item-label" 
                              placeholder="<?php esc_attr_e( 'e.g. SERVICE 1', 'custom-toggle-panels-pro' ); ?>" />
                    </p>
                    <p>
                        <label for="toggle_item_title_{{index}}">
                            <?php _e( 'Header (H3)', 'custom-toggle-panels-pro' ); ?>:
                        </label>
                        <input type="text" id="toggle_item_title_{{index}}" 
                              name="toggle_items[{{index}}][title]" 
                              value="" 
                              class="widefat toggle-item-title-input" 
                              placeholder="<?php esc_attr_e( 'e.g. SELLER REPRESENTATION', 'custom-toggle-panels-pro' ); ?>" />
                    </p>
                    <p>
                        <label for="toggle_item_content_{{index}}">
                            <?php _e( 'Content', 'custom-toggle-panels-pro' ); ?>:
                        </label>
                        <textarea id="toggle_item_content_{{index}}" 
                                 name="toggle_items[{{index}}][content]" 
                                 class="widefat toggle-item-content-input" 
                                 rows="5"></textarea>
                    </p>
                    <p class="toggle-item-actions">
                        <input type="hidden" name="toggle_items[{{index}}][order]" 
                              value="{{index}}" 
                              class="toggle-item-order" />
                        <button type="button" class="button button-secondary toggle-item-remove">
                            <?php _e( 'Remove', 'custom-toggle-panels-pro' ); ?>
                        </button>
                    </p>
                </div>
            </div>
        </script>
        <?php
    }

    /**
     * Render the shortcode meta box.
     */
    public function render_shortcode_meta_box( $post ) {
        ?>
        <p>
            <?php _e( 'Use the following shortcode to display this toggle panel set:', 'custom-toggle-panels-pro' ); ?>
        </p>
        <div class="shortcode-container">
            <code id="toggle-shortcode">[custom_toggle id="<?php echo esc_attr( $post->ID ); ?>"]</code>
            <button type="button" class="button button-secondary copy-shortcode" data-clipboard-target="#toggle-shortcode">
                <span class="dashicons dashicons-clipboard"></span>
                <?php _e( 'Copy', 'custom-toggle-panels-pro' ); ?>
            </button>
        </div>
        <?php if ( ! empty( $post->post_name ) ) : ?>
        <p>
            <?php _e( 'Alternative shortcode using the set name:', 'custom-toggle-panels-pro' ); ?>
        </p>
        <div class="shortcode-container">
            <code id="toggle-shortcode-alt">[custom_toggle set="<?php echo esc_attr( $post->post_name ); ?>"]</code>
            <button type="button" class="button button-secondary copy-shortcode" data-clipboard-target="#toggle-shortcode-alt">
                <span class="dashicons dashicons-clipboard"></span>
                <?php _e( 'Copy', 'custom-toggle-panels-pro' ); ?>
            </button>
        </div>
        <?php endif; ?>
        <?php
    }

    /**
     * Save the meta box data.
     */
    public function save_meta_boxes( $post_id ) {
        // Check if nonce is set
        if ( ! isset( $_POST['toggle_panel_settings_nonce'] ) ) {
            return;
        }
        
        // Verify nonce
        if ( ! wp_verify_nonce( $_POST['toggle_panel_settings_nonce'], 'toggle_panel_settings_nonce' ) ) {
            return;
        }
        
        // If this is an autosave, don't do anything
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        
        // Check the user's permissions
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
        
        // Save settings
        if ( isset( $_POST['toggle_settings'] ) && is_array( $_POST['toggle_settings'] ) ) {
            $settings = array();
            
            // Theme color
            $settings['theme_color'] = isset( $_POST['toggle_settings']['theme_color'] ) ? sanitize_text_field( $_POST['toggle_settings']['theme_color'] ) : '#f26d3e';
            
            // Accordion mode
            $settings['is_accordion'] = isset( $_POST['toggle_settings']['is_accordion'] ) && $_POST['toggle_settings']['is_accordion'] == '1' ? true : false;
            
            // Default state
            $settings['default_open'] = isset( $_POST['toggle_settings']['default_open'] ) ? sanitize_text_field( $_POST['toggle_settings']['default_open'] ) : 'first';
            
            update_post_meta( $post_id, '_toggle_settings', $settings );
        }
        
        // Save toggle items
        if ( isset( $_POST['toggle_items'] ) && is_array( $_POST['toggle_items'] ) ) {
            $toggle_items = array();
            
            foreach ( $_POST['toggle_items'] as $index => $item ) {
                $toggle_item = array();
                
                // Label
                $toggle_item['label'] = isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '';
                
                // Title
                $toggle_item['title'] = isset( $item['title'] ) ? sanitize_text_field( $item['title'] ) : '';
                
                // Content
                $toggle_item['content'] = isset( $item['content'] ) ? wp_kses_post( $item['content'] ) : '';
                
                // Order
                $toggle_item['order'] = isset( $item['order'] ) ? intval( $item['order'] ) : intval( $index );
                
                // Add to items array
                $toggle_items[] = $toggle_item;
            }
            
            // Sort items by order
            usort( $toggle_items, function( $a, $b ) {
                return $a['order'] - $b['order'];
            });
            
            update_post_meta( $post_id, '_toggle_items', $toggle_items );
        }
    }

    /**
     * Enqueue scripts and styles for the admin.
     */
    public function enqueue_scripts( $hook ) {
        // Only enqueue on toggle panel edit screen
        global $post;
        
        if ( ! ( $hook == 'post.php' || $hook == 'post-new.php' ) || ! is_object( $post ) || $post->post_type != 'toggle_panel_set' ) {
            return;
        }
        
        // Enqueue jQuery UI Sortable
        wp_enqueue_script( 'jquery-ui-sortable' );
        
        // Enqueue admin CSS
        wp_enqueue_style(
            'custom-toggle-panels-pro-admin',
            CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_URL . 'admin/css/admin-styles.css',
            array(),
            CUSTOM_TOGGLE_PANELS_PRO_VERSION,
            'all'
        );
        
        // Enqueue admin JS
        wp_enqueue_script(
            'custom-toggle-panels-pro-admin',
            CUSTOM_TOGGLE_PANELS_PRO_PLUGIN_URL . 'admin/js/toggle-panel-editor.js',
            array( 'jquery', 'jquery-ui-sortable' ),
            CUSTOM_TOGGLE_PANELS_PRO_VERSION,
            true
        );
        
        // Localize script
        wp_localize_script(
            'custom-toggle-panels-pro-admin',
            'togglePanelParams',
            array(
                'newItemTitle' => __( 'New Toggle Item', 'custom-toggle-panels-pro' ),
                'confirmRemove' => __( 'Are you sure you want to remove this toggle item?', 'custom-toggle-panels-pro' ),
            )
        );
    }
}
