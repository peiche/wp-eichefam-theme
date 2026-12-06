# Eiche Fam — WordPress block theme

A modern WordPress block theme for **eichefam.net**, built from the approved
mockups in the `eiche-fam-redesign-mockups` artifact. WordPress 6.9+,
PHP 8.0+, `theme.json` v3, `@wordpress/scripts` for linting.

- **Theme name:** Eiche Fam
- **Slug / text domain:** `wp-eichefam-theme`
- **Repo:** `peiche/wp-eichefam-theme` (public, blank to start; work in a PR,
  first commit squashed)

## What is in this theme

| Area | Implementation |
| --- | --- |
| Style | Oak by default (deep muted green `#1e4d38`, muted sage `#84b198` in dark contexts, warm brass/amber sparingly). Midnight and High Contrast in `styles/*.json`. |
| Masthead icon | Nucleo acorn, square 24×24, `currentColor`, stroke 2 — `assets/nucleo-acorn-24.svg` (verbatim copy of the supplied file) and `assets/nucleo-acorn-32.svg`. Brand line-height 1.1, icon −1px optical lift. All icons in the theme are square. |
| Templates | `templates/index.html`, `home.html`, `single.html`, `archive.html`, `page.html`, `search.html`, `404.html` |
| Parts | `parts/header.html` (no Contact in top nav), `parts/footer.html` (Contact in footer only, `peiche@gmail.com`) |
| Patterns | `patterns/diamond-collage.php` (homepage only, single diamond of 4 images), `patterns/timeline.php` (Namine's Story), `patterns/contact.php`, `patterns/meet-the-eiches.php` |
| Reading time | `functions.php` — `~200 words/minute`, no plugin. Shortcode `[reading_time]`, shown on its own block under the byline in `single.html`. |
| Breadcrumbs | `[eichefam_breadcrumbs]` — none on Home; Tag: Home / Tags / [tag]; Category: Home / Categories / [category]; Single: Home / [top category] / Title. Current page is plain text, never a link; links are regular weight, underlined, full-strength ink. |
| Categories / tags | Homepage and About show the dynamic top-five categories via `[eichefam_top_categories]` — count (`400+ posts`, rounded down to the nearest hundred) on the first category only. Category Archive filter is the top-five tags via `[eichefam_top_tags]` and `assets/js/category-filter.js` (Interactivity API, degrades to tag-archive links). Tag Archive has no live filter. Single Post lists **all** its tags via the Post Terms block. |
| Archives | Listings are title, date, excerpt only. Thumbnails top-aligned. Pagination is arrows only, with accessible names and a plain-text ellipsis. |
| Single post | Byline is two blocks: `By Paul Eiche · [date]` then `[reading_time]` on its own block. No category in the byline — it is in the breadcrumb. Prev/next cards stack full-width on mobile. |
| Accessibility | Headings h1 → h2 → h3 with no skips; skip link and `<main>` in every template; dual-ring focus indicator (3:1); faded/clay text darkened to pass 4.5:1; post-title links underlined at rest; selected filter / current pagination page are **not** underlined (dark fill + checkmark / `aria-current`); footer links regular weight, underlined. |

## Local testing

1. Install [WordPress Studio](https://wordpress.com/studio/) (or a local
   WordPress 6.9+ / PHP 8.0+ install).
2. Copy this folder into `wp-content/themes/wp-eichefam-theme/` (or clone
   the repo there).
3. Activate the theme in a test site first. Do **not** activate it on the
   live site until Paul is happy with it as a whole.
4. The live site has a theme tester plugin installed, so visitors still see
   the old theme while the new one is tested.
5. Lint before committing:
   ```bash
   npm install
   npm run lint:js
   npm run lint:css
   npm run lint:php
   ```

## Still pending (not in this theme)

- **Real photos:** diamond collage photos ("how it started" / "where we
  are now") and a "where we are now" featured image for Namine's Story.
  Patterns use placeholder covers — swap them in the editor.
- **Namine's approval** of their longer About bio wording.
- **Taxonomy recategorisation is a separate migration, NOT done by this
  theme.** Person categories Namine (1,976 posts) and Jessica (31) become
  tags; main topics (Accessibility, Heart Surgery, Adaptive Sports, School
  &amp; Homeschool, Travel &amp; Vacations, Friends &amp; Family, Thoughts,
  Web Development) are promoted from tags to categories, in a scripted
  bulk pass with 301 redirects from `/category/namine/` and
  `/category/jessica/` to their tag archives. Do not hand-edit 2,255 posts.
- **Category filter:** the Interactivity API filter in
  `assets/js/category-filter.js` is a first implementation — verify it in
  WordPress Studio against real category/tag data before relying on it.
- **Site Logo:** the masthead mark is an inline Nucleo acorn SVG in
  `parts/header.html`. To replace it, swap that SVG (keep it square,
  24×24, `currentColor`).

## Development notes

- No secrets, API keys, or Appwrite IDs in this repo. Nothing here talks
  to Appwrite, Netlify, or the live site.
- Do not publish to Netlify and do not touch the live eichefam.net site
  from this repo.
- The old theme is Ankur (a child theme of it ran the live site). Ankur
  retires — this is a brand-new standalone block theme, not a child theme.
