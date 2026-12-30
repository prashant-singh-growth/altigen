# Altigen Digital — Custom WordPress Theme

A custom-built WordPress theme for the Altigen website, converted directly from the static design references (`index.html` and `schools.html`).

## Theme Details

- **Theme Name:** Altigen Digital
- **Folder Name:** `altigen-digital`
- **Text Domain:** `altigen-digital`
- **Description:** A custom-built WordPress theme for the Altigen website.
- **Version:** `1.0.0`

## Structure

```text
altigen-digital/
├── style.css              # WordPress theme metadata & :root brand color variables
├── functions.php          # Theme setup, menu registration, asset enqueueing, favicon tags
├── index.php              # Fallback WordPress template
├── header.php             # Reusable global header
├── footer.php             # Reusable global footer
├── front-page.php         # Homepage template
├── page-schools.php       # Schools page template (Template Name: Schools)
├── screenshot.png         # Theme preview thumbnail
├── template-parts/
│   ├── hero-media.php        # Reusable hero background video & overlays
│   ├── hero-pause-button.php # Reusable hero video pause/play control button
│   └── section-faq.php       # Reusable FAQ accordion (split & centered layouts)
├── css/
│   ├── header-footer.css  # Base, header, and footer styles
│   ├── components.css     # Shared hero, button, FAQ, and animation styles
│   ├── homepage.css       # Homepage-only styles
│   └── schools.css        # Schools-only styles
├── js/
│   ├── header-footer.js   # Header dropdown & mobile menu close behavior
│   ├── hero-video.js      # Shared hero background video pause/play control
│   └── homepage.js        # Legacy homepage hero toggle copy (superseded by hero-video.js)
├── assets/
│   ├── images/            # Global shared logos (logo.webp, logo-light.webp)
│   ├── homepage/
│   │   ├── images/        # Homepage images & posters
│   │   └── videos/        # Homepage videos & captions
│   ├── templates/
│   │   └── schools/
│   │       ├── images/    # Schools page images & posters
│   │       └── videos/    # Schools page videos
│   ├── icons/
│   ├── fonts/
│   └── favicon/           # favicon.ico, PNG icons, apple-touch-icon, 512px site icon
└── README.md
```

## Brand Color Variables

All brand colors, neutrals, surfaces, typography, layout widths, and derived translucent overlay/shadow tokens are defined under `:root` in `style.css`. Updating any primary hex token in `style.css` (e.g., `--color-navy-deep`, `--color-navy`, `--color-blue`, `--color-cyan`, `--color-cyan-light`) updates every stylesheet automatically via CSS `color-mix()`.

## Media Assets

All media files use descriptive, SEO-friendly filenames inside `altigen-digital/assets/`:

### Homepage Videos (`assets/homepage/videos/`)
- `hero-customer-engagement-background.mp4` — Homepage hero background video
- `altigen-our-story.mp4` — Homepage "Our story" 90-second film
- `altigen-our-story.en.vtt` — English WebVTT captions for the "Our story" film

### Homepage Images (`assets/homepage/images/`)
- `hero-background-poster.jpg` — Homepage hero video poster
- `altigen-our-story-poster.jpg` — Homepage "Our story" video poster
- `ai-voice-flow-background.jpg` — Homepage "Your path" section background
- `industry-schools.jpg` — Schools card image
- `industry-banks-credit-unions.jpg` — Banks & Credit Unions card image
- `industry-enterprise.jpg` — Enterprise card image
- `industry-government.jpg` — Government card image
- `customer-story-first-resource-bank.jpg` — Customer story image (First Resource Bank)

### Schools Template Videos (`assets/templates/schools/videos/`)
- `schools-hero-background.mp4` — Schools hero background video
- `schools-film-every-family-served.mp4` — Schools Film 1 ("Every family served", 1:17)
- `schools-film-meet-ai-agents.mp4` — Schools Film 2 ("Meet the AI agents: Iris, Rita and Max", 2:36)

### Schools Template Images (`assets/templates/schools/images/`)
- `schools-hero-poster.jpg` — Schools hero video poster
- `schools-morning-before.jpg` — Schools "7:45 a.m. today" comparison image
- `schools-morning-after.jpg` — Schools "7:45 a.m. with CoreInteract" comparison image
- `schools-film-every-family-served-poster.jpg` — Schools Film 1 poster
- `schools-film-meet-ai-agents-poster.jpg` — Schools Film 2 poster

### Logo Note
- `assets/images/logo.webp` is the unmodified source logo (dark text on transparent background).
- `assets/images/logo-light.webp` (and `logo-light.png`) is a white-text derivative created from `logo.webp` so the logo stays readable on the dark `#030E22` header and footer backgrounds. You may replace `logo-light.webp` if you prefer to supply the original `48cb149bae1597d382c684d8b281ee9a.png` logo asset.

## WordPress Activation

1. Ensure the `altigen-digital` folder sits directly inside `wp-content/themes/`.
2. Open **Appearance → Themes** in WordPress Admin and activate **Altigen Digital**.
3. Under **Settings → Reading**, keep your homepage display set to show the front page (`front-page.php` loads automatically for the site front page).
4. Create a page with slug `schools` (and/or select the **Schools** template under **Page Attributes → Template**) to use `page-schools.php`.
5. Optional: assign menus to **Header Utility Menu** and **Primary Navigation Menu** under **Appearance → Menus** (if unassigned, the header renders the default menu structure).
6. Optional: upload `assets/favicon/site-icon-512x512.png` under **Appearance → Customize → Site Identity → Site Icon** (otherwise the theme automatically outputs its built-in favicon tags).
