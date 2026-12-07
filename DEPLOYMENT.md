# Ebukamgor MedTech Ltd — Deployment Guide

This guide explains how to run the website locally and deploy it to a web host.
The site is a **Laravel 12 (PHP 8.2+)** application.

---

## What the site includes

| Feature | Where |
|---|---|
| Home, About, Solutions, Products, Impact, Team, Partners | `resources/views/pages/*.blade.php` |
| Insights (blog) | `/blog` and `/blog/{slug}` — managed in the admin area |
| Enquiry form | `/contact#enquiry-form` — saves to the database, creates a newsletter subscription when the visitor opts in |
| Enquiry pipeline | `/admin/contacts` — every enquiry has a status (`new`, `in-progress`, `closed`) and a detail page |
| Admin dashboard | `/admin` — enquiry metrics, top enquiry topics, subscriber counts, insights |
| Admin login | `/login` |
| Newsletter | `/admin/newsletter` — compose and send; or send an insight post as an email |
| Email unsubscribe | One-click unsubscribe link in every outbound email |
| Cookie consent | Banner with Accept All / Reject Non-Essential / Manage Preferences, editable from `/cookies` |
| Legal pages | `/privacy` (includes health-deployment data clauses), `/terms`, `/cookies` |

---

## Requirements

- PHP **8.2 or higher** with extensions: `pdo_mysql` (or `pdo_sqlite`), `mbstring`, `openssl`, `curl`, `fileinfo`
- Composer
- A database: **MySQL** (used in local development) or **SQLite** (zero-config, works on most shared hosts)

---

## Running locally

```bash
# from the project root
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open <http://127.0.0.1:8000>.

Local configuration for MySQL (create the database first in phpMyAdmin):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ebukamgor_medtech
DB_USERNAME=root
DB_PASSWORD=
```

**Admin login:** `http://127.0.0.1:8000/admin`

| | |
|---|---|
| Email | `info@ebukamgormedtech.com.ng` |
| Password | `Ebukamgor2026` |

> Change this password after first login. To set a new one run:
> `php artisan tinker --execute="\App\Models\Admin::first()->update(['password'=>\Illuminate\Support\Facades\Hash::make('NewPassword123!')]);"`

---

## Before you go live — content checklist

All company details and structured content live in
[`config/company.php`](config/company.php). Confirm or update:

1. **Phone number** — `+234 703 566 3653`, set in `config/company.php`.
   Override with `COMPANY_PHONE` in `.env` if it changes.
2. **WhatsApp number** — `2347035663653`, set in `config/company.php` and overridable
   with `COMPANY_WHATSAPP` in `.env` (digits only in international format, no `+`,
   no spaces). It drives the floating WhatsApp button on every public page and the
   pre-filled chat message.
3. **Email address** — `info@ebukamgormedtech.com.ng`, set in `config/company.php`.
   Override with `COMPANY_EMAIL` in `.env`. This is also the admin login address.
4. **Social handles** — `COMPANY_LINKEDIN`, `COMPANY_X`, `COMPANY_FACEBOOK`,
   `COMPANY_INSTAGRAM`. Empty values are hidden automatically; nothing is broken
   while they are blank.
5. **Office hours** — `hours` in the config. It appears in the footer and in the
   Office Information card next to the map on the contact page.
6. **Team photographs** — headshots for the founder and the three team members are
   in `public/images/site/team/`. Replace them in
   **Admin → Pages & Content → Our Team** by uploading a new photo or pasting a full
   image URL for each member. The home page uses the same photos automatically.
7. **Equipment gallery** — the public **Gallery** page lists the equipment the company
   supplies, with category filters and a lightbox. Photographs live in
   `public/images/site/equipment/` (loaded by `php artisan db:seed --class=GallerySeeder`)
   and are managed from **Admin → Gallery**, either by uploading a file or pasting a full
   cloud/CDN URL. Photos that are not yet confirmed should be hidden rather than deleted,
   and the page's small print should stay until specifications are published.
8. **Legal review** — have the Privacy Notice and Terms & Conditions reviewed before
   publication; they are drafted but not legally certified.
9. **Photography** — the site ships with licensed Pexels photography in
   `public/images/site/` showing Nigerian and African health professionals and health
   equipment. Replace any image from **Admin → Pages & Content** or **Admin → Gallery**,
   either by uploading a file or pasting a full cloud/CDN URL.

---

## Deploying to your web host (cPanel / shared hosting)

1. **Upload the project** to your hosting account.
2. **Point your domain's document root at the `public` folder** of the project.
   - In cPanel: *Domains → Manage → Document Root* → set it to `.../public`
   - This is important — it keeps your code and `.env` private.
3. **Install dependencies** (via SSH or the host's Terminal):
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. **Create `.env`** from `.env.example` and set:
   - `APP_ENV=production`, `APP_DEBUG=false`
   - `APP_URL=https://yourdomain.com`
   - `APP_NAME="Ebukamgor MedTech"`
   - Database — either `DB_CONNECTION=sqlite`, or MySQL:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_db_name
     DB_USERNAME=your_db_user
     DB_PASSWORD=your_db_password
     ```
   - Mail — the site sends from a Gmail account using SMTP (**use an app password, never
     your normal password**):
     ```
     MAIL_MAILER=smtp
     MAIL_HOST=smtp.gmail.com
     MAIL_PORT=587
     MAIL_SCHEME=smtp
     MAIL_USERNAME=your.address@gmail.com
     MAIL_PASSWORD=<gmail app password>
     MAIL_FROM_ADDRESS=your.address@gmail.com
     MAIL_FROM_NAME="Ebukamgor MedTech Ltd"
     ```
     `MAIL_SCHEME=smtp` (not `MAIL_ENCRYPTION`) is the correct Laravel 12 setting for
     Gmail on port 587 — STARTTLS is negotiated automatically. Enquiry notifications go
     to `MAIL_FROM_ADDRESS`.
     For a branded sending address, use a transactional email provider instead of a
     personal Gmail account.
5. **Generate the key and migrate:**
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
6. **Optimise for production:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
7. **Permissions:** `storage/`, `bootstrap/cache/` and `public/uploads/` must be
   writable by PHP. Keep `public/uploads/` between releases so client uploads survive
   deployments.
8. **Test after deploy:** submit the enquiry form once and confirm the email arrives,
   then log in to `/admin`, open **Pages & Content**, change a heading and save it.
   Confirm the change appears on the live page, then upload an image and confirm it
   renders.

If mail fails, the error is written to `storage/logs/laravel.log` and the website keeps
working — enquiries are still saved.

---

## How the features work

### Enquiry pipeline
- A visitor submits the enquiry form; the submission is stored with status `new`.
- The office receives an email notification.
- In `/admin/contacts` the team can search, filter by status, open the detail page,
  reply by email, and move the enquiry to `in-progress` or `closed`.

### Newsletter subscription
- A visitor who ticks the second consent box becomes an **active subscriber** and
  receives a welcome email with an unsubscribe link.
- The first consent box (Privacy Notice) is **required** before the form can be sent.

### Sending updates
1. Log in at `/admin`.
2. **Newsletter** → subject + message → **Send**. This emails every active subscriber.
3. Or use **Insights → Send as Email** to email a post to all active subscribers.
4. Every email includes an unsubscribe button.

### Unsubscribe
- The unsubscribe link opens a confirmation page. Confirming stops all future marketing
  email. The subscriber can re-subscribe later through the enquiry form.

### Cookies
- First visit shows the cookie banner: **Accept All / Reject Non-Essential / Manage Preferences**.
- Choices are stored as cookies (`em_consent`, `em_analytics`, `em_preferences`,
  `em_marketing`) and can be changed at any time from the Cookie Notice page.

---

## Important files

| File | Purpose |
|---|---|
| `config/company.php` | Brand identity, contact details and all structured content |
| `routes/web.php` | All website and admin routes |
| `resources/views/layouts/app.blade.php` | Site header, navigation, footer |
| `public/css/brand.css` | Brand layer: palette, typography, logo lockup, imagery |
| `public/images/` | `logo-mark.png` (mark), `logo-full.png` (complete logo), `favicon.png`, and the local photography |
| `app/Http/Controllers/` | Application logic |
| `database/migrations/` | Database tables |
| `database/seeders/DatabaseSeeder.php` | Admin account and starter insights |
