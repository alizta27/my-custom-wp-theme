# GrowReach Comparison Hub — AI Working Guide

This document explains how to work with the Comparison Hub page for GrowReach staff and AI agents editing it on behalf of the client.

---

## Overview

The Comparison Hub (`template-comparison-hub.php`) is a **dynamically generated page**. It does NOT manually list competitor cards. Instead:

1. It queries WordPress for all **published pages using the `page-comparison.php` template** (the "Best [Name] Alternative" pages)
2. It extracts the competitor name from each page's title using the pattern: `Best {name} Alternative`
3. It pulls ACF overrides (price, features, win message, etc.) keyed by the comparison **page ID**

This means: **creating a new comparison page automatically adds it to the hub**. No manual card needed.

---

## Page IDs You Need to Know

| Page                             | Page ID                             |
| -------------------------------- | ----------------------------------- |
| Comparison Hub (main hub)        | Provided by client per request      |
| [Each "Best X Alternative" page] | Look up via WordPress admin or REST |

---

## How ACF Fields Work on the Hub

When editing the Comparison Hub page via ACF, each row in the **Comparison Cards** repeater represents overrides for ONE comparison page. Fields are **all optional** — only filled fields apply.

### How a Row Gets Linked

Each ACF row has a **`Comparison Page` dropdown** (`page_id` field). You select the comparison page from a list of published pages using `page-comparison.php`. The system uses this to match the ACF row to the right card — no name matching needed.

### Available ACF Fields Per Card Row

All fields are optional. Only filled fields apply overrides.

> **ACF Parameter Format:** When saving via REST API, the `acf` object uses **field names** (not field keys). ACF's REST handler maps field names to keys internally. For the `hub_comparisons` repeater, send an **array** (not a keyed object) — ACF matches each row by position and `page_id`. Use `_acf_changed_fields` to tell ACF which fields were touched.

| Field               | ACF Field Key              | Type                          | Required | Description                                                                          |
| ------------------- | -------------------------- | ----------------------------- | -------- | ------------------------------------------------------------------------------------ |
| Hero Badge          | `field_hub_hero_badge`     | `text`                        | No       | Badge text above the hero title                                                       |
| Hero Title          | `field_hub_hero_title`     | `text`                        | No       | Main hero heading                                                                    |
| Hero Subtitle       | `field_hub_hero_subtitle`  | `textarea`                    | No       | Subtitle paragraph below the title                                                     |
| Trust Item 1–4      | `field_hub_trust_1`–`field_hub_trust_4` | `text`            | No       | Four trust bar items shown below the hero                                             |
| Comparison Page     | `field_hub_comp_page_id`   | `post_object` (return: id)    | Yes      | Selects which comparison page this row applies to                                    |
| Competitor Name     | `field_hub_comp_name`      | `text`                        | No       | Override auto-generated name from page title. Leave blank = use auto-generated name  |
| Comparison Page URL | `field_hub_comp_url`       | `url`                         | No       | Override the default link to the comparison page                                      |
| Description         | `field_hub_comp_desc`      | `textarea`                    | No       | Short competitor description shown on the card                                       |
| Competitor Price    | `field_hub_comp_price`     | `text`                        | No       | e.g. `$99–$199/mo` — shows price comparison section                                  |
| Card Variant        | `field_hub_comp_variant`   | `select`                      | No       | `blue`, `purple`, `green` — controls card accent color. Defaults to `blue`           |
| Features            | `field_hub_comp_features`  | `repeater`                    | No       | Feature comparison rows                                                              |
| Win Message         | `field_hub_comp_win_message` | `text`                      | No       | Message shown in the trophy strip at card bottom                                     |
| CTA Title           | `field_hub_cta_title`      | `text`                        | No       | Bottom CTA heading                                                                   |
| CTA Subtitle        | `field_hub_cta_subtitle`   | `textarea`                    | No       | Bottom CTA subtext                                                                   |
| CTA Button Text     | `field_hub_cta_button_text` | `text`                       | No       | Bottom CTA button label                                                              |
| CTA Button URL      | `field_hub_cta_button_url` | `url`                         | No       | Bottom CTA button destination                                                        |
| CTA Disclaimer      | `field_hub_cta_disclaimer`  | `text`                        | No       | Fine print below CTA button                                                          |

### Feature Row Sub-Fields (inside Features repeater)

Each feature row inside `field_hub_comp_features` has:

| Field              | ACF Field Key         | Type     | Description                                                     |
| ------------------ | --------------------- | -------- | --------------------------------------------------------------- |
| GrowReach Feature  | `field_hub_feat_gr`   | `text`   | What GrowReach offers                                           |
| Competitor Feature | `field_hub_feat_comp` | `text`   | What the competitor offers                                      |
| Status             | `field_hub_feat_status` | `select` | `win` (GrowReach wins), `neutral`, `lose` (Competitor wins)    |

### Card Sections That Show Only If Filled

| Section                | Condition                       |
| ---------------------- | ------------------------------- |
| Description paragraph  | `description` is not empty      |
| Price comparison block | `competitor_price` is not empty |
| Feature rows           | `features` repeater has rows    |
| Win message strip      | `win_message` is not empty      |
| Card variant color     | controlled by `variant` select  |

---

## Fetching Comparison Pages

To get the list of all comparison pages so you know what exists, call the custom REST endpoint:

```
GET {site_url}/wp-json/gr/v1/comparison-pages
```

**No authentication required.**

**Response example:**

```json
{
  "pages": [
    {
      "id": 123,
      "title": "Best Expandi Alternative",
      "competitor_name": "Expandi",
      "url": "https://growreach.app/comparison/best-expandi-alternative"
    },
    {
      "id": 456,
      "title": "Best Phantom Buster Alternative",
      "competitor_name": "Phantom Buster",
      "url": "https://growreach.app/comparison/best-phantom-buster-alternative"
    }
  ]
}
```

The `competitor_name` is extracted automatically from the page title (the part after "Best " and before " Alternative").

---

## How to Edit the Comparison Hub

### Step 1 — Get the Hub Page ID

The client provides the Comparison Hub WordPress page ID.

### Step 2 — Fetch Existing Comparison Pages

Call `GET /wp-json/gr/v1/comparison-pages` to see all active comparison pages and their IDs. This tells you how many competitor cards exist at that moment. The count changes as the client creates or removes comparison pages — always fetch fresh rather than relying on a hardcoded number.

### Step 3 — Load the Hub Page ACF Data

Call `GET /wp-json/wp/v2/pages/{hub_page_id}?acf=true` to get the current ACF values. The `hub_comparisons` field contains the saved override rows.

### Step 4 — Determine What to Add or Update

Call `GET /wp-json/gr/v1/comparison-pages` first — the number of competitor cards changes dynamically as the client creates or removes comparison pages. Do not assume a fixed count (e.g. "there are always 3 cards").

For each comparison page returned:

- Check if it already has an override row in `hub_comparisons` (matched by `page_id`)
- If not, add a new row with the next available `row-N` index
- Fill only the fields requested by the client
- All other fields remain empty/default — the card still shows even with zero ACF overrides

### Step 5 — Submit Updates

Send the updated ACF data via `POST /wp-json/wp/v2/pages/{hub_page_id}` with the `_acf_changed_fields`.

---

## Key Technical Notes

- **Auto-population:** The card list is built purely from `page-comparison.php` pages — no ACF row is needed to show a card
- **Linking is by page_id:** A card and its ACF override row are linked by the comparison page's ID, not by name
- **All fields optional:** Fill only what the client wants to change. Empty fields render nothing on the card
- **Features status values:** `win` = green check, `neutral` = gray dash, `lose` = red X
- **Competitor name:** Auto-generated from title. Set `competitor_name` in ACF only to override it
- **Card variants:** `blue` (default), `purple`, `green` — controls card accent color

---

## REST Endpoints Reference

| Endpoint                          | Method | Auth          | Description               |
| --------------------------------- | ------ | ------------- | ------------------------- |
| `/wp-json/gr/v1/comparison-pages` | GET    | None          | List all comparison pages |
| `/wp-json/gr/v1/verify-email`     | POST   | None          | Email gate verification   |
| `/wp-json/gr-articles/v1/create`  | POST   | Logged in     | Create article post       |

## Updating ACF Fields via WordPress REST API

The Comparison Hub ACF fields are saved via the standard WordPress REST API, not a custom endpoint. The AI should use `POST /wp/wp/v2/pages/{hub_page_id}` with ACF fields nested under an `acf` key.

### ACF REST API Format

When updating ACF fields via the WordPress REST API (`POST /wp-json/wp/v2/pages/{hub_page_id}`), wrap fields under an `acf` key using **field names** (not field keys). ACF's REST handler maps field names to keys internally.

**Top-level hero and CTA fields** (field names as JSON keys):
```
acf[hub_hero_badge]       = Compare and Switch
acf[hub_hero_title]       = GrowReach vs The Alternatives
acf[hub_hero_subtitle]    = See exactly why top LinkedIn creators...
acf[hub_trust_1]          = Enterprise-Grade Safety
acf[hub_trust_2]          = 100% Cloud-Based
acf[hub_trust_3]          = 24/7 Live Support
acf[hub_trust_4]          = Setup in 5 Minutes
acf[hub_cta_title]        = Stop Paying More for Less
acf[hub_cta_button_url]   = https://dashboard.growreach.app
```

**Comparison card rows** (`hub_comparisons` is an **array**, not a keyed object — ACF matches each item by position and `page_id`):

```json
"hub_comparisons": [
  {
    "page_id": 909,
    "competitor_name": "Lempod",
    "competitor_price": "$59/mo",
    "description": "Lempod is a LinkedIn automation tool...",
    "variant": "blue",
    "win_message": "GrowReach delivers 2x more features at half the price.",
    "features": [
      {"growreach_feature": "AI Comment Automation", "competitor_feature": "Basic pod engagement only", "status": "win"},
      {"growreach_feature": "Creator & Keyword Targeting", "competitor_feature": "Not available", "status": "win"}
    ]
  }
]
```

> **Important:** `page_id` is an integer (e.g. `909`). The `features` sub-repeater is also an array of objects with `growreach_feature`, `competitor_feature`, and `status` keys.

### Full Update Payload Example

```json
POST /wp-json/wp/v2/pages/1074
Authorization: Basic ...

{
  "acf": {
    "hub_hero_badge": "Compare and Switch",
    "hub_hero_title": "GrowReach vs The Alternatives",
    "hub_comparisons": [
      {
        "page_id": 909,
        "competitor_name": "Lempod",
        "competitor_price": "$59/mo",
        "win_message": "GrowReach delivers 2x more features at half the price.",
        "features": [
          {"growreach_feature": "AI Comment Automation", "competitor_feature": "Basic pod engagement only", "status": "win"}
        ]
      }
    ],
    "hub_cta_title": "Stop Paying More for Less",
    "hub_cta_button_url": "https://dashboard.growreach.app"
  },
  "_acf_changed_fields": ["hub_comparisons", "hub_cta_title"]
}
```

Use `_acf_changed_fields` to specify exactly which fields changed (ACF Pro requirement for REST saves).

---

## Example: Adding a New Competitor Card

> Client: "I just created a new comparison page for MeetAlfred. Please update the hub with the price and win message."

1. **Call `GET /wp-json/gr/v1/comparison-pages`** → find the new page, note its ID (e.g. `789`) and competitor name (`MeetAlfred`). The response also tells you the total number of cards currently on the hub.
2. **Load current hub ACF** → `GET /wp-json/wp/v2/pages/{hub_page_id}?acf=true`. The `hub_comparisons` field contains saved rows.
3. **Check `hub_comparisons`** — find if a row already exists for `page_id = 789`. If not, count existing rows to determine the next `row-N` index (e.g. if 4 rows exist, use `row-4`)
4. **Build the update payload** with only the fields requested — `hub_comparisons` is an array:
   ```json
   {
     "acf": {
       "hub_comparisons": [
         {
           "page_id": 789,
           "competitor_price": "$79/mo",
           "win_message": "GrowReach offers 3x more integrations at half the price."
         }
       ]
     },
     "_acf_changed_fields": ["hub_comparisons"]
   }
   ```
5. **Submit** via `POST /wp/wp/v2/pages/{hub_page_id}` with the payload above
6. **Result:** The hub dynamically picks up the MeetAlfred card (auto-generated from title) and applies the price + win message overrides from the matched row. There are now 5 cards total on the hub.

---

## File Locations

| File                                  | Purpose                                    |
| ------------------------------------- | ------------------------------------------ |
| `template-comparison-hub.php`         | Main hub template                          |
| `page-comparison.php`                 | Single comparison page template            |
| `functions/acf/comparison-hub.php`    | ACF field definitions for hub              |
| `functions/rest-comparison-pages.php` | REST endpoint for listing comparison pages |
