# RankMath FAQ Schema Integration - User Guide

## Overview

This integration automatically creates RankMath FAQ schema templates from your Toggle Panel Sets, helping search engines understand your Q&A content and potentially display it as rich snippets in search results.

## Requirements

- ✅ RankMath Pro plugin installed and activated
- ✅ At least one published Toggle Panel Set with Q&A pairs

## Quick Start

### Creating Your First FAQ Schema

**Option 1: From Toggle Set Editor**

1. Go to **Toggle Panel Sets** → Edit any toggle set
2. Look for the **FAQ Schema Template** box in the right sidebar
3. Click **Generate Schema Template**
4. Done! Your FAQ schema is now in RankMath

**Option 2: From Settings Page**

1. Go to **Toggle Panel Sets** → **RankMath Integration**
2. Find your toggle set in the list
3. Click **Generate Schema** in the Actions column
4. Done!

### Configuring Where Schemas Appear

1. Go to **Rank Math** → **Schema Templates**
2. Click on your FAQ schema (titled "FAQ Schema - [Your Toggle Set Name]")
3. Scroll to **Display Conditions**
4. Add rules for where this schema should appear:
   - **Include on:** Specific pages, posts, or post types
   - **Exclude from:** Pages where it shouldn't appear
5. Click **Update**

**Important:** Only add FAQ schema to pages where the FAQ content is actually visible to users. Hidden schemas violate Google's guidelines.

## Features

### 1. Auto-Maintenance

Keep your schemas automatically synced with your toggle content:

1. Go to **Toggle Panel Sets** → **RankMath Integration**
2. Check **"Auto-Maintain Schemas"**
3. Click **Save Changes**

Now whenever you:
- Edit a toggle item
- Add new questions
- Remove questions

Your schema will automatically update!

### 2. Manual Updates

Prefer to update manually?

**From Toggle Set Editor:**
- Click **Update Schema** button in the FAQ Schema Template box

**From Settings Page:**
- Click **Update** button next to any toggle set

### 3. Bulk Generation

Create schemas for all toggle sets at once:

1. Go to **RankMath Integration** settings page
2. Click **Generate All Missing Schemas**
3. All published toggle sets without schemas will get one!

### 4. Schema Editing

After creation, you can edit schemas directly in RankMath:

1. Click **Edit in RankMath** link (in meta box or settings page)
2. Modify any schema properties
3. Your changes are preserved when syncing!

**Note:** Only the Q&A pairs (mainEntity) are updated during sync. Display conditions and other settings remain untouched.

## Understanding the Interface

### Settings Page

**Location:** Toggle Panel Sets → RankMath Integration

**Columns:**
- **Toggle Set:** Name of your toggle panel set
- **Status:** Published, Draft, etc.
- **Schema Status:**
  - ✓ **Active:** Schema exists and is synced
  - ⚠ **Out of Sync:** Schema needs updating
  - − **No Schema:** No schema created yet
- **Last Synced:** When schema was last updated
- **Actions:** Buttons to manage the schema

**Global Settings:**
- **Auto-Maintain Schemas:** Enable/disable automatic updates

### Meta Box

**Location:** On each Toggle Set edit screen (right sidebar)

Shows:
- Current schema status
- Link to edit in RankMath
- Buttons to update or delete schema
- Last sync timestamp

## FAQ

### What happens to Q: and A: prefixes?

They're automatically removed! If your toggle items have:
- Questions starting with "Q: "
- Answers starting with "A: " or "A:&nbsp;"

These prefixes are stripped from the schema, leaving clean question/answer text.

### Is HTML preserved in answers?

Yes! Basic HTML formatting is preserved:
- Paragraphs (`<p>`)
- Line breaks (`<br>`)
- Bold (`<strong>`, `<b>`)
- Italic (`<em>`, `<i>`)
- Lists (`<ul>`, `<ol>`, `<li>`)
- Links (`<a>`)

Complex HTML and scripts are removed for security and schema compliance.

### Can I have multiple FAQ schemas on one page?

Yes! Create separate toggle sets for different FAQ categories, generate schemas for each, then configure their display conditions to all show on the same page. Each will create its own FAQPage schema.

### What if I delete a toggle set?

**With Auto-Maintain enabled:** The schema template is automatically deleted.

**With Auto-Maintain disabled:** The schema template remains and must be manually deleted from RankMath or the plugin settings page.

### Will this affect my existing RankMath schemas?

No! This integration creates new, separate schema templates. Your existing schemas are not affected.

### How do I remove a schema?

**From Toggle Set Editor:**
1. Go to the FAQ Schema Template box
2. Click **Delete Schema Template** (red text)
3. Confirm deletion

**From Settings Page:**
1. Find the toggle set
2. Click **Delete** button
3. Confirm deletion

The schema template is permanently removed from RankMath.

### Can I see the schema in action?

Yes! After configuring display conditions:

1. Visit a page where the schema should appear
2. Right-click → View Page Source
3. Search for `application/ld+json`
4. You'll see the JSON-LD schema code

Or test it with:
- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema.org Validator](https://validator.schema.org/)

### When will I see rich snippets in Google?

Rich snippets are not guaranteed, but if eligible:
- Google crawls your page (can take days to weeks)
- Content meets quality guidelines
- Schema is valid and matches visible content
- Competition for that query

You can monitor in Google Search Console under **Enhancements** → **FAQ**.

### What if I get an error?

Common issues and solutions:

**"No valid Q&A pairs found"**
- Ensure toggle items have both title (question) and content (answer)

**"RankMath Pro Required"**
- Install and activate RankMath Pro plugin

**"Schema template already exists"**
- Delete existing schema first, then create new one

**Button doesn't work**
- Check browser console for JavaScript errors
- Try refreshing the page
- Clear browser cache

**Schema not appearing on page**
- Check display conditions in RankMath
- Clear site cache
- Verify schema template is published

## Best Practices

### 1. Organize by Topic

Create separate toggle sets for different FAQ topics:
- ✅ "Services FAQ"
- ✅ "Product FAQ"
- ✅ "Pricing FAQ"

This allows you to show relevant FAQs on relevant pages.

### 2. Use Descriptive Titles

Name your toggle sets clearly:
- ✅ "Home Services - Flood Guard FAQ"
- ❌ "FAQ 1"

This helps you identify schemas in RankMath.

### 3. Configure Display Conditions

Always set up display conditions:
- Show product FAQs only on product pages
- Show general FAQs on FAQ page
- Don't show FAQs where they're not visible to users

### 4. Keep Content Updated

- Use auto-maintenance for frequently updated FAQs
- Manually review schemas periodically
- Remove outdated Q&A pairs

### 5. Monitor Performance

Use Google Search Console to:
- Check for schema errors
- Track FAQ impressions
- Monitor rich snippet performance

### 6. Test Before Publishing

1. Generate schema
2. Test with Google Rich Results Test
3. Fix any errors
4. Then configure display conditions

## Technical Notes

### Schema Structure

Creates standard Schema.org FAQPage format:

```json
{
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Question text",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Answer text"
      }
    }
  ]
}
```

### Storage

- Schema templates stored as `rank_math_schema` custom post type
- Linking data stored in post meta fields
- Sync tracking uses content hashing

### Hooks & Filters

For developers who want to customize:

```php
// Modify FAQ data before schema creation
add_filter('custom_toggle_rankmath_faq_data', function($faqs, $post_id) {
    // Modify $faqs array
    return $faqs;
}, 10, 2);

// Modify schema metadata
add_filter('custom_toggle_rankmath_schema_metadata', function($metadata, $post_id) {
    // Modify $metadata array
    return $metadata;
}, 10, 2);
```

## Support & Resources

### Documentation
- [Google FAQ Rich Results](https://developers.google.com/search/docs/appearance/structured-data/faqpage)
- [Schema.org FAQPage](https://schema.org/FAQPage)
- [RankMath Schema Documentation](https://rankmath.com/kb/schema/)

### Testing Tools
- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema Markup Validator](https://validator.schema.org/)
- [RankMath SEO Analyzer](https://rankmath.com/tools/seo-analyzer/)

### Getting Help

1. Check the **TESTING-GUIDE.md** for detailed testing procedures
2. Review **RANKMATH-INTEGRATION-PLAN.md** for technical details
3. Check browser console and PHP error logs
4. Verify RankMath Pro is active and up to date

---

## Changelog

### Version 1.0.0 (2025-11-07)
- Initial release
- Schema template creation
- Auto-maintenance feature
- Bulk generation
- Meta box integration
- Settings page
- Text cleaning (Q:/A: prefix removal)
- HTML preservation

---

**Made with ❤️ for better SEO**
