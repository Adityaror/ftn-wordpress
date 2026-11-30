# FIX THE NOISE (FTN) — Custom WordPress Theme (`v2.0.0`)

A custom luxury-editorial WordPress theme engineered for **FIX THE NOISE (FTN)** professional audio cable manufacturing (instrument leads, Star-Quad XLR cables, multi-core stage snakes, AES/EBU digital interconnects, and bulk OEM assemblies).

Built with modular PHP templates, pre-compiled minified Tailwind CSS, interactive B2B RFQ drawers, a dedicated 10-product collection catalog (`page-products.php`), and **direct on-page visual editing inside the WordPress Customizer** (`Appearance → Customize`).

---

## 📸 Theme Showcase & Screenshots

### 1. Full-Bleed Hero Campaign Slideshow & Navigation
Sticky transparent-to-solid obsidian header (`#121212`), multi-level navigation dropdowns, looping background hero video with image fallbacks, technical specification bullets, and dual sharp-cornered CTAs.

![FIX THE NOISE Hero Campaign Slideshow](./screenshots/hero-slideshow.jpg)

---

### 2. Engineering Manifesto Showcase
Full-width copper shield engineering artwork paired with a floating warm parchment (`#FFF2DC`) brand manifesto card detailing 99.99% OFC conductors and 98% braided EMI shielding.

![FIX THE NOISE Engineering Manifesto](./screenshots/engineering-manifesto.jpg)

---

### 3. Dedicated Products Collection Page (`page-products.php`)
Separate navigated catalog page (`10 products`) featuring a `1800×446` collection banner, interactive **Price Range Slider** with explicit **`APPLY`** / **`Reset`** filtering (`MRP ₹1,850 – ₹18,900`), **Sort By** popover, and a responsive 3-column `4:5` portrait product grid with 10 unique studio cable photographs.

![FIX THE NOISE Dedicated Products Collection Page](./screenshots/products-collection-page.jpg)

---

## ✨ Key Features

### 1. Direct On-Page WordPress Customizer Visual Editor
- **Line-by-Line In-Place Text Editing:** Open **Appearance → Customize** and click directly on any heading, paragraph, badge, navigation label, price, or CTA on the live preview (`contenteditable`) to edit text inline — highlighted with cyan hover and yellow focus outlines, syncing straight to the top **Publish** button via `postMessage`.
- **Click-to-Replace Photos & Hero Video:** Click any product image, bento card, collection banner, or hero video directly on the page to focus its control inside **🖼️ Website Images & Media** and launch the WordPress Media Library uploader.
- **1-Click Customizer Page Switcher:** Switch seamlessly inside the Customizer sidebar between **🏠 Homepage** and **🔌 Products Page**.
- **Clean Sidebar Architecture:** Registers all editable settings dynamically without cluttering the Customizer sidebar, exposing dedicated **🖼️ Website Images & Media** and **📞 WhatsApp & Contact Settings** panels (`inc/customizer.php`).

### 2. Editorial Homepage (`front-page.php`)
- **Full-Bleed Hero Campaign Slideshow:** Looping MP4 background hero video (`gemini_generated_video_11bc067f_gwr_video_mvp.mp4`) with per-slide image fallbacks, dual slides, technical spec bullets, and progress bars.
- **Asymmetric 2-Column Bento Grid:** Five architecture category cards linking directly to the Products Collection page.
- **Engineering Manifesto:** Full-width showcase paired with a floating warm parchment (`#FFF2DC`) story card.
- **3-Tab Discover Collection:** Interactive 4-column `1:1` square product showcase (*Studio & Stage Assemblies*, *Multi-Core & Bulk OEM*, *Engineer Recommended*) with primary/hover image transitions and technical spec badges.
- **4-Step Manufacturing Craft Timeline:** Interactive step-by-step carousel (*01. OFC Conductor Drawing* to *04. Acoustic & QC Benchmark*).
- **Acoustic Benchmarks & Cable Foundry Lab:** Clickable engineering benchmark cards and facility image slideshow.

### 3. Dedicated Products Collection Page (`page-products.php`)
- **Separate Navigated Page:** Triggered from Header navigation, Hero primary CTA, Bento cards, and Footer links while keeping the Homepage layout completely untouched.
- **Collection Banner & Breadcrumb:** Full-width `1800×446` banner (`collection-banner-audio.jpg`) with floating breadcrumb (`Home / Flagship Audio Cable Edit 2026`).
- **Interactive Filter & Sort Meta Bar:**
  - Live visible product counter
  - **Price Range Slider** (`MRP ₹1,850 – ₹18,900`) paired with explicit **`APPLY`** & **`Reset`** actions
  - **Sort By** popover (*Best selling*, *Price, low to high*, *Price, high to low*)
- **3-Column `4:5` Portrait Catalog Grid:** 10 distinct audio cable studio product photos (zero duplicate images), desktop `+ Add to cart` hover reveal bar, mobile quick-buy bag button, net weights, and tax-inclusive MRP pricing.

### 4. Interactive Drawers & B2B RFQ Workflow
- **Sticky Obsidian Header (`header.php`):** Multi-level desktop flyout dropdowns, mobile accordion menu drawer, and solid header state on the Products page.
- **Cable Length Configurator & Slide-Out B2B Quote Drawer (`footer.php`):** Select required cable length/packaging before adding assemblies to the dual-column RFQ drawer with complementary cable suggestions, custom OEM jacket notes, and live quantity controls.
- **Technical Catalog Search Drawer:** Real-time filtering across assemblies, weights, and specifications.

### 5. Domain-Safe Routing & Caching Compatibility (`functions.php`)
- Automatically creates and assigns a published `Products` page with the `FTN Products Collection Page` template (`page-products.php`) on theme activation (`after_switch_theme`).
- Routes via native query parameters (`?page_id=XX&view=products`) with `query_vars` registration, canonical redirect bypass on the products route, and `DONOTCACHEPAGE` headers so navigation works reliably across live hosting environments.
- Automatically rewrites any legacy saved asset URLs to the active domain's `FTN_THEME_URI` inside `ftn_mod()`.

---

## 🛠️ Requirements & Stack

- **WordPress:** 6.0 – 6.7
- **PHP:** 7.4+
- **Frontend Styling & Scripts:** Pre-compiled minified Tailwind CSS (`assets/css/tailwind.css`), Google Fonts (`Cinzel`, `Playfair Display`, `Plus Jakarta Sans`, `Space Grotesk`), vanilla JavaScript (`assets/js/theme.js`, `assets/js/customize-preview.js`)

---

## 📁 Repository & Theme Structure

```text
wordpress-theme/
├── README.md                            # Theme documentation & screenshots
├── screenshots/                         # UI showcase screenshots
│   ├── hero-slideshow.jpg
│   ├── engineering-manifesto.jpg
│   └── products-collection-page.jpg
└── fix-the-noise/                       # Uploadable WordPress theme directory (v2.0.0)
    ├── style.css                        # Theme metadata & custom utility styles
    ├── functions.php                    # Theme setup, asset enqueueing, Products routing & data builder
    ├── header.php                       # Sticky navigation, multi-level flyouts & mobile drawer
    ├── front-page.php                   # Editorial Homepage template
    ├── page-products.php                # Dedicated 10-Product Collection Page template
    ├── footer.php                       # 4-column footer + Search, Length Spec & B2B RFQ drawers
    ├── index.php                        # WordPress fallback template
    ├── screenshot.png                   # Theme preview thumbnail in WP Admin
    ├── inc/
    │   └── customizer.php               # Customizer settings, Media controls & 1-click page switcher
    └── assets/
        ├── css/tailwind.css             # Compiled Tailwind CSS bundle
        ├── js/
        │   ├── theme.js                 # Sliders, tabs, price/sort filters, drawers & modals
        │   ├── customize-preview.js     # Direct on-page contenteditable & media uploader bridge
        │   └── customize-controls.js    # Customizer controls script
        ├── images/                      # Studio audio cable photography & section artwork
        ├── ftn-logo.png
        └── gemini_generated_video_11bc067f_gwr_video_mvp.mp4
```

---

## 🚀 Installation in WordPress

1. Compress the `fix-the-noise/` folder into `fix-the-noise.zip` (ensuring `fix-the-noise/style.css` is at the archive root).
2. In your WordPress Admin dashboard, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Upload the ZIP file, click **Install Now**, and click **Activate**.
4. *(Optional)* If upgrading on live hosting with a caching plugin (e.g., LiteSpeed Cache), click **Purge All Cache** after activation.
5. Open **Appearance → Customize** to edit any text or media directly on the Homepage or Products Page.
