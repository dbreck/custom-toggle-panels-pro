/**
 * Admin JavaScript for the Custom Toggle Panels Pro plugin.
 */
jQuery(document).ready(function($) {
    var toggleItemsContainer = $('#toggle-items-container');
    var toggleItemTemplate = $('#toggle-item-template').html();
    var nextIndex = toggleItemsContainer.find('.toggle-item').length;
    
    /**
     * Initialize toggle items
     */
    function initToggleItems() {
        // Set the first item as open by default
        if (toggleItemsContainer.find('.toggle-item').length > 0 && 
            !toggleItemsContainer.find('.toggle-item.open').length) {
            toggleItemsContainer.find('.toggle-item').first().addClass('open');
            toggleItemsContainer.find('.toggle-item').first().find('.toggle-item-content').show();
        }
        
        // Make toggle items sortable
        toggleItemsContainer.sortable({
            handle: '.toggle-item-handle',
            items: '.toggle-item',
            axis: 'y',
            update: function(event, ui) {
                updateToggleItemOrders();
            }
        });
    }
    
    /**
     * Update toggle item order values
     */
    function updateToggleItemOrders() {
        toggleItemsContainer.find('.toggle-item').each(function(index) {
            $(this).attr('data-index', index);
            $(this).find('.toggle-item-order').val(index);
        });
    }
    
    /**
     * Add a new toggle item
     */
    $('#add-toggle-item').on('click', function() {
        // Count existing items for numbering
        var nextNum = toggleItemsContainer.find('.toggle-item').length + 1;
        
        // Replace template placeholders
        var newItem = toggleItemTemplate
            .replace(/\{\{index\}\}/g, nextIndex)
            .replace(/\{\{next_num\}\}/g, nextNum);
        
        // Add the new item
        toggleItemsContainer.append(newItem);
        
        // Initialize TinyMCE for the new editor
        if (typeof tinyMCE !== 'undefined') {
            tinyMCE.execCommand('mceAddEditor', false, 'toggle_item_content_' + nextIndex);
        }
        
        // Update indices and open the new item
        updateToggleItemOrders();
        toggleItemsContainer.find('.toggle-item').removeClass('open').find('.toggle-item-content').hide();
        toggleItemsContainer.find('.toggle-item').last().addClass('open').find('.toggle-item-content').show();
        
        // Increment the next index
        nextIndex++;
        
        // Scroll to the new item
        $('html, body').animate({
            scrollTop: toggleItemsContainer.find('.toggle-item').last().offset().top - 50
        }, 300);
    });
    
    /**
     * Toggle item content visibility
     */
    toggleItemsContainer.on('click', '.toggle-item-header', function() {
        var toggleItem = $(this).closest('.toggle-item');
        
        if (toggleItem.hasClass('open')) {
            // Close this item
            toggleItem.removeClass('open');
            toggleItem.find('.toggle-item-content').slideUp(200);
        } else {
            // Close all items
            toggleItemsContainer.find('.toggle-item').removeClass('open');
            toggleItemsContainer.find('.toggle-item-content').slideUp(200);
            
            // Open this item
            toggleItem.addClass('open');
            toggleItem.find('.toggle-item-content').slideDown(200);
        }
    });
    
    /**
     * Update toggle item title when the title input changes
     */
    toggleItemsContainer.on('input', '.toggle-item-title-input', function() {
        var title = $(this).val();
        var toggleItem = $(this).closest('.toggle-item');
        
        if (title) {
            toggleItem.find('.toggle-item-title').text(title);
        } else {
            toggleItem.find('.toggle-item-title').text(togglePanelParams.newItemTitle);
        }
    });
    
    /**
     * Remove a toggle item
     */
    toggleItemsContainer.on('click', '.toggle-item-remove', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var toggleItem = $(this).closest('.toggle-item');
        
        if (confirm(togglePanelParams.confirmRemove)) {
            // Store the editor ID before removing the element
            var editorId = 'toggle_item_content_' + toggleItem.attr('data-index');
            
            // Remove the toggle item
            toggleItem.remove();
            
            // Remove the TinyMCE editor instance
            if (typeof tinyMCE !== 'undefined' && tinyMCE.get(editorId)) {
                tinyMCE.execCommand('mceRemoveEditor', false, editorId);
            }
            
            // Update indices
            updateToggleItemOrders();
        }
    });
    
    /**
     * Copy shortcode to clipboard
     */
    $('.copy-shortcode').on('click', function() {
        var target = $(this).data('clipboard-target');
        var shortcode = $(target).text();
        
        // Create a temporary textarea element to copy from
        var temp = $('<textarea>');
        $('body').append(temp);
        temp.val(shortcode).select();
        document.execCommand('copy');
        temp.remove();
        
        // Show a success message
        showToast('Shortcode copied to clipboard');
    });
    
    /**
     * Show a toast notification
     */
    function showToast(message) {
        // Remove any existing toasts
        $('.copy-toast').remove();
        
        // Create and append the toast
        var toast = $('<div class="copy-toast">' + message + '</div>');
        $('body').append(toast);
        
        // Show and hide the toast
        setTimeout(function() {
            toast.addClass('show');
            
            setTimeout(function() {
                toast.removeClass('show');
                
                setTimeout(function() {
                    toast.remove();
                }, 300);
            }, 2000);
        }, 10);
    }
    
    // Initialize toggle items on page load
    initToggleItems();
});
