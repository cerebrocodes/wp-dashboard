# WP Dashboard

A lightweight front-end dashboard plugin for WordPress. Display tabbed content anywhere with a simple shortcode. Tabs are managed as a custom post type and grouped by a custom taxonomy called "Dashboard".

## Features

- Custom post type **Tab** with support for title, editor, author, revisions, and REST API.
- Custom taxonomy **Dashboard** to group tabs.
- Meta box **Order of Appearance** – set a numeric order for tabs.
- Shortcode `[wp-dashboard slug="dashboard-slug"]` to output a tabbed interface.
- Clean, modern default design with vertical tabs (left sidebar) and responsive fallback.
- Style overrides via custom CSS folders.
- Debug logging with configurable levels.

## Requirements

- WordPress 5.0+
- PHP 7.2+

## Installation

1. Upload the `wp-dashboard` folder to `/wp-content/plugins/` or install via the WordPress plugin uploader.
2. Activate the plugin.
3. (Optional) Flush permalinks by visiting **Settings → Permalinks** and clicking Save.

## Usage

### Create Dashboards and Tabs

1. In the admin menu you’ll see **Tabs**. Click it to create a new tab.
2. Give the tab a title and content in the editor.
3. On the right side, find the **Dashboards** taxonomy box. Create or select a dashboard term (e.g., "Homepage").
4. In the **Order of Appearance** meta box (sidebar), enter a number – lower numbers appear first.
5. Publish the tab.

Repeat for as many tabs as needed, all assigned to the same dashboard.

### Shortcode

Place this shortcode in any post, page, or widget:

´´´[wp-dashboard slug="homepage"]´´´

Replace `homepage` with the slug of your dashboard term.

Optional parameters:

- `style` – name of a custom style folder inside `/styles/`. Example: `style="dark"`. Defaults to `default`.

## Customization

### Styles

The plugin looks for style files in:

wp-dashboard/styles/{style-name}/style.css
wp-dashboard/styles/{style-name}/script.js


If `script.js` is missing, the default script is used. To create a new style, duplicate the `default` folder, rename it, and modify the CSS.

### Tab Content

Tab content uses the WordPress editor – you can insert text, images, shortcodes, etc.

## Debugging

Define `WP_DASHBOARD_DEBUG_LEVEL` in `wp-config.php` (optional). Levels:

- `0` – Off (default)
- `1` – Errors only
- `2` – Info (e.g., tab loading failures)
- `3` – Trace (full detail)

Example:

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DASHBOARD_DEBUG_LEVEL', 3 );

Logs are written to wp-content/debug.log.
File Structure

wp-dashboard/
├── wp-dashboard.php
├── includes/
│   ├── class-wp-dashboard.php
│   └── class-post-types.php
├── styles/
│   └── default/
│       ├── style.css
│       └── script.js
├── languages/
│   └── wp-dashboard.pot
└── readme.txt

Changelog
0.0.1

    Initial release with custom post type, taxonomy, shortcode, and default vertical style.

License

GPL-2.0+ – see license.txt

