# BRIX AI: Bundles & Upsells website

Marketing site for the BRIX AI Shopify app, with a PHP + MySQL CMS (CMS arrives in Phase 3).

PHP 8.2, no framework, no Composer, no build step: the same conventions as the other BRIX
PHP projects. A small front controller and router give clean URLs.

## Run it locally

```bash
cp .env.example .env            # then adjust if needed
php -S localhost:8080 -t public router.php
```

Open http://localhost:8080. On XAMPP, `php` is `C:\xampp\php\php.exe`.

`SHOW_DRAFTS=true` in `.env` shows draft articles with a "Draft" label. Keep it `false` in production.

## Where things live

```
public/              web root (the only folder a server should expose)
  index.php          front controller
  assets/            css/app.css, js/app.js, fonts (Poppins), img, vendor/gsap
  uploads/           media; script execution disabled by .htaccess
app/
  Core/              Router, View, Config
  Controllers/       Site, Post (blog, guides, tutorials), CaseStudy
  Views/             layouts, partials, sections (homepage), pages
  Content.php        read access to content (seed files now, MySQL from Phase 3)
  Support/           Schema (JSON-LD), Markdown (case study importer)
config/              app.php, routes.php, env.php
database/
  seeds/             content.php (homepage copy from preview.html, menus, plans, FAQ),
                     posts.php (draft articles), case_studies.php (generated)
  import/            case_studies.php: imports the thebrix.io case studies from Markdown
router.php           routing for PHP's built-in server
```

## Pages

`/`, `/features`, `/pricing`, `/how-to-use`, `/case-studies`, `/case-studies/{slug}`, `/blog`, `/guides`,
`/tutorials` (each with `/{slug}`, `/category/{slug}`, `/tag/{slug}` and `?q=` search),
`/contact`, `/about`, `/privacy`, `/terms`, and a 404 page.

## Live widget demo

The homepage hero and feature cards are working copies of the BRIX widgets (cart drawer with
upsell, bundle builder, packs, Frequently Bought Together, AI offer). They share one demo cart.
The cart has a rewards progress bar (free shipping, a free gift, 10% off) that unlocks as
visitors add items, with upsell suggestions tagged when they would unlock the next reward.
The cart is kept for the browser session.

- Products, prices and offers: `database/seeds/demo.php`
- Product photos: `public/assets/img/demo/` (sample products from Shopify's mock.shop demo
  catalog "Routine Counter", a fictional store). Replace them with your own demo store before launch.
- Discounts in the demo are demo values. Merchants set their own in the app.

## Content rules

- Homepage copy comes word for word from `preview.html`.
- `/features` and `/pricing` copy comes word for word from `features.html` and `pricing.html`
  (`features_page` and `pricing` in `database/seeds/content.php`). Plan names on the homepage
  feature cards and FAQ follow the same plans.
- Nothing is invented. Empty settings (install link, social links, legal pages) hide their
  element on the live site; in local mode, unset social icons show as dashed placeholders.
- Sections for testimonials and logos stay hidden until there is at least one entry.

## Re-importing case studies

```bash
php database/import/case_studies.php "C:/xampp/htdocs/brix_website/thebrix_website/docs/case-studies"
```

## Status

- Phase 1 (analysis and design): done.
- Phase 2 (frontend): done. All pages, sections, animations and responsive layouts.
- Phase 3 (backend): next. MySQL schema and installer, admin sign-in, CMS for every content
  type, media uploads, and the contact and newsletter endpoints (`POST /contact`, `POST /newsletter`).
