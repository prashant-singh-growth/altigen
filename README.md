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

## Required Media Assets

The source `index.html` references 11 files in `media/` that were not present in the starter folder. Add the original files at these locations inside `altigen-digital/` so all imagery and videos render:

### Videos (`assets/videos/`)
- `9c3d594acfef69f4fe83c20e44b013df.mp4` — Hero background video
- `a2b6871b946b0f559ff516fee506154c.mp4` — "Our story" 90-second film

### Images (`assets/images/`)
- `8152da7ccd7e8bc295827c6c265ede93.jpg` — Hero video poster
- `160f07d0a855e03c1db98d4da3893d6c.jpg` — "Our story" video poster
- `967937b9587d7e62155534fd30b587a9.jpg` — "Your path" section background
- `7e3fd9d4446ac61c880ca257a8e2338f.jpg` — Schools card image
- `5541824bcca55fe009270baaa1c53452.jpg` — Banks & Credit Unions card image
- `24df7db179f4203db109b068bee9fd49.jpg` — Enterprise card image
- `9f0834b10340347cb1bc9795ce78f676.jpg` — Government card image
- `df582f5da748b2c159289d92f726bf5e.jpg` — Customer story image (First Resource Bank)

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
