<?php
/**
 * RankMath Integration Settings Page
 *
 * @package CustomTogglePanelsPro
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap custom-toggle-rankmath-settings">
    <h1><?php _e( 'RankMath FAQ Schema Integration', 'custom-toggle-panels-pro' ); ?></h1>

    <p class="description">
        <?php _e( 'Manage FAQ schema templates for your toggle panel sets. Each toggle set can have its own schema template that appears in RankMath.', 'custom-toggle-panels-pro' ); ?>
    </p>

    <hr class="wp-header-end">

    <!-- Global Settings -->
    <div class="custom-toggle-settings-card">
        <h2><?php _e( 'Global Settings', 'custom-toggle-panels-pro' ); ?></h2>

        <form method="post" action="options.php">
            <?php settings_fields( 'custom_toggle_rankmath_settings' ); ?>

            <table class="form-table">
                <tr>
                    <th scope="row">
                        <?php _e( 'Auto-Maintain Schemas', 'custom-toggle-panels-pro' ); ?>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" name="<?php echo esc_attr( Custom_Toggle_RankMath_Integration::AUTO_MAINTAIN_OPTION ); ?>" value="1" <?php checked( $auto_maintain, true ); ?>>
                            <?php _e( 'Automatically update schema templates when toggle items change', 'custom-toggle-panels-pro' ); ?>
                        </label>
                        <p class="description">
                            <?php _e( 'When enabled, schema templates will be updated automatically whenever you save a toggle panel set with changes.', 'custom-toggle-panels-pro' ); ?>
                        </p>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>

    <!-- Bulk Actions -->
    <div class="custom-toggle-settings-card">
        <h2><?php _e( 'Bulk Actions', 'custom-toggle-panels-pro' ); ?></h2>

        <p>
            <button type="button" class="button button-primary custom-toggle-bulk-generate" data-action="generate">
                <?php _e( 'Generate All Missing Schemas', 'custom-toggle-panels-pro' ); ?>
            </button>
            <span class="description">
                <?php _e( 'Create schema templates for all published toggle sets that don\'t have one yet.', 'custom-toggle-panels-pro' ); ?>
            </span>
        </p>
    </div>

    <!-- Toggle Sets List -->
    <div class="custom-toggle-settings-card">
        <h2><?php _e( 'Toggle Panel Sets', 'custom-toggle-panels-pro' ); ?></h2>

        <?php if ( empty( $toggle_sets ) ) : ?>
            <p><?php _e( 'No toggle panel sets found.', 'custom-toggle-panels-pro' ); ?></p>
        <?php else : ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th scope="col" class="column-title"><?php _e( 'Toggle Set', 'custom-toggle-panels-pro' ); ?></th>
                        <th scope="col" class="column-status"><?php _e( 'Status', 'custom-toggle-panels-pro' ); ?></th>
                        <th scope="col" class="column-schema"><?php _e( 'Schema Status', 'custom-toggle-panels-pro' ); ?></th>
                        <th scope="col" class="column-sync"><?php _e( 'Last Synced', 'custom-toggle-panels-pro' ); ?></th>
                        <th scope="col" class="column-actions"><?php _e( 'Actions', 'custom-toggle-panels-pro' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $toggle_sets as $toggle_set ) : ?>
                        <tr data-toggle-id="<?php echo esc_attr( $toggle_set['id'] ); ?>">
                            <td class="column-title">
                                <strong>
                                    <a href="<?php echo esc_url( admin_url( 'post.php?post=' . $toggle_set['id'] . '&action=edit' ) ); ?>">
                                        <?php echo esc_html( $toggle_set['title'] ); ?>
                                    </a>
                                </strong>
                            </td>
                            <td class="column-status">
                                <?php
                                $status_labels = array(
                                    'publish' => __( 'Published', 'custom-toggle-panels-pro' ),
                                    'draft'   => __( 'Draft', 'custom-toggle-panels-pro' ),
                                    'pending' => __( 'Pending', 'custom-toggle-panels-pro' ),
                                    'private' => __( 'Private', 'custom-toggle-panels-pro' ),
                                );
                                echo esc_html( isset( $status_labels[ $toggle_set['status'] ] ) ? $status_labels[ $toggle_set['status'] ] : $toggle_set['status'] );
                                ?>
                            </td>
                            <td class="column-schema schema-status-cell">
                                <?php if ( $toggle_set['has_template'] ) : ?>
                                    <?php if ( $toggle_set['is_out_of_sync'] ) : ?>
                                        <span class="schema-status-badge status-warning">
                                            <span class="dashicons dashicons-warning"></span>
                                            <?php _e( 'Out of Sync', 'custom-toggle-panels-pro' ); ?>
                                        </span>
                                    <?php else : ?>
                                        <span class="schema-status-badge status-success">
                                            <span class="dashicons dashicons-yes-alt"></span>
                                            <?php _e( 'Active', 'custom-toggle-panels-pro' ); ?>
                                        </span>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <span class="schema-status-badge status-inactive">
                                        <span class="dashicons dashicons-minus"></span>
                                        <?php _e( 'No Schema', 'custom-toggle-panels-pro' ); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="column-sync">
                                <?php echo esc_html( $toggle_set['last_synced'] ? $toggle_set['last_synced'] : '—' ); ?>
                            </td>
                            <td class="column-actions">
                                <?php if ( $toggle_set['has_template'] ) : ?>
                                    <a href="<?php echo esc_url( admin_url( 'post.php?post=' . $toggle_set['template_id'] . '&action=edit' ) ); ?>" class="button button-small" target="_blank">
                                        <?php _e( 'Edit in RankMath', 'custom-toggle-panels-pro' ); ?>
                                    </a>
                                    <button type="button" class="button button-small custom-toggle-update-schema" data-post-id="<?php echo esc_attr( $toggle_set['id'] ); ?>">
                                        <?php _e( 'Update', 'custom-toggle-panels-pro' ); ?>
                                    </button>
                                    <button type="button" class="button button-small button-link-delete custom-toggle-delete-schema" data-post-id="<?php echo esc_attr( $toggle_set['id'] ); ?>">
                                        <?php _e( 'Delete', 'custom-toggle-panels-pro' ); ?>
                                    </button>
                                <?php else : ?>
                                    <?php if ( $toggle_set['status'] === 'publish' ) : ?>
                                        <button type="button" class="button button-small button-primary custom-toggle-create-schema" data-post-id="<?php echo esc_attr( $toggle_set['id'] ); ?>">
                                            <?php _e( 'Generate Schema', 'custom-toggle-panels-pro' ); ?>
                                        </button>
                                    <?php else : ?>
                                        <span class="description"><?php _e( 'Publish to generate', 'custom-toggle-panels-pro' ); ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <!-- Info Box -->
    <div class="custom-toggle-info-box">
        <h3><?php _e( 'About FAQ Schema', 'custom-toggle-panels-pro' ); ?></h3>
        <p>
            <?php _e( 'FAQ schema helps search engines understand your Q&A content and may result in rich snippets in search results.', 'custom-toggle-panels-pro' ); ?>
        </p>
        <ul>
            <li><?php _e( 'Each toggle set creates a separate schema template in RankMath', 'custom-toggle-panels-pro' ); ?></li>
            <li><?php _e( 'Configure display conditions in RankMath to control where each schema appears', 'custom-toggle-panels-pro' ); ?></li>
            <li><?php _e( 'Schema templates are fully editable in RankMath after creation', 'custom-toggle-panels-pro' ); ?></li>
            <li><?php _e( 'Question prefixes (Q:) and answer prefixes (A:) are automatically removed', 'custom-toggle-panels-pro' ); ?></li>
        </ul>
        <p>
            <a href="https://developers.google.com/search/docs/appearance/structured-data/faqpage" target="_blank" class="button button-secondary">
                <?php _e( 'Learn More About FAQ Schema', 'custom-toggle-panels-pro' ); ?>
                <span class="dashicons dashicons-external" style="margin-top: 3px;"></span>
            </a>
        </p>
    </div>
</div>

<style>
    .custom-toggle-rankmath-settings {
        max-width: 1200px;
    }

    .custom-toggle-settings-card {
        background: #fff;
        border: 1px solid #ccd0d4;
        border-radius: 4px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0 1px 1px rgba(0,0,0,.04);
    }

    .custom-toggle-settings-card h2 {
        margin-top: 0;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e5e5;
    }

    .custom-toggle-info-box {
        background: #f6f7f7;
        border-left: 4px solid #0073aa;
        padding: 20px;
        margin: 20px 0;
    }

    .custom-toggle-info-box h3 {
        margin-top: 0;
    }

    .custom-toggle-info-box ul {
        margin-left: 20px;
    }

    .schema-status-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }

    .schema-status-badge .dashicons {
        width: 16px;
        height: 16px;
        font-size: 16px;
        vertical-align: middle;
        margin-right: 2px;
    }

    .schema-status-badge.status-success {
        background: #d4edda;
        color: #155724;
    }

    .schema-status-badge.status-warning {
        background: #fff3cd;
        color: #856404;
    }

    .schema-status-badge.status-inactive {
        background: #e2e4e7;
        color: #555;
    }

    .wp-list-table .column-title {
        width: 30%;
    }

    .wp-list-table .column-status {
        width: 10%;
    }

    .wp-list-table .column-schema {
        width: 15%;
    }

    .wp-list-table .column-sync {
        width: 20%;
    }

    .wp-list-table .column-actions {
        width: 25%;
    }

    .button.button-small {
        height: 26px;
        line-height: 24px;
        padding: 0 8px;
        font-size: 12px;
    }
</style>
