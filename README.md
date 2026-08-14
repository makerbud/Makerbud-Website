# MakerBud WordPress Theme

A custom WordPress theme for MakerBud website with bilingual support (EN/ES), SEO optimization, and Paid Memberships Pro integration.

## Features

- **Bilingual Support**: English and Spanish with browser locale detection
- **SEO Optimized**: Schema.org markup, Open Graph tags, FAQ schema for pricing queries
- **Paid Memberships Pro Integration**: Custom pricing display with language preservation
- **Modern Design**: Matches MakerBud app design system with Tailwind CSS
- **Responsive**: Mobile-first design with smooth animations
- **Accessible**: Semantic HTML5 and ARIA labels

## Installation

### Via FTP

1. Connect to your FTP server
2. Navigate to `/wp-content/themes/`
3. Upload the entire `makerbud-theme` folder
4. Log in to WordPress admin
5. Go to Appearance > Themes
6. Activate "MakerBud Theme"

### Via WordPress Admin

1. Compress the `makerbud-theme` folder into a ZIP file
2. Go to Appearance > Themes > Add New
3. Click "Upload Theme"
4. Select the ZIP file
5. Install and activate

## Required Plugins

- **Paid Memberships Pro** - For membership functionality
- **WPML** or **Polylang** - For advanced translation management (optional, theme has built-in translations)

## Configuration

### Membership Levels

Configure membership levels in Paid Memberships Pro:
1. Go to Memberships > Membership Levels
2. Create/edit levels with these descriptions (one per line):
   - Feature 1
   - Feature 2
   - Feature 3
   - etc.

The theme will automatically display these features in the pricing cards.

### Navigation Menus

1. Go to Appearance > Menus
2. Create menus for "Primary Menu" and "Footer Menu"
3. Add your desired pages
4. Save

### Custom Logo

1. Go to Appearance > Customize
2. Site Identity > Select Logo
3. Upload your logo (recommended: LogoWebsite7.png)

## Translation

The theme includes built-in translations for:
- English (en)
- Spanish (es)

Translations are managed in `inc/translations.php`. To add or modify translations:

1. Open `inc/translations.php`
2. Add your key to both `en` and `es` arrays
3. Use the `__t('your_key')` function in templates
4. Add `data-translate="your_key"` attribute to HTML elements

## Language Detection

The theme detects language in this order:
1. User preference (if logged in)
2. URL parameter (`?lang=en` or `?lang=es`)
3. Browser locale
4. Default: English

## SEO Features

### Schema Markup

The theme automatically generates:
- SoftwareApplication schema with pricing
- FAQ schema for pricing-related queries
- Organization schema

### Meta Tags

- Description
- Keywords (focused on pricing queries)
- Open Graph tags
- Twitter Card tags
- Canonical URLs
- Hreflang tags for languages

## Customization

### Colors

Edit the gradient colors in `style.css`:
```css
.gradient-bg {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

### Shortcodes

- `[language_switcher]` - Display language switcher
- `[makerbud_pricing]` - Display pricing cards

## File Structure

```
makerbud-theme/
├── style.css                    # Theme styles
├── functions.php                # Theme setup
├── header.php                   # Header template
├── footer.php                   # Footer template
├── front-page.php               # Landing page
├── index.php                    # Main index
├── page.php                     # Page template
├── single.php                   # Single post
├── 404.php                      # Error page
├── assets/
│   ├── css/                     # Custom CSS
│   ├── js/                      # JavaScript files
│   │   ├── main.js
│   │   ├── language-switcher.js
│   │   └── seo-schema.js
│   └── images/                  # Theme images
│       ├── LogoWebsite7.png
│       └── MainLogo.png
├── inc/
│   ├── translations.php         # Translation system
│   ├── seo.php                  # SEO functions
│   └── pmpro-integration.php    # Paid Memberships Pro
└── languages/                   # Translation files
```

## Support

For issues or questions, contact the MakerBud team.

## License

GNU General Public License v2 or later
