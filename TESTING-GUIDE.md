# RankMath FAQ Schema Integration - Testing Guide

## Prerequisites

Before testing, ensure:
- ✅ WordPress site is running
- ✅ Custom Toggle Panels Pro plugin is activated
- ✅ RankMath Pro is installed and activated
- ✅ At least one Toggle Panel Set with Q&A pairs exists

## Test Suite Overview

This guide covers testing all features of the RankMath FAQ Schema integration:

1. Basic Schema Creation
2. Schema Updates
3. Schema Deletion
4. Auto-Maintenance
5. Bulk Generation
6. Meta Box Functionality
7. Text Cleaning
8. RankMath Integration
9. Error Handling

---

## Test 1: Basic Schema Creation

### Via Meta Box

1. Go to **Toggle Panel Sets** → Edit any toggle set
2. Look for **FAQ Schema Template** meta box in the right sidebar
3. Verify it shows "No FAQ schema template exists"
4. Click **Generate Schema Template** button
5. **Expected Result:**
   - Success message appears
   - Page reloads
   - Meta box now shows "Schema Template Active" with green checkmark
   - "Edit in RankMath" link appears
   - "Update Schema" and "Delete Schema Template" buttons appear

### Via Settings Page

1. Go to **Toggle Panel Sets** → **RankMath Integration**
2. Find a toggle set without schema (shows "No Schema" badge)
3. Click **Generate Schema** button in the Actions column
4. **Expected Result:**
   - Success message appears
   - Page reloads
   - Status changes to "Active" with green badge
   - "Edit in RankMath" button appears
   - Last Synced timestamp shows current date/time

### Verify in RankMath

1. Go to **Rank Math** → **Schema Templates**
2. **Expected Result:**
   - New post titled "FAQ Schema - [Toggle Set Title]" appears
   - Post is published
   - Click to edit

3. In schema editor:
   - Verify "@type" is FAQPage
   - Check mainEntity contains all Q&A pairs
   - Questions should NOT have "Q: " prefix
   - Answers should NOT have "A: " or "A:&nbsp;" prefix
   - Basic HTML should be preserved in answers

---

## Test 2: Schema Updates

### Manual Update

1. Edit a toggle set that already has a schema
2. Modify toggle items:
   - Change question text
   - Change answer text
   - Add new item
   - Delete an item
3. Save the toggle set
4. Go back to edit screen
5. **Expected Result:**
   - Meta box shows "⚠ Out of sync - update needed"
   - Last synced timestamp is in the past

6. Click **Update Schema** button
7. **Expected Result:**
   - Success message appears
   - Status changes back to "Active"
   - Last synced updates to current time

8. Check RankMath schema template
   - Verify changes are reflected in the schema

### Update from Settings Page

1. Go to **RankMath Integration** settings page
2. Find a toggle set with "Out of Sync" status
3. Click **Update** button
4. **Expected Result:**
   - Success message appears
   - Badge changes to "Active"
   - Last Synced column updates

---

## Test 3: Schema Deletion

### Via Meta Box

1. Edit a toggle set with a schema
2. In FAQ Schema Template meta box
3. Click **Delete Schema Template** button (red text)
4. Confirm deletion in popup
5. **Expected Result:**
   - Success message appears
   - Page reloads
   - Meta box shows "No FAQ schema template exists"
   - "Generate Schema Template" button appears

6. Go to **Rank Math** → **Schema Templates**
   - Verify schema template is deleted (in trash or permanently deleted)

### Via Settings Page

1. Go to **RankMath Integration** settings page
2. Find toggle set with active schema
3. Click **Delete** button
4. Confirm deletion
5. **Expected Result:**
   - Success message appears
   - Page reloads
   - Status shows "No Schema"
   - Only "Generate Schema" button appears

---

## Test 4: Auto-Maintenance

### Enable Auto-Maintenance

1. Go to **Toggle Panel Sets** → **RankMath Integration**
2. Under **Global Settings**
3. Check "Auto-Maintain Schemas" checkbox
4. Click **Save Changes**
5. **Expected Result:**
   - Settings saved message appears

### Test Automatic Update

1. Edit a toggle set that has a schema
2. Modify toggle items (change question/answer)
3. Click **Update** to save the post
4. **Expected Result:**
   - Admin notice appears: "FAQ schema template automatically updated for [Toggle Set Title]"
   - No manual sync needed
   - Schema is immediately in sync

5. Go to RankMath schema template
   - Verify changes are reflected immediately

### Test No Update When Unchanged

1. Edit a toggle set with schema
2. Don't change toggle items
3. Save the post
4. **Expected Result:**
   - No auto-update notice appears (nothing changed)

### Test Schema Creation on Save (when auto-maintain enabled)

**Note:** Auto-maintenance only updates existing schemas, it does NOT create new ones automatically. This is by design to give users control.

---

## Test 5: Bulk Generation

1. Create 3-5 toggle sets without schemas (published status)
2. Go to **RankMath Integration** settings page
3. Click **Generate All Missing Schemas** button
4. **Expected Result:**
   - Success message: "X schema templates created"
   - Page reloads
   - All published toggle sets now show "Active" status

5. Verify in **Rank Math** → **Schema Templates**
   - All schemas created
   - Each has correct title format

### Test with Mixed Status

1. Have toggle sets with different statuses:
   - Published (with and without schemas)
   - Draft
   - Pending
2. Run bulk generate
3. **Expected Result:**
   - Only creates schemas for published posts without schemas
   - Drafts/pending are skipped
   - Success message shows correct count

---

## Test 6: Text Cleaning

### Question Prefix Removal

1. Create toggle item with title: "Q: What is the answer?"
2. Generate schema
3. Check RankMath schema template
4. **Expected Result:**
   - Question name is "What is the answer?" (no "Q: " prefix)

### Answer Prefix Removal

Test various answer formats:

**Test A:**
```
Answer content: "A: This is the answer."
```
**Expected:** "This is the answer." (no "A: ")

**Test B:**
```
Answer content: "A:&nbsp;This is the answer."
```
**Expected:** "This is the answer." (no "A:&nbsp;")

**Test C:**
```
Answer content: "A:This is the answer."
```
**Expected:** "This is the answer." (no "A:")

**Test D:**
```
Answer content: "This is the answer."
```
**Expected:** "This is the answer." (unchanged, no prefix)

### HTML Preservation

**Test Basic HTML:**
```html
<p>First paragraph.</p>
<p>Second paragraph with <strong>bold</strong> and <em>italic</em>.</p>
<ul>
  <li>List item 1</li>
  <li>List item 2</li>
</ul>
```

**Expected in Schema:**
- `<p>`, `<strong>`, `<em>`, `<ul>`, `<li>` tags preserved
- Structure maintained

**Test Complex HTML:**
```html
<div class="wrapper">
  <p>Content with <script>alert('test')</script></p>
  <p style="color: red;">Styled content</p>
</div>
```

**Expected in Schema:**
- `<div>` removed (not in allowed list)
- `<script>` removed (security)
- `style` attribute removed
- Basic `<p>` tags preserved
- Text content preserved

---

## Test 7: RankMath Integration

### Verify Schema Structure

1. Edit any generated schema in RankMath
2. Look at the schema data
3. **Verify:**
   - `@type`: "FAQPage"
   - `mainEntity`: Array of questions
   - Each question has:
     - `@type`: "Question"
     - `name`: Question text (string)
     - `acceptedAnswer`: Object with:
       - `@type`: "Answer"
       - `text`: Answer text (string/HTML)

### Verify Metadata

1. Check schema post meta: `rank_math_schema_FAQPage`
2. **Verify metadata object:**
   - `title`: "FAQ - [Toggle Set Title]"
   - `type`: "template"
   - `shortcode`: Unique ID (e.g., "s-abc123")
   - `isPrimary`: false
   - `displayConditions`: Empty array (manual config)

### Test Display Conditions

1. Edit schema template in RankMath
2. Configure display conditions (e.g., show on specific pages)
3. Save
4. Update schema via plugin
5. **Expected Result:**
   - Display conditions are preserved (not overwritten)

### Test Schema Output

1. Configure schema to display on a page
2. View the page source
3. Search for `application/ld+json`
4. **Expected Result:**
   - JSON-LD script tag exists
   - Contains FAQPage schema
   - Questions and answers are properly formatted

### Validate with Google

1. Go to [Google Rich Results Test](https://search.google.com/test/rich-results)
2. Enter the page URL with schema
3. **Expected Result:**
   - FAQPage schema detected
   - No errors
   - All questions visible in preview

---

## Test 8: Error Handling

### No Q&A Pairs

1. Create empty toggle set (no items)
2. Try to generate schema
3. **Expected Result:**
   - Error message: "No valid Q&A pairs found in this toggle set"
   - No schema created

### Invalid Toggle Set

1. Try to generate schema for non-existent post ID
2. **Expected Result:**
   - Error message: "Invalid toggle panel set"

### RankMath Not Active

1. Deactivate RankMath Pro
2. Go to toggle set edit screen
3. **Expected Result:**
   - Warning notice appears
   - "RankMath Pro Required" message
   - Meta box still appears but actions disabled

4. Go to RankMath Integration settings page
5. **Expected Result:**
   - Warning notice appears
   - Settings page still accessible but actions won't work

### Schema Already Exists

1. Toggle set with existing schema
2. Try to create schema via direct function call (if testing programmatically)
3. **Expected Result:**
   - Error: "Schema template already exists for this toggle set"

### Permission Checks

1. Log in as non-admin user (e.g., Editor)
2. Try to access RankMath Integration settings
3. **Expected Result:**
   - "You do not have sufficient permissions" message

---

## Test 9: Edge Cases

### Very Long Q&A Pairs

1. Create toggle item with:
   - Question: 500+ characters
   - Answer: 5000+ characters
2. Generate schema
3. **Expected Result:**
   - Schema created successfully
   - Full content preserved
   - No truncation

### Special Characters

Test with:
- Quotes: `"double"` and `'single'`
- Ampersands: `&`
- HTML entities: `&nbsp;`, `&copy;`, `&trade;`
- Emoji: 🚀 ✅ ⚠️

**Expected:**
- All characters properly encoded
- Schema validates
- No breaking of JSON structure

### Multiple Schemas per Page

1. Create 3 toggle sets with schemas
2. Configure all to display on same page
3. View page source
4. **Expected Result:**
   - Multiple `application/ld+json` blocks
   - Each with its own FAQPage schema
   - All valid

### Large Dataset

1. Create toggle set with 100+ Q&A pairs
2. Generate schema
3. **Expected Result:**
   - Schema created (may take a few seconds)
   - All items included
   - No timeout errors
   - Performance acceptable

---

## Test 10: WordPress Integration

### Post Status Changes

1. Published toggle set with schema
2. Change status to Draft
3. **Expected Result:**
   - Schema template remains published (not affected)

4. Change back to Published
5. **Expected Result:**
   - Schema still works

### Toggle Set Deletion

With auto-maintenance **ENABLED:**

1. Delete toggle set that has schema
2. **Expected Result:**
   - Schema template automatically deleted
   - No orphaned schemas

With auto-maintenance **DISABLED:**

1. Delete toggle set with schema
2. **Expected Result:**
   - Schema template remains (manual cleanup needed)

### Multisite Compatibility

If testing on multisite:

1. Create toggle sets on multiple sites
2. Generate schemas
3. **Expected Result:**
   - Each site has independent schemas
   - No cross-site interference

---

## Performance Testing

### Page Load Time

1. Install Query Monitor plugin
2. Load toggle set edit screen with meta box
3. Check query count and page load time
4. **Expected Result:**
   - Minimal performance impact (< 2 additional queries)

### AJAX Response Time

1. Open browser DevTools → Network tab
2. Click "Generate Schema" button
3. Monitor AJAX request
4. **Expected Result:**
   - Response time < 2 seconds for typical dataset
   - Response time < 5 seconds for 100+ items

### Settings Page Performance

1. Create 50+ toggle sets
2. Load RankMath Integration settings page
3. **Expected Result:**
   - Page loads within 3 seconds
   - Table displays all items
   - No timeout errors

---

## Troubleshooting Common Issues

### Schema Not Appearing on Page

**Possible causes:**
1. Display conditions not configured
2. RankMath disabled
3. Caching plugin active

**Solution:**
- Check schema display conditions in RankMath
- Clear all caches
- Test in incognito mode

### "Out of Sync" Persists

**Possible causes:**
1. Content hash not updating
2. Meta fields not saving

**Solution:**
- Try manual update button
- Check browser console for JavaScript errors
- Check PHP error logs

### AJAX Errors

**Symptoms:**
- Buttons don't work
- No response after clicking

**Solution:**
- Check browser console for errors
- Verify nonce is valid (not expired session)
- Check PHP error logs
- Verify jQuery loaded

---

## Success Criteria Checklist

After completing all tests, verify:

- [ ] Schema templates created successfully
- [ ] Schemas visible in RankMath admin
- [ ] Schemas editable in RankMath
- [ ] Auto-maintenance works when enabled
- [ ] Manual updates work
- [ ] Bulk generation works
- [ ] Schema deletion cleans up properly
- [ ] Q: and A: prefixes removed
- [ ] Basic HTML preserved
- [ ] Complex HTML stripped safely
- [ ] Display conditions configurable
- [ ] Schema validates in Google Rich Results Test
- [ ] No JavaScript errors in console
- [ ] No PHP errors in logs
- [ ] Acceptable performance
- [ ] Clear error messages for invalid actions
- [ ] Permission checks work

---

## Reporting Issues

If you find bugs, please report:

1. **What you did** (steps to reproduce)
2. **What you expected** (expected behavior)
3. **What happened** (actual behavior)
4. **Error messages** (from browser console and PHP logs)
5. **Environment:**
   - WordPress version
   - PHP version
   - RankMath version
   - Plugin version
   - Other active plugins

---

## Next Steps After Testing

Once all tests pass:

1. ✅ Test on staging environment
2. ✅ Test with real content
3. ✅ Verify SEO impact in Google Search Console
4. ✅ Monitor for rich snippets in search results (can take 1-2 weeks)
5. ✅ Document any custom configurations
6. ✅ Train users on the interface

---

## Advanced Testing (Optional)

### Database Inspection

Check post meta directly:

```sql
-- Find all schema template IDs
SELECT post_id, meta_value
FROM wp_postmeta
WHERE meta_key = '_linked_schema_template_id';

-- Find all schema data
SELECT post_id, meta_value
FROM wp_postmeta
WHERE meta_key = 'rank_math_schema_FAQPage';

-- Check sync tracking
SELECT post_id, meta_key, meta_value
FROM wp_postmeta
WHERE meta_key IN ('_schema_content_hash', '_schema_last_synced')
ORDER BY post_id;
```

### REST API Testing

If RankMath exposes schemas via REST API:

```bash
# Get all schema templates
curl -X GET "https://yoursite.com/wp-json/wp/v2/rank_math_schema"

# Get specific schema
curl -X GET "https://yoursite.com/wp-json/wp/v2/rank_math_schema/123"
```

---

**Last Updated:** 2025-11-07
**Plugin Version:** 1.0.0
**RankMath Compatibility:** Pro version required
