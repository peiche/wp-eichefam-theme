# Eiche Fam — WordPress block theme

A modern WordPress block theme for **eichefam.net**, built from the approved
mockups in the `eiche-fam-redesign-mockups` artifact, on the clean
[Block Theme Generator](https://fullsiteediting.com/block-theme-generator/)
"Basic" base. WordPress 6.9+, PHP 8.0+, `theme.json` v3. Straight CSS in
`style.css` and plain vanilla JavaScript — no TypeScript, no Sass, no
build step.

- **Theme name:** Eiche Fam
- **Slug / text domain:** `wp-eichefam-theme`
- **Repo:** `peiche/wp-eichefam-theme` — work in a PR, first commit squashed.
  PR #1 (`initial-build` → `main`) is the replacement version built on
  this generator base.

## What is in this theme

| Area | Implementation |
| --- | --- |
| Style | Oak by default (deep muted green `#1e4d38`, muted sage `#84b198`, warm brass `#b7791f` sparingly). Midnight and High Contrast in `styles/*.json`. |
| Masthead icon | Nucleo acorn, square 24×24, `currentColor`, stroke 2 — `assets/nucleo-acorn-24.svg` (verbatim copy of the supplied file) and `assets/nucleo-acorn-32.svg`. Brand line-height 1.1, icon −1px optical lift. All icons in the theme are square. |
| Templates | `templates/index.html`, `home.html`, `single.html`, `archive.html`, `page.html`, `search.html`, `404.html`, plus the generator's `no-title.html` custom template |
| Parts | `parts/header.html` (single flex row, brand left, nav right; no Contact in top nav), `parts/footer.html` (Contact in footer only, `peiche@gmail.com`) |
| Patterns | `patterns/diamond-collage.php` (homepage only, single diamond of 4 placeholder covers), `patterns/timeline.php` (Namine's Story), `patterns/contact.php`, `patterns/meet-the-eiches.php`, plus the generator's `patterns/comments.php` and `patterns/hidden-404.php` |
| Reading time | `functions.php` — `~200 words/minute`, no plugin. Shortcode `[reading_time]`, shown on its own block under the byline in `single.html`. |
| Breadcrumbs | `[eichefam_breadcrumbs]` — none on Home; Tag: Home / Tags / [tag]; Category: Home / Categories / [category]; Single: Home / [top category] / Title; Date: Home / March 2012; Author: Home / [author]. Current page is plain text, never a link; links are regular weight, underlined, full-strength ink. The "Categories" segment links to the blog page when one is set (WordPress has no categories index); "Tags" links home. |
| Site name | Dynamic everywhere — masthead via `[eichefam_brand]`, footer credit via `[eichefam_footer_credit]`. Nothing hard-codes "Eiche fam" as the site name (the name in `style.css` is theme metadata). In a test install it reads whatever Settings → General → Site Title says. |
| Categories / tags | Homepage and About show the dynamic top-five categories via `[eichefam_top_categories]` — count (`400+ posts`, rounded down to the nearest hundred) on the first category only. Category Archive filter is the top-five tags via `[eichefam_top_tags]` and `assets/js/category-filter.js`. Tag Archive has no live filter — the filter shortcode returns nothing there. Single Post lists **all** its tags via the Post Terms block. |
| Archives | Listings are title, date, excerpt only. Archive container is 1020px (pagehead stays 720px); each listing is a horizontal row — 118px × 74px left thumbnail, title above excerpt in the middle, short date in the right column — and rows are pinned to their grid columns, so posts with no featured image keep the same layout with an empty thumbnail column. Phone: 84px thumbnail, date under the excerpt. Home "Recent posts", the blog index, and search use a different stacked listing (thumbnail on top). Pagination is arrows only, with accessible names and a plain-text ellipsis. |
| Single post | Byline is two blocks: `By Paul Eiche · [date]` then `[reading_time]` on its own block. No category in the byline — it is in the breadcrumb. Comments block included (generator pattern). Prev/next cards stack full-width on mobile, with arrows. |
| Search | Empty search shows "No results found. Try a different search." |
| Accessibility | Headings h1 → h2 → h3 with no skips; skip link (WordPress adds one for block themes) and `<main>` in every template; dual-ring focus indicator (3:1); text contrast 4.5:1; post-title links and links in running text underlined at rest; navigation links (header, footer) NOT underlined at rest — they are identifiable by their nav context, spacing, and hover/focus underline — and underline on hover/focus; selected filter / current pagination page are **not** underlined (dark fill + checkmark / `aria-current`). |
| Filter | Plain vanilla JavaScript, no Interactivity API dependency. The pills are real links to the tag archives, so without JavaScript they still work as plain navigation; with JavaScript the click is intercepted and the list updates in place via the REST API. An earlier scaffold version depended on `wp-interactivity`, which WordPress does not register on the front end by default — that produced a PHP notice on every category archive. Do not re-add that dependency. |

## Local testing

1. Use [Local](https://localwp.com/) (Paul's setup: site at `http://wp.local/`)
   or WordPress Studio, WordPress 6.9+ / PHP 8.0+.
2. Clone the repo into `wp-content/themes/wp-eichefam-theme/` (or copy
   this folder there) and check out the `initial-build` branch.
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
  Patterns use placeholder covers — swap them in the editor. (The
  diamond rotation itself is a pattern note, not CSS — verify the
  diamond rendering in the editor before relying on it.)
- **Namine's approval** of their longer About bio wording.
- **Taxonomy recategorisation is a separate migration, NOT done by this
  theme.** Person categories Namine (1,976 posts) and Jessica (31) become
  tags; main topics (Accessibility, Heart Surgery, Adaptive Sports, School
  &amp; Homeschool, Travel &amp; Vacations, Friends &amp; Family, Thoughts,
  Web Development) are promoted from tags to categories, in a scripted
  bulk pass with 301 redirects from `/category/namine/` and
  `/category/jessica/` to their tag archives. Do not hand-edit 2,255 posts.
- **Category filter:** verify it in Local / WordPress Studio against real
  category/tag data before relying on it — it was rewritten as vanilla JS
  for this version and has not been run in WordPress yet.
- **Site Logo:** the masthead mark is the inline Nucleo acorn SVG in the
  `[eichefam_brand]` shortcode. To replace it, swap that SVG (keep it
  square, 24×24, `currentColor`).
- **Known gaps carried over:** the single-post byline author is hard-coded
  as "By Paul Eiche" (true for the live site, but not dynamic); the
  "Categories" breadcrumb segment links to the blog page, not a real
  categories index (WordPress has none).

## Development notes

- No secrets, API keys, or Appwrite IDs in this repo. Nothing here talks
  to Appwrite, Netlify, or the live site.
- Do not publish to Netlify and do not touch the live eichefam.net site
  from this repo.
- The old theme is Ankur (a child theme of it ran the live site). Ankur
  retires — this is a brand-new standalone block theme, not a child theme.
- This version replaces the hand-built scaffold that was PR #1's first
  three commits. The generator base is the clean starting point; the
  design was ported onto it, and the earlier scaffold's bugs (filter
  enqueue notice, filter pills on tag archives, no-image archive rows,
  empty "Tags" heading, missing comments block, missing empty-search
  message) were fixed in the port.
