# SHOP.CO Mobile Homepage Theme — WordPress Developer Assignment

A production-ready, dynamic custom WordPress theme built from Figma mobile design specifications. Designed for non-technical business users to easily manage site content directly from the WordPress Admin Dashboard without editing code.

---

## 🌟 Overview & Key Features

- **Exact Figma Mobile Implementation**: Pixel-accurate recreation of the mobile homepage from the Announcement Bar through the New Arrivals section.
- **100% Dynamic CMS Control**: Announcement text, hero banner (heading, subheading, button text/link, image), brand logos, and WooCommerce product collections are all editable from the WP Admin dashboard.
- **Advanced Custom Fields (ACF) Integration**: Automatically registers field groups programmatically on theme activation (`functions.php`) with an `acf-export.json` fallback.
- **Native Meta Box Fallback**: Built-in PHP fallback ensures CMS editing functionality works even without the ACF plugin.
- **WooCommerce Product Category Integration**: Select any product collection/category in WP Admin, and the 2 product cards under New Arrivals update dynamically with live prices, ratings, discount badges, and sale prices.
- **Lightweight & Performant**: Zero heavy JS frameworks. Built using semantic HTML5, modern CSS flexbox/grid, and Vanilla JavaScript.

---

## 🛠️ Technology Stack

- **CMS**: WordPress (v6.0+)
- **Templating**: Custom PHP Theme Engine (`front-page.php`, modular `template-parts/`)
- **Styling**: Vanilla CSS3 (Custom properties, Mobile-first responsive design)
- **Scripting**: Vanilla JavaScript (Mobile drawer menu, announcement bar dismiss)
- **Dynamic Content**: Advanced Custom Fields (ACF PRO or Free)
- **E-Commerce**: WooCommerce (Product catalog & taxonomy management)

---

## 📁 Theme Directory Structure

```text
shopco-mobile-theme/
├── style.css                 # Theme header metadata & reset styles
├── functions.php             # Enqueues, theme support, ACF fields & meta fallbacks
├── index.php                 # Fallback main template
├── front-page.php            # Homepage master template
├── header.php                # Head, Announcement Bar & Mobile Header
├── footer.php                # Site footer & wp_footer() call
├── screenshot.png            # WP Admin theme preview thumbnail
├── acf-export.json           # ACF Field Group JSON export for manual import
├── README.md                 # Complete documentation & setup guide
├── .gitignore                # Git exclusions (logs, node_modules, configs)
│
├── assets/
│   ├── css/
│   │   └── main.css          # Mobile-first CSS styling rules
│   ├── js/
│   │   └── main.js           # Mobile menu & interactive handlers
│   └── images/
│       ├── hero-banner.png   # Hero section fashion model image
│       ├── product-tshirt.png# Product 1 demo asset
│       ├── product-jeans.png # Product 2 demo asset
│       └── brands/           # Monochrome brand SVG vectors
│           ├── versace.svg
│           ├── zara.svg
│           ├── gucci.svg
│           ├── prada.svg
│           └── calvin-klein.svg
│
└── template-parts/
    ├── announcement-bar.php  # Top announcement bar template
    ├── hero.php              # Hero banner section with stats & decorative stars
    ├── brands.php            # Dynamic brand logo repeater section
    └── new-arrivals.php      # 2-product WooCommerce category grid
```

---

## 🚀 Local Setup Instructions

### 1. WordPress Environment Setup
1. Launch your local WordPress server tool (e.g., **LocalWP**, **XAMPP**, or **MAMP**).
2. Create a clean WordPress site (e.g., `http://shopco.local`).
3. Copy or clone this `shopco-theme` folder into your site's theme directory:
   `wp-content/themes/shopco-theme/`

### 2. Required Plugins Installation
In WordPress Admin -> **Plugins** -> **Add New**:
1. **Advanced Custom Fields (ACF)** (Free or PRO) — *Required for repeater and field UI*.
2. **WooCommerce** — *Required for e-commerce products & categories*.

### 3. Theme Activation & Reading Settings
1. Go to **Appearance -> Themes** in WP Admin.
2. Locate **SHOP.CO Mobile Theme** and click **Activate**.
3. Create a new Page titled **Home** in **Pages -> Add New**. Set template to **Default** or **Custom Mobile Homepage**.
4. Go to **Settings -> Reading**:
   - Set **Your homepage displays** to **A static page**.
   - Select **Home** as the Homepage.
   - Save changes.

---

## 🎛️ CMS Field Structure & WP Admin Guide

When editing the **Home** page in WP Admin, the **HOMEPAGE CONTENT (SHOP.CO)** panel appears with 4 organized tabs:

### 1. Announcement Tab
- `announcement_text` *(Textarea)*: Edit top black bar text & link.

### 2. Hero Banner Tab
- `hero_heading` *(Text)*: Main bold headline (e.g. `FIND CLOTHES THAT MATCHES YOUR STYLE`).
- `hero_subheading` *(Textarea)*: Paragraph description text.
- `hero_button_text` *(Text)*: CTA button text (e.g. `Shop Now`).
- `hero_button_link` *(URL/Text)*: Target URL for button.
- `hero_image` *(Image)*: Upload custom hero fashion image.

### 3. Brand Logos Tab
- `brand_logos` *(Repeater)*:
  - **Brand Name** *(Text)*
  - **Brand Logo / Icon** *(Image)*
  - **Brand Link** *(URL)*
  - *Click "+ Add Brand" to add a brand, or click trash icon to remove a brand.*

### 4. New Arrivals Tab
- `new_arrivals_collection` *(Select)*: Choose any WooCommerce Product Category.

---

## 🛍️ How New Arrivals Works

1. The theme queries products from WooCommerce using `WP_Query` filtered by the selected category in `new_arrivals_collection`.
2. It fetches **exactly 2 product cards** for mobile display.
3. Card data is dynamically retrieved from actual WooCommerce product fields:
   - Featured Image
   - Product Title & Permalink
   - Price & Sale Price (`$120`, `$240`)
   - Original Price (`$260`) & Discount Badge (`-20%`)
   - Star Ratings (`4.5/5`)
4. **Fallback Mechanism**: If WooCommerce is not active or no products exist, the theme automatically renders 2 demo products matching the Figma specs (`T-SHIRT WITH TAPE DETAILS` and `SKINNY FIT JEANS`).

---

## 🧪 Admin Testing Workflow

Verify dynamic content updates by completing the following tests:

| Test Case | Admin Action | Expected Frontend Result |
|---|---|---|
| **1. Announcement** | Change text in Announcement tab | Top black bar updates instantly upon refresh |
| **2. Hero Banner** | Update Hero Heading & Image | New heading & fashion photo display in hero |
| **3. CTA Link** | Change Hero Button Link | Clicking "Shop Now" navigates to new target |
| **4. Add Brand** | Add 6th brand in Repeater | Brand bar displays 6 logos dynamically |
| **5. Remove Brand** | Delete a brand row | Brand automatically disappears from bar |
| **6. Category Change**| Select new WooCommerce Category | New Arrivals 2 product cards update to match category |

---


