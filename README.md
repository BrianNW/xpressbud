# Xpressbud — WordPress theme

Dark, animated redesign of [xpressbud.to](https://xpressbud.to/) as a classic WordPress theme.
Flashy by design: page-load curtain, masked word reveals, velocity-reactive marquee tickers,
scroll-linked reveals (both directions), 3D tilt + spotlight cards, magnetic buttons, parallax,
smoke & falling-leaf particles, age gate, cursor glow, back-to-top progress ring, and a
circle-reveal mobile menu.

- **Theme folder:** `wp-content/themes/xpressbud/`
- **Uploadable zip:** `xpressbud-theme.zip` (build instructions below)
- **Static preview:** run any web server in this folder and open `preview.html`

## Quick start

1. Zip the `wp-content/themes/xpressbud` folder (see "Building the zip") — or use the provided `xpressbud-theme.zip`.
2. WP Admin → Appearance → Themes → Add New → Upload Theme → choose the zip → Install → **Activate**.
3. On activation the theme:
   - creates a static **Home** page and sets it as the front page,
   - imports the bundled **products, shelves and reviews** into the sidebar managers,
   - loads every image/copy default so the homepage renders complete.
4. Appearance → Customize → **Xpressbud Settings**:
   - **Shop / menu URL** — where every "Shop now" button and unlinked product card goes (default `/shop/`).
   - **Contact email** — header/footer + "Email us" buttons.
   - **Free shipping threshold** — used in the top bar and copy (`175`).
   - **19+ age gate** — one-time legal-age overlay; disable if not wanted.
   - **Legal age** — `19` (BC/ON), `18` (AB) or `21` (QC).
   - **Social share image** — og:image fallback (a bundled banner is used otherwise).
5. Optionally set a **Site Icon** (Customizer → Site Identity) and **custom logo** — bundled
   favicon/logo are used until then.
6. If the homepage 404s: Settings → Reading → "A static page" → choose **Home**.

A branded **Xpressbud → Guide** page appears in the WP sidebar with all of this, plus the full
ACF field reference.

## Editing content (no code)

Render priority everywhere: **ACF fields → sidebar managers → bundled defaults** (`inc/defaults.php`).

### Products manager (sidebar)
`Products` post type + `Product Shelves` taxonomy (Best Sellers, New Arrivals — seeded).
Each product: **title** = name, **featured image** = photo, **meta box** = price, category
label (Indica/Edibles/…), badge (Sale / New / $79 oz), link (defaults to shop URL).
Tick the shelf, set the **Order** box, publish — it shows on the homepage instantly.

### Reviews manager (sidebar)
`Reviews` post type: **title** = reviewer name, **editor** = review text, meta = star rating
(1–5) + context line ("Verified buyer", product name).

### ACF
Field groups are **registered in code** (`inc/acf-fields.php`) — nothing to import:

| Group | Shows on | Contents |
|---|---|---|
| Homepage content | static front page | Tabbed fields for every section: top bar, hero (incl. image + stats), both shelf headings, quality statement, experience + 4 features, reviews heading, 3 order steps, dispensary + 4 bullets, 5 FAQs, final CTA, SEO |
| Shelf overrides | front page (ACF Pro) | `product` repeater (section/name/cat/price/badge/link/image) and `review` repeater (quote/author/context/rating) — override the managers when filled |
| Site Settings | "Site Settings" admin page | site name, contact email, footer tagline/blurb/domains |
| SEO | every page & post | meta title + description |

Markup carries `data-acf="field"` / `data-acf-repeater="name"` labels matching these names.

## Homepage sections

Hero (badge, split headline, stats, photo arch + rotating "free 1/8th" seal + floating chips) →
ticker bands → **Best sellers** → quality statement photo band → experience/features →
**customer reviews** → how-to-order timeline → **New arrivals** → dispensary category bento +
why-choose-us → FAQ accordion → order CTA → footer.

## SEO

- Per-page title, meta description, canonical, Open Graph, Twitter cards, geo tags.
- JSON-LD: `Store` (logo, email, offer catalog, Canada-wide `areaServed`), `WebSite`,
  `FAQPage` (from the homepage FAQs), `ItemList` (homepage products), `BreadcrumbList`.
- Defers meta output to Yoast / Rank Math / AIOSEO / SEOPress / The SEO Framework when detected
  (schema still prints).
- Hero image preload, deferred JS, WebP sub-sizes for uploads, emoji/generator tags removed,
  users excluded from `wp-sitemap.xml`.

## File map

```
xpressbud/
├── style.css            # theme header + all styles/animations
├── functions.php        # bootstrap (requires inc/*)
├── index.php / 404.php / front-page.php / header.php / footer.php
├── inc/
│   ├── helpers.php      # xb_field/xb_home/xb_option/xb_opt, icons, buttons, images
│   ├── defaults.php     # all bundled copy + default products/reviews/categories
│   ├── setup.php        # supports, enqueues, Customizer settings, favicon
│   ├── acf-fields.php   # ACF groups registered in code
│   ├── products.php     # Products CPT + Product Shelves taxonomy + meta boxes
│   ├── reviews.php      # Reviews CPT + meta boxes
│   ├── seed.php         # one-click import + Home page + front-page setting
│   ├── seo.php          # meta tags + JSON-LD schema
│   └── theme-guide.php  # branded "Xpressbud Guide" admin page
├── template-parts/      # hero, ticker, products, quality, experience,
│                        # reviews, how-to-order, dispensary, faq, cta
└── assets/
    ├── js/main.js       # animation engine (reveals, marquee, tilt, gate…)
    └── img/             # logo, favicons, banners, hero photo, product shots
```

## Building the zip (Windows)

`Compress-Archive` and `tar` produce zips WordPress refuses. Use `System.IO.Compression`:

```powershell
Add-Type -AssemblyName System.IO.Compression.FileSystem
$src = "<repo>\wp-content\themes\xpressbud"; $dst = "<repo>\xpressbud-theme.zip"
if (Test-Path $dst) { Remove-Item $dst }
$zip = [System.IO.Compression.ZipFile]::Open($dst, "Create")
Get-ChildItem -Recurse -File $src | % {
  $rel = "xpressbud/" + ($_.FullName.Substring($src.Length + 1) -replace "\\", "/")
  [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $rel) | Out-Null
}
$zip.Dispose()
```

## Notes

- No local PHP lint was possible — run `php -l` on first deploy if available.
- Product/category links default to `/shop/` and the site's own URL structure
  (`/79oz/`, `/edibles/`, `/concentrates/`…) — they 404 unless those pages exist.
- Images are the site's own assets, downloaded and bundled for offline rendering.
