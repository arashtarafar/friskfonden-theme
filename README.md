# Friskfonden theme

Standalone block theme for friskfonden.se. Client-specific: design tokens, patterns, template parts and templates. Reusable behaviour (organisation details, custom blocks, custom tables) lives in the **The Art: Set** plugin (`art-set`), which this theme expects to be active.

Requires WordPress 7.0+ (built and tested on 7.2) and PHP 8.1+.

## Layout

| Path | What it holds |
| --- | --- |
| `theme.json` | Design tokens: palette, fonts, font sizes, spacing, layout widths, element and block styles. Staff can adjust these in Site Editor > Styles. |
| `styles/blocks/` | Block style variations: paragraph `eyebrow`, `lead`; button `light`; group `card`, `card-tinted`, `notice`, `topic`; list `steps`. |
| `styles/sections/` | Section styles for full-width bands: `section-wash`, `section-hero`, `section-green`, `section-dark`. They recolour everything inside, links and buttons included. |
| `patterns/` | 16 section patterns (category *Friskfonden*) and 6 whole-page patterns with the prototype's copy (category *Friskfonden: hela sidor*). |
| `inc/markup.php` | Small helpers the patterns use to write block markup (`section()`, `columns()`, `topic()`, `accordion()`…), so each section type's markup lives in one place. |
| `parts/` | `review-banner` (delete at launch), `header`, `footer`. |
| `templates/` | `page` (no title, sections carry the H1), `page-with-title`, `home` (Aktuellt), `single`, `archive`, `search`, `404`, `index`. |
| `assets/css/theme.css` | The few rules theme.json cannot express (focus ring, active nav underline, step counters). |
| `assets/images/` | Placeholders only. Real photos and the logo go in the Media Library. |

## Working on it

- Change a colour, size or spacing in `theme.json` first. Only reach for `theme.css` when theme.json can't do it.
- New section: add `patterns/<slug>.php` with the header block (Title, Slug `friskfonden/<slug>`, Categories `friskfonden`). Build it from the helpers in `inc/markup.php`.
- Synced patterns (the green callout with overrides, contact details) cannot ship in theme files. Their markup ships as patterns here and they are created once on the site.
- Block markup must match what the editor saves, or the editor shows "This block contains unexpected content". After changing a helper, open a page using it in the editor and check for that warning.

## Deploy

Upload the folder to `wp-content/themes/friskfonden/` over SFTP, then purge SpeedyCache.
