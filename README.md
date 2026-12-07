# Ebukamgor MedTech Ltd — Website

Corporate website and enquiry system for **Ebukamgor MedTech Ltd**, a healthcare and
medical technology company bridging advanced healthcare technologies and underserved
health systems in Nigeria and Africa.

> **Bridging Innovation. Improving Lives.**

Built with **Laravel 12** (PHP 8.2+). The site is server-rendered Blade with a custom
stylesheet, a lightweight session-based admin area, an enquiry pipeline, a subscriber
list, an insights (blog) system and a cookie-consent implementation.

---

## Features

| Area | Details |
|---|---|
| Public pages | Home, About, Solutions, Products, Gallery, Impact, Team, Partners, Insights (blog), Contact, Privacy, Terms, Cookies |
| Enquiry form | Three-section health-sector enquiry form (organisation, requirement, consent) with honeypot spam protection |
| Enquiry pipeline | Every enquiry is stored with a status (`new` / `in-progress` / `closed`) and worked through the admin area |
| Email | Office notification on each enquiry, welcome email to marketing opt-ins, newsletter broadcast, one-click unsubscribe |
| Admin area | `/admin` — dashboard with enquiry metrics, enquiry pipeline, subscribers, newsletter composer, insights CRUD and a page content manager |
| Page CMS | Every public page is editable from **Admin → Pages & Content**: headings, paragraphs, images, page SEO fields, add/reorder/delete content blocks |
| Equipment gallery | Public **Gallery** page showing the medical equipment the company supplies, filterable by category, with a lightbox. Managed from **Admin → Gallery** |
| Image management | Each image can be uploaded from the admin area **or** set with a full cloud/CDN URL — including gallery equipment photos |
| Cookie consent | Accept all / reject non-essential / manage preferences, stored in cookies and editable from the Cookie Notice page |
| Legal pages | Privacy Notice (including health-deployment data clauses), Terms & Conditions, Cookie Notice |
| Insights | Database-backed posts with slugs, published/draft state, and "send as email" to the subscriber list |

## Page content management (CMS)

The public pages are wired to an editable content system. Sign in at `/login`, open
**Pages & Content**, choose a page and edit its blocks. Changes are live immediately.

How it works:

- Pages and blocks are stored in the `pages` and `page_blocks` tables. The default copy
  for every block lives in [`app/Support/CmsDefaults.php`](app/Support/CmsDefaults.php),
  so the site still renders correctly before the CMS is seeded and when a block is
  deleted.
- `php artisan migrate --seed` (or `php artisan db:seed --class=CmsSeeder`) creates the
  pages and blocks without overwriting anything the client has already edited.
- Clearing a built-in block hides that text on the page. **Restore defaults** on the page
  editor brings the original copy back.
- Any block added from the admin area appears in an “Additional content” section at the
  bottom of that page. Blocks can be reordered with the arrow buttons and deleted.
- **Images** offer two routes: upload a file (stored under `public/uploads/cms/`) or paste
  a full URL for an image kept in cloud storage/CDN. Insight posts support the same two
  options (`public/uploads/posts/`), and gallery equipment photos the same two options
  (`public/uploads/gallery/`).

## Equipment gallery

The public **Gallery** page (`/gallery`) shows the equipment the company supplies. It is
made of two independent parts:

- **The photographs** live in the `gallery_items` table and are managed from
  **Admin → Gallery**: add, edit, hide/show, reorder (arrow buttons) and delete. Each
  item has a name, a category, a short description and a photo — uploaded from the
  computer or linked with a full cloud/CDN URL. Categories automatically become the
  filter buttons on the page, and the grid is a masonry layout with a click-to-zoom
  lightbox (arrow keys and Escape work too).
- **The page copy** (hero heading, intro, small print and CTA) is a normal CMS page under
  **Admin → Pages & Content → Equipment Gallery**.

`php artisan db:seed --class=GallerySeeder` loads the starting photograph set from
`public/images/site/equipment/`. Re-running it only fills gaps — items you edited or
deleted are left alone.

In production, make sure `public/uploads/` is writable by PHP and is preserved between
releases. Uploaded files are deliberately excluded from version control.

## Company content

Company identity, contact details and all structured content lists (focus areas,
products, service lines, values, team, target markets, form options) live in
[`config/company.php`](config/company.php). **Edit that file first** — the views read
from it, so a brand or content change is a single-file change.

Values that the client still needs to confirm are wrapped in `env()` so they can be
overridden from `.env` without touching code:

```
COMPANY_NAME="Ebukamgor MedTech Ltd"
COMPANY_EMAIL=info@ebukamgormedtech.com.ng
COMPANY_PHONE="+234 703 566 3653"
COMPANY_WHATSAPP=2347035663653    # digits only, drives the floating WhatsApp button
COMPANY_LINKEDIN=
COMPANY_X=
COMPANY_FACEBOOK=
COMPANY_INSTAGRAM=
```

The floating WhatsApp button on every public page reads `COMPANY_WHATSAPP`, and falls
back to `COMPANY_PHONE` when it is empty. Set either one and the button follows.

## Requirements

- PHP **8.2+** with `pdo_mysql` (or `pdo_sqlite`), `mbstring`, `openssl`, `curl`, `fileinfo`
- Composer
- MySQL (used locally) or SQLite

## Local setup

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open <http://127.0.0.1:8000>.

### Admin login

| | |
|---|---|
| URL | `/admin` (or `/login`) |
| Email | `info@ebukamgormedtech.com.ng` |
| Password | `Ebukamgor2026` |

> Change this password after the first login. To set a new one:
> ```bash
> php artisan tinker --execute="\App\Models\Admin::first()->update(['password'=>\Illuminate\Support\Facades\Hash::make('NewPassword123!')]);"
> ```

## Tests

```bash
php artisan test
```

The suite covers public page rendering, published/draft visibility, the enquiry form
(validation, storage, honeypot, consent → subscriber), the admin guard and login, the
enquiry pipeline, unsubscribe, and the initials helper. It runs against in-memory SQLite
with the array mailer, so no external services are needed.

## Project structure

| Path | Purpose |
|---|---|
| `routes/web.php` | All public, enquiry, unsubscribe and admin routes |
| `config/company.php` | Brand identity and structured content (single source of truth) |
| `resources/views/layouts/app.blade.php` | Site header, navigation and footer |
| `resources/views/pages/*.blade.php` | One file per page |
| `resources/views/admin/*.blade.php` | Admin dashboard and management screens |
| `resources/views/emails/*.blade.php` | Transactional email templates |
| `app/Http/Controllers/` | Page, enquiry, unsubscribe and admin controllers |
| `app/Support/Initials.php` | Team monogram helper |
| `public/css/style.css` · `responsive.css` | Base design system (layout, components) |
| `public/css/brand.css` | Ebukamgor MedTech brand layer (palette, typography, logo lockup, imagery) |
| `public/images/` | Logo mark, full logo, favicon and the local photography (`images/site/`, `images/site/equipment/`, `images/site/team/`) |
| `public/uploads/` | Admin image uploads (`cms/`, `posts/`, `gallery/`); must be writable and preserved on deploy |
| `app/Support/Cms.php` · `CmsDefaults.php` | CMS read layer and default page content |
| `app/Models/GalleryItem.php` | Equipment gallery items shown on the public Gallery page |
| `database/seeders/CmsSeeder.php` · `GallerySeeder.php` | Create the editable pages/blocks and the starting gallery items |
| `DEPLOYMENT.md` | Hosting and go-live guide |

## Design system

- **Primary:** `#0B4F6C` (deep marine blue) · **Accent:** `#14B8A6` (teal) · **Dark:** `#062A3A`
- **Typography:** Plus Jakarta Sans
- **Wordmark colours** follow the logo file: navy `#00204D`, green `#0A6E4B`
- The logo is the official client artwork. `public/images/logo-mark.png` is the mark cut
  from that artwork and is what the header, footer, loader and admin sidebar use; the
  wordmark is rendered as text in the page font so it stays sharp at any size and can
  invert on the dark footer and admin sidebar, where the mark sits on a white chip.
  `public/images/logo-full.png` is the complete artwork (mark, wordmark and tagline) and
  is used on the admin login screen. `public/images/favicon.png` is generated from the
  mark. Asset URLs carry a `?v=` timestamp so replacing a file busts the browser cache.

## Photography

The photographs in `public/images/site/` are sourced from [Pexels](https://www.pexels.com/license/)
and show Nigerian and African healthcare professionals and health settings. The Pexels
licence permits free commercial use and does not require attribution. Replace any image
from **Admin → Pages & Content** without touching code, and the equipment photographs
from **Admin → Gallery**. Per-file credits are listed in
[`public/images/site/CREDITS.md`](public/images/site/CREDITS.md).

## Documentation

Full technical documentation is shipped with the project and lives in the [`docs/`](docs/) folder:

| File | Contents |
|---|---|
| [`docs/Ebukamgor-MedTech-Documentation.pdf`](docs/Ebukamgor-MedTech-Documentation.pdf) | Complete technical documentation (architecture, data model, process flows, route reference, admin guide, installation, testing, deployment) — 15 pages |
| [`docs/erd.png`](docs/erd.png) · [`docs/erd.svg`](docs/erd.svg) | Entity relationship diagram of the seven application tables |
| [`docs/flow-enquiry.png`](docs/flow-enquiry.png) · [`docs/flow-enquiry.svg`](docs/flow-enquiry.svg) | Visitor enquiry process flow |
| [`docs/flow-content.png`](docs/flow-content.png) · [`docs/flow-content.svg`](docs/flow-content.svg) | Administration and content publishing process flow |
| [`docs/flow-architecture.png`](docs/flow-architecture.png) · [`docs/flow-architecture.svg`](docs/flow-architecture.svg) | System architecture and request lifecycle |
| [`docs/documentation.html`](docs/documentation.html) | Source for the PDF (regenerate with Chromium) |

The diagrams are available as both PNG (for embedding) and SVG (for editing). The PDF is the
authoritative, client-facing document.

See [DEPLOYMENT.md](DEPLOYMENT.md) for the go-live checklist.
