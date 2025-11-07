/**
 * RankMath Integration Admin JavaScript
 *
 * Handles AJAX operations for schema management
 *
 * @package CustomTogglePanelsPro
 * @since 1.0.0
 */

(function($) {
    'use strict';

    const RankMathAdmin = {
        /**
         * Initialize
         */
        init: function() {
            this.bindEvents();
        },

        /**
         * Bind event listeners
         */
        bindEvents: function() {
            // Create schema
            $(document).on('click', '.custom-toggle-create-schema', this.createSchema.bind(this));

            // Update schema
            $(document).on('click', '.custom-toggle-update-schema', this.updateSchema.bind(this));

            // Delete schema
            $(document).on('click', '.custom-toggle-delete-schema', this.deleteSchema.bind(this));

            // Bulk generate
            $(document).on('click', '.custom-toggle-bulk-generate', this.bulkGenerate.bind(this));
        },

        /**
         * Create schema template
         */
        createSchema: function(e) {
            e.preventDefault();

            const $button = $(e.currentTarget);
            const postId = $button.data('post-id');

            if (!postId) {
                this.showNotice('error', customToggleRankMath.strings.error);
                return;
            }

            // Disable button
            $button.prop('disabled', true).text(customToggleRankMath.strings.creating);

            // Send AJAX request
            $.ajax({
                url: customToggleRankMath.ajax_url,
                type: 'POST',
                data: {
                    action: 'custom_toggle_create_schema',
                    nonce: customToggleRankMath.nonce,
                    post_id: postId
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotice('success', response.data.message);

                        // Reload page after short delay
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        this.showNotice('error', response.data.message || customToggleRankMath.strings.error);
                        $button.prop('disabled', false).text('Generate Schema Template');
                    }
                },
                error: (xhr, status, error) => {
                    console.error('AJAX Error:', error);
                    this.showNotice('error', customToggleRankMath.strings.error);
                    $button.prop('disabled', false).text('Generate Schema Template');
                }
            });
        },

        /**
         * Update schema template
         */
        updateSchema: function(e) {
            e.preventDefault();

            const $button = $(e.currentTarget);
            const postId = $button.data('post-id');
            const originalText = $button.text();

            if (!postId) {
                this.showNotice('error', customToggleRankMath.strings.error);
                return;
            }

            // Disable button
            $button.prop('disabled', true).text(customToggleRankMath.strings.updating);

            // Send AJAX request
            $.ajax({
                url: customToggleRankMath.ajax_url,
                type: 'POST',
                data: {
                    action: 'custom_toggle_update_schema',
                    nonce: customToggleRankMath.nonce,
                    post_id: postId
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotice('success', response.data.message);

                        // Update UI - remove "out of sync" badge
                        const $row = $button.closest('tr');
                        const $statusCell = $row.find('.schema-status-cell');

                        if ($statusCell.length) {
                            $statusCell.html(
                                '<span class="schema-status-badge status-success">' +
                                '<span class="dashicons dashicons-yes-alt"></span> Active</span>'
                            );
                        }

                        // Update "Last Synced" column
                        const $syncCell = $row.find('.column-sync');
                        if ($syncCell.length) {
                            const now = new Date();
                            $syncCell.text(now.toLocaleString());
                        }

                        // Re-enable button
                        $button.prop('disabled', false).text(originalText);
                    } else {
                        this.showNotice('error', response.data.message || customToggleRankMath.strings.error);
                        $button.prop('disabled', false).text(originalText);
                    }
                },
                error: (xhr, status, error) => {
                    console.error('AJAX Error:', error);
                    this.showNotice('error', customToggleRankMath.strings.error);
                    $button.prop('disabled', false).text(originalText);
                }
            });
        },

        /**
         * Delete schema template
         */
        deleteSchema: function(e) {
            e.preventDefault();

            const $button = $(e.currentTarget);
            const postId = $button.data('post-id');
            const originalText = $button.text();

            if (!postId) {
                this.showNotice('error', customToggleRankMath.strings.error);
                return;
            }

            // Confirm deletion
            if (!confirm(customToggleRankMath.strings.confirm_delete)) {
                return;
            }

            // Disable button
            $button.prop('disabled', true).text(customToggleRankMath.strings.deleting);

            // Send AJAX request
            $.ajax({
                url: customToggleRankMath.ajax_url,
                type: 'POST',
                data: {
                    action: 'custom_toggle_delete_schema',
                    nonce: customToggleRankMath.nonce,
                    post_id: postId
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotice('success', response.data.message);

                        // Reload page after short delay
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        this.showNotice('error', response.data.message || customToggleRankMath.strings.error);
                        $button.prop('disabled', false).text(originalText);
                    }
                },
                error: (xhr, status, error) => {
                    console.error('AJAX Error:', error);
                    this.showNotice('error', customToggleRankMath.strings.error);
                    $button.prop('disabled', false).text(originalText);
                }
            });
        },

        /**
         * Bulk generate schemas
         */
        bulkGenerate: function(e) {
            e.preventDefault();

            const $button = $(e.currentTarget);
            const originalText = $button.text();

            // Disable button
            $button.prop('disabled', true).text(customToggleRankMath.strings.generating_bulk);

            // Send AJAX request
            $.ajax({
                url: customToggleRankMath.ajax_url,
                type: 'POST',
                data: {
                    action: 'custom_toggle_bulk_generate',
                    nonce: customToggleRankMath.nonce
                },
                success: (response) => {
                    if (response.success) {
                        this.showNotice('success', response.data.message);

                        // Reload page after short delay
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        this.showNotice('error', response.data.message || customToggleRankMath.strings.error);
                        $button.prop('disabled', false).text(originalText);
                    }
                },
                error: (xhr, status, error) => {
                    console.error('AJAX Error:', error);
                    this.showNotice('error', customToggleRankMath.strings.error);
                    $button.prop('disabled', false).text(originalText);
                }
            });
        },

        /**
         * Show admin notice
         *
         * @param {string} type - Notice type (success, error, warning, info)
         * @param {string} message - Notice message
         */
        showNotice: function(type, message) {
            // Remove existing notices
            $('.custom-toggle-admin-notice').remove();

            // Create notice
            const $notice = $('<div>')
                .addClass('notice custom-toggle-admin-notice is-dismissible')
                .addClass('notice-' + type)
                .html('<p>' + message + '</p>');

            // Add dismiss button functionality
            $('<button>')
                .addClass('notice-dismiss')
                .attr('type', 'button')
                .on('click', function() {
                    $notice.fadeOut(300, function() {
                        $(this).remove();
                    });
                })
                .appendTo($notice);

            // Insert notice
            if ($('.wrap > h1').length) {
                $notice.insertAfter('.wrap > h1');
            } else {
                $('.wrap').prepend($notice);
            }

            // Scroll to notice
            $('html, body').animate({
                scrollTop: $notice.offset().top - 100
            }, 300);

            // Auto-dismiss success notices
            if (type === 'success') {
                setTimeout(() => {
                    $notice.fadeOut(300, function() {
                        $(this).remove();
                    });
                }, 5000);
            }
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        RankMathAdmin.init();
    });

})(jQuery);
