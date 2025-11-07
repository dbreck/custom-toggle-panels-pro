# RankMath FAQ Schema Integration Implementation Plan

## Architecture Decision
Create **separate RankMath schema templates for each toggle panel set** to allow flexible display conditions and proper SEO compliance.

## Implementation Steps

### Phase 1: Core Integration Class
**File:** `includes/class-rankmath-integration.php`

**Features:**
1. Check if RankMath Pro is active
2. Helper function: `get_toggle_faqs($post_id)` - extracts & formats Q&A pairs
3. Text cleaning:
   - Strip "Q: " from questions
   - Strip "A: " or "A:&nbsp;" from answers
   - Preserve basic HTML (`<p>`, `<br>`, `<strong>`, `<em>`, `<ul>`, `<li>`)
4. Function: `create_schema_template($toggle_set_id)` - creates RankMath CPT
5. Function: `update_schema_template($template_id, $toggle_set_id)` - syncs content
6. Function: `delete_schema_template($template_id)` - cleanup

### Phase 2: Admin Settings Page
**File:** `admin/class-rankmath-admin.php`

**Location:** New submenu under "Toggle Panel Sets"

**Interface:**
- **Per Toggle Set Section:**
  - Show toggle set title
  - Status indicator (✓ Template exists | ✗ No template | ⚠ Out of sync)
  - "Create Schema Template" button (if none exists)
  - "Update Schema Template" button (if exists)
  - "Delete Schema Template" button (if exists)
  - Link to edit schema in RankMath

- **Global Settings:**
  - ☐ "Auto-maintain schemas" checkbox (stored in options table)
  - "Bulk Generate All" button (creates templates for all published toggle sets)
  - Last sync timestamp per toggle set

### Phase 3: Auto-Maintenance Hooks
**Triggers:**
- `save_post_toggle_panel_set` - When toggle set saved
- `before_delete_post` - When toggle set deleted
- `deleted_post_meta` / `updated_post_meta` - When `_toggle_items` changes

**Behavior (if auto-maintain enabled):**
1. Check if linked schema template exists
2. Compare content hash to detect changes
3. If changed: Update schema template automatically
4. Update sync timestamp
5. Show admin notice: "FAQ schema updated for [Toggle Set Name]"

**Sync Detection:**
- Store `_schema_content_hash` meta (md5 of serialized toggle items)
- Store `_schema_last_synced` meta (timestamp)
- Compare on each page load in admin

### Phase 4: Schema Template Structure

**RankMath CPT Post:**
- Post Type: `rank_math_schema`
- Title: `FAQ Schema - {Toggle Set Title}`
- Status: `publish`

**Schema Data (post meta `rank_math_schema_FAQPage`):**
```php
[
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'Clean question text (no Q: prefix)',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Answer with basic HTML preserved (no A: prefix)'
            ]
        ],
        // ... more questions
    ],
    'metadata' => [
        'title' => 'FAQ - {Toggle Set Title}',
        'type' => 'template',
        'shortcode' => uniqid('s-'),
        'isPrimary' => false,
        'displayConditions' => [] // Empty = manual config in RankMath
    ]
]
```

**Linking Meta Fields:**
- Toggle set: `_linked_schema_template_id` => schema post ID
- Schema template: `_source_toggle_panel_id` => toggle set ID
- Schema template: `_generated_by` => 'custom-toggle-panels-pro'

### Phase 5: Text Processing Functions

**Question Cleaning:**
```php
// Remove "Q: " prefix (case insensitive)
preg_replace('/^Q:\s*/i', '', $title)
```

**Answer Cleaning:**
```php
// Remove "A: " or "A:&nbsp;" prefix
preg_replace('/^A:(&nbsp;|\s)*/i', '', $content)

// Preserve basic HTML, strip the rest
wp_kses($content, [
    'p' => [], 'br' => [], 'strong' => [], 'b' => [],
    'em' => [], 'i' => [], 'ul' => [], 'ol' => [], 'li' => []
])
```

### Phase 6: Admin UI Components

**Meta Box on Edit Toggle Set:**
- Title: "FAQ Schema Template"
- Shows linked schema status
- "Generate Schema" button (AJAX)
- "View in RankMath" link (if exists)

**Settings Page Features:**
- List all toggle sets in table
- Bulk actions: Generate All, Update All, Delete All
- Filter: Show only with/without schemas
- Sync status column with visual indicators

### Phase 7: Security & Validation

**Security:**
- Nonce verification on all AJAX calls
- Capability checks: `manage_options` for settings page
- Sanitize all data before saving

**Validation:**
- Check toggle items array not empty
- Validate each item has title AND content
- Skip items missing required fields
- Show warning if no valid Q&A pairs found

**Error Handling:**
- Try/catch on schema creation
- Admin notices for success/failure
- Log errors for debugging

## Files to Create/Modify

### New Files:
1. `includes/class-rankmath-integration.php` - Core integration logic
2. `admin/class-rankmath-admin.php` - Admin interface
3. `admin/views/rankmath-settings.php` - Settings page HTML
4. `assets/js/rankmath-admin.js` - AJAX handlers
5. `assets/css/rankmath-admin.css` - Admin styling

### Modified Files:
1. `custom-toggle-panels-pro.php` - Register new classes, add hooks
2. `admin/class-admin.php` - Add meta box for schema status

## Display Conditions Strategy

**Default:** Leave empty, allow manual configuration in RankMath
- User can set per-template where each FAQ schema should appear
- Example: Services schema only on /services page
- Example: General FAQ schema on FAQ page

**Future Enhancement:** Auto-detect shortcode usage
- Scan published pages for `[custom_toggle id="X"]`
- Auto-configure display conditions based on usage
- Update when shortcodes added/removed

## Testing Checklist
- Create toggle set with Q&A pairs
- Generate schema template via button
- Verify template appears in RankMath admin
- Check schema output in Google Rich Results Test
- Test auto-update when toggle items changed
- Test deletion cleanup (delete schema when toggle deleted)
- Verify "Q: " and "A: " prefixes stripped
- Check HTML preservation in answers
- Test with 500+ toggle items (performance)

## Success Criteria
✅ Schema templates visible and editable in RankMath
✅ Each toggle set can have its own schema
✅ Auto-maintenance keeps schemas in sync
✅ Manual controls for full user control
✅ Clean question/answer text formatting
✅ Follows RankMath and Schema.org best practices

## Research Findings Summary

### Toggle Panel Plugin Structure
- **CPT Slug:** `toggle_panel_set`
- **Q&A Storage:** `_toggle_items` meta (serialized array)
- **Item Structure:** `['label', 'title', 'content', 'order']`
- **Settings:** `_toggle_settings` meta (theme_color, is_accordion, default_open)

### RankMath Schema System
- **Schema CPT:** `rank_math_schema` (Pro version)
- **Storage:** Post meta with key `rank_math_schema_FAQPage`
- **Structure:** Standard Schema.org FAQPage with metadata object
- **Display Conditions:** Configurable rules for where schema appears

### Key Integration Points
- RankMath expects clean question/answer text
- HTML is supported in answers but should be basic tags only
- Display conditions can be left empty for manual configuration
- Schema templates are fully editable in RankMath admin after creation
