<img src="docs/icon.svg" width="96" alt="" align="right">

# WP Top Bar

A WordPress plugin that shows one or more information bars at the very top of the site, with texts, buttons and images, animations and separate values for tablets and phones.

![On the site: a bar with a text, two images and a button](docs/screenshot-site.png)

## Installation And Updates

1. Download `wp-top-info-bar.zip` from the latest [release](https://github.com/Andrusi4ka/WP-Top-Info-Bar/releases).
2. In WordPress go to `Plugins -> Add New -> Upload Plugin`, upload the zip and activate it.
3. Open `WP Top Bar -> Add Top Bar`, add a text, a button or an image, switch on `Enable bar` and publish.

Newer versions then appear under `Plugins` like any other update. Settings are stored in the database and are kept across updates.

To publish a version: raise `Version` and `WP_TOP_INFO_BAR_VERSION` in `wp-top-info-bar.php`, `Stable tag` and the changelog in `readme.txt`, regenerate `languages/wp-top-info-bar.pot`, commit, then push a tag `vX.Y.Z`. The release workflow builds `wp-top-info-bar.zip` and `update.json` (`.github/update-json.php`) and attaches both to the release. Sites read `update.json`, not GitHub's API, which allows only 60 requests an hour from one server. A git working copy is never offered updates.

## Purpose

The plugin is designed to display an information banner at the top of the site without manually editing the theme or templates.

It can be used for:

- promotions and discounts
- service announcements
- marketing banners
- short informational messages
- adding icons or decorative images next to the text

## Key Features

![The editor: the layout with its left, centre and right zones, and the live preview](docs/screenshot-editor.png)

- **Layout:** left, centre and right zones; drag texts, buttons and images between them. Each zone has its own width, background, spacing and animation.
- **Elements:** texts (WordPress editor, own size and colour), buttons (link, size, corners, style, colours) and images (size, margin, animation, delay, CSS class), each edited in its own dialog.
- **The bar:** background, bottom border, shadow, padding and margin, custom CSS classes and HTML `id`.
- **Animations** for the bar, each zone and each image, including a marquee, with a start delay. Switched off for visitors who ask for reduced motion.
- **Per screen:** desktop, tablet (up to 1024px) and phone (up to 767px) values for sizes, spacing and animations.
- **Live preview** in desktop, tablet and phone frames, with a developer mode showing padding and margins.

![All bars: priority, shortcode and an on / off switch for each](docs/screenshot-list.png)

- **Several bars**, each with its own priority (lower numbers appear higher), an on / off switch in the list, and cloning.
- **Shortcode:** `[wp_top_info_bar id="123"]` shows a bar anywhere on a page.

## Where It Shows

Published, enabled bars are shown through the theme's `wp_body_open` hook, above everything else. Most themes call it, Woodmart included; in a theme without it, use the shortcode.

Only administrators (`manage_options`) can edit the bars.

## Data

No tables of its own: each bar is a post of the type `wp_top_info_bar`, its settings are in the post's meta `_wp_top_info_bar_settings`. The single bar of versions before 4.0 is copied into the first new one; its old settings stay in the option `wp_top_info_bar_settings` as a backup. Deleting the plugin removes the bars and settings; images stay in the media library.

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).

## Technical Implementation

The plugin is built modularly:

- `wp-top-info-bar.php` — the bootstrap file of the plugin
- `includes/class-wp-top-info-bar.php` — initialization