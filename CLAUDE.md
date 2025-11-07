# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Custom Toggle Panels Pro** is a WordPress plugin that creates toggle/accordion panels with FAQ functionality and automatic SEO schema generation. The plugin integrates with RankMath Pro to automatically generate FAQPage schema markup for search engine visibility.

**Core Functionality:**
- Custom Post Type for toggle panel collections (`toggle_panel_set`)
- Shortcode-based embedding: `[custom_toggle id="123"]` or `[custom_toggle set="slug"]`
- RankMath Pro integration for automatic FAQPage schema generation
- GSAP-powered animations for smooth expand/collapse

## Development Workflow

**No build system required** - This is a traditional PHP WordPress plugin with no compilation or transpilation. Edit PHP, JavaScript, and CSS files directly.

**Testing:**
- Manual testing workflow (see [TESTING-GUIDE.md](TESTING-GUIDE.md))
- No automated test suite
- Test in WordPress environment with RankMath Pro installed

**Key Files:**
- Main plugin file: [custom-toggle-panels-pro.php](custom-toggle-panels-pro.php)
- Core classes in [includes/](includes/)
- Admin interface in [admin/](admin/)
- Frontend display in [public/](public/)

## Core Architecture

### Custom Post Type System

**CPT Slug:** `toggle_panel_set`

**Meta Storage:**
- `_toggle_items`: Array of Q&A pairs (label, title, content, order)
- `_toggle_settings`: Theme color, accordion mode, default state
- `_linked_schema_template_id`: Links to associated RankMath schema template
- `_schema_content_hash`: MD5 hash for change detection

### RankMath Integration (Singleton Pattern)

**Core Classes:**
- `Custom_Toggle_RankMath_Integration` ([includes/class-rankmath-integration.php](includes/class-rankmath-integration.php))
- `Custom_Toggle_RankMath_Admin` ([admin/class-rankmath-admin.php](admin/class-rankmath-admin.php))

**Architecture:**
- Each toggle panel set creates a separate `rank_math_schema` CPT (FAQPage type)
- Bidirectional linking via meta fields
- Content hashing prevents unnecessary schema updates
- Auto-sync on save (optional) or manual/bulk generation

**Schema Template Linking:**
```
toggle_panel_set ←→ rank_math_schema
_linked_schema_template_id ↔ _source_toggle_panel_id
```

### Data Flow

1. **Content Creation:**
   - Admin creates toggle panel set via CPT
   - Q&A items stored in `_toggle_items` meta (serialized array)
   - Settings stored in `_toggle_settings` meta

2. **Schema Generation:**
   - User clicks "Generate Schema" or auto-sync triggers on save
   - AJAX → `Custom_Toggle_RankMath_Admin::ajax_create_schema()`
   - Creates/updates `rank_math_schema` CPT with FAQPage data
   - Text processing: Strip Q:/A: prefixes, sanitize HTML, decode entities
   - Content hash stored to detect future changes

3. **Frontend Rendering:**
   - `has_shortcode()` detection triggers conditional asset loading
   - Shortcode outputs HTML with inline theme colors
   - GSAP animates expand/collapse interactions
   - GSAP conflict detection prevents double-loading (theme compatibility)

### Admin Interface Components

**Meta Boxes:**
- Toggle Panel Settings (color picker, accordion mode, default state)
- Toggle Panel Items (sortable Q&A editor with jQuery UI)
- Shortcode display (copy-paste convenience)
- FAQ Schema Template status (sync state, linked schema info)

**AJAX Operations:**
- Create/update/delete individual schemas
- Bulk schema generation across all toggle sets
- Orphan detection and cleanup
- Centralized error handling with admin notices

### Frontend Display

**Asset Loading:**
- Conditional enqueueing (only when shortcode present on page)
- GSAP 3.12.2 for animations
- Detects existing GSAP instances to prevent conflicts

**Animation Pattern:**
- GSAP timeline-based expand/collapse
- Smooth height transitions with automatic calculation
- Accordion mode: closes others when one opens

## Key Technical Patterns

### Singleton Initialization

Both RankMath integration classes use singleton pattern with auto-initialization:
```php
Custom_Toggle_RankMath_Integration::get_instance();
Custom_Toggle_RankMath_Admin::get_instance();
```
Called at bottom of class files to ensure single instance per request.

### Text Processing Pipeline

**Questions:** Strip "Q:" prefix → remove HTML → decode entities
**Answers:** Strip "A:" prefix → preserve basic HTML → `wp_kses_post()` sanitization

This ensures schema compliance while maintaining content quality.

### Meta-Based Linking

Bidirectional relationship enables:
- Finding schema from toggle set
- Finding source toggle set from schema
- Orphan detection (linked meta exists but target post deleted)
- Sync state tracking via timestamps and content hashes

### GSAP Conflict Handling

Checks for existing GSAP instance before loading:
```javascript
if (typeof gsap === 'undefined') {
    // Load GSAP from CDN
}
```
Prevents conflicts with themes/plugins that already include GSAP.

## Code Conventions

**Naming:**
- Functions: `custom_toggle_*`
- Classes: `Custom_Toggle_Panels_Pro_*`
- Text domain: `custom-toggle-panels-pro`

**Security:**
- `wp_verify_nonce()` on all AJAX endpoints
- `current_user_can('manage_options')` capability checks
- `sanitize_text_field()` and `wp_kses_post()` sanitization
- Direct file access prevention: `defined('ABSPATH') or die()`

**WordPress Integration:**
- Hook-based initialization (`plugins_loaded` at priority 20 for RankMath)
- Action hooks for auto-maintenance (`save_post`, `before_delete_post`)
- All strings wrapped in `__()` or `_e()` for i18n

## Existing Documentation

Reference these comprehensive guides for detailed information:

- **[RANKMATH-INTEGRATION-PLAN.md](RANKMATH-INTEGRATION-PLAN.md)**: Complete implementation specification, architecture decisions, technical specifications
- **[RANKMATH-README.md](RANKMATH-README.md)**: User-facing documentation, features, FAQ, best practices, developer hooks
- **[TESTING-GUIDE.md](TESTING-GUIDE.md)**: Comprehensive manual testing procedures, edge cases, troubleshooting

## Important Implementation Notes

**When modifying toggle items or settings:**
- Changes auto-sync to schema if auto-maintenance enabled
- Content hash comparison prevents unnecessary updates
- Preserve RankMath display conditions on schema update

**When working with AJAX endpoints:**
- All use centralized error handling pattern
- Response format: `wp_send_json_success()` or `wp_send_json_error()`
- Admin notices provide user feedback
- Page reload pattern refreshes state after operations

**When adding new features:**
- Follow WordPress Coding Standards
- Use existing text processing pipeline for Q&A content
- Maintain bidirectional linking integrity
- Test with and without RankMath Pro active (graceful degradation)
