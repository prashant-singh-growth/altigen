# Altigen Digital — Custom WordPress Theme

A custom-built WordPress theme for the Altigen website, converted directly from the static `index.html` design reference.

## Theme Details

- **Theme Name:** Altigen Digital
- **Folder Name:** `altigen-digital`
- **Text Domain:** `altigen-digital`
- **Description:** A custom-built WordPress theme for the Altigen website.
- **Version:** `1.0.0`

## Structure

```text
altigen-digital/
├── style.css              # WordPress theme metadata
├── functions.php          # Theme setup, menu registration, asset enqueueing, favicon tags
├── index.php              # Fallback WordPress template
├── header.php             # Reusable global header
├── footer.php             # Reusable global footer
├── front-page.php         # Homepage template
├── screenshot.png         # Theme preview thumbnail
├── css/
│   ├── header-footer.css  # Base, header, and footer styles
│   └── homepage.css       # Homepage-only styles
├── js/
│   ├── header-footer.js   # Header dropdown & mobile menu close behavior
│   └── homepage.js        # Hero background video pause/play control
├── assets/
│   ├── images/            # Logos and homepage images
│   ├── videos/            # Homepage videos
│   ├── icons/
│   ├── fonts/
│   └── favicon/           # favicon.ico, PNG icons, apple-touch-icon, 512px site icon
└── README.md
```

## Media Assets

All homepage media files use descriptive, SEO-friendly filenames inside `altigen-digital/assets/`:

### Videos (`assets/videos/`)
- `hero-customer-engagement-background.mp4` — Hero background video
- `altigen-our-story.mp4` — "Our story" 90-second film
- `altigen-our-story.en.vtt` — English WebVTT captions for the "Our story" film

### Images (`assets/images/`)
- `hero-background-poster.jpg` — Hero video poster
- `altigen-our-story-poster.jpg` — "Our story" video poster
- `ai-voice-flow-background.jpg` — "Your path" section background
- `industry-schools.jpg` — Schools card image
- `industry-banks-credit-unions.jpg` — Banks & Credit Unions card image
- `industry-enterprise.jpg` — Enterprise card image
- `industry-government.jpg` — Government card image
- `customer-story-first-resource-bank.jpg` — Customer story image (First Resource Bank)

### Logo Note
- `assets/images/logo.webp` is the unmodified source logo (dark text on transparent background).
- `assets/images/logo-light.webp` (and `logo-light.png`) is a white-text derivative created from `logo.webp` so the logo stays readable on the dark `#030E22` header and footer backgrounds. You may replace `logo-light.webp` if you prefer to supply the original `48cb149bae1597d382c684d8b281ee9a.png` logo asset.

## WordPress Activation

1. Ensure the `altigen-digital` folder sits directly inside `wp-content/themes/`.
2. Open **Appearance → Themes** in WordPress Admin and activate **Altigen Digital**.
3. Under **Settings → Reading**, keep your homepage display set to show the front page (`front-page.php` loads automatically for the site front page).
4. Optional: assign menus to **Header Utility Menu** and **Primary Navigation Menu** under **Appearance → Menus** (if unassigned, the header renders the exact default menu structure from `index.html`).
5. Optional: upload `assets/favicon/site-icon-512x512.png` under **Appearance → Customize → Site Identity → Site Icon** (otherwise the theme automatically outputs its built-in favicon tags).
# altigen
