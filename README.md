# Vee Restaurant

A production-quality restaurant management website built with PHP 8, MySQL,
vanilla ES6 JavaScript and a premium, hand-crafted UI (no Bootstrap templates).

## Requirements

- XAMPP: PHP 8.0+ and MySQL/MariaDB running.
- A browser served from `http://localhost/restaurant`.

## Quick Start

1. Copy this project into `C:\xampp\htdocs\restaurant`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open `http://localhost/restaurant/` in your browser.

The **first-time installation wizard** runs automatically at
`http://localhost/restaurant/install/` and guides you through:
database connection + environment, restaurant details, the first administrator
account, and an optional logo. On completion it builds the tables, seeds only
the essential records (roles, default categories, settings, your admin user),
marks the app as installed and signs you in to the admin dashboard.

- Admin panel: `http://localhost/restaurant/admin/login.php`

> The installer refuses to run a second time. To re-run it (reset), delete
> `config/installed.lock` (and optionally `config/local.php`, which holds your
> DB credentials).

### Manual setup (alternative)
1. Import the database: phpMyAdmin → "New" → name it `restaurant`,
   or run `mysql -u root < database/restaurant.sql`.
2. Set your DB credentials in `config/local.php` (see `config/local.example.php`)
3. Run the installer once as above, or add an `installed.lock` marker manually.

## Project Structure

```
restaurant/
├── admin/             # Admin panel (Phase 5)
├── assets/
│   ├── css/           # stylesheet(s)
│   ├── js/            # main.js + page scripts
│   ├── images/        # static images
│   └── icons/         # favicon / brand SVGs
├── config/
│   ├── config.php     # env + app constants
│   └── database.php   # PDO connection (singleton)
├── includes/
│   ├── header.php     # shared <head>
│   ├── navbar.php     # sticky navigation
│   ├── footer.php     # footer + scripts
│   ├── nav-links.php  # single source of menu links
│   ├── functions.php  # helpers (escape, CSRF, flash...)
│   └── settings.php   # setting() loader
├── uploads/
│   ├── menu/
│   └── gallery/
├── database/
│   └── restaurant.sql # schema + demo seed data
├── index.php          # home
├── about.php          # story page
├── menu.php
├── gallery.php
├── events.php
├── reviews.php
├── reservation.php
├── contact.php
├── privacy.php        # legal pages
├── terms.php
├── .htaccess          # Apache hardening + caching
└── README.md
```

## Build Phases

1. **Phase 1 (done)** — structure, database, config, shared layout.
2. **Phase 2 (done)** — homepage, responsive UI, animations.
3. **Phase 3 (done)** — menu (Swiper sliders) + admin CRUD.
4. **Phase 4 (done)** — reservations, contact, gallery, testimonials, events.
5. **Phase 5 (done)** — authentication, admin dashboard, CRUD modules.
6. **Phase 6 (done)** — optimisation, security hardening, deployment.

## Security (Phase 6 additions)

- HTTP security headers on every response (CSP, `X-Frame-Options`,
  `X-Content-Type-Options`, Referrer-Policy, Permissions-Policy, HSTS over HTTPS).
- `config/local.php` for production secrets (git-ignored) — see
  `config/local.example.php`. Set `IS_DEBUG = false` in production.
- Upload directory cannot execute scripts (`uploads/.htaccess`); `config/`,
  `includes/` and `database/` are blocked from web access (root `.htaccess`).
- Login brute-force protection: 5 failed attempts lock out for 15 minutes, plus
  dummy-hash verification to prevent user enumeration via timing.
- Admin-editable URLs (social links, map embed) are restricted to `http(s)://`,
  preventing `javascript:` injection.

## Deployment

Production checklist (see `config/local.example.php`):

```bash
cp config/local.example.php config/local.php
# edit local.php: IS_DEBUG=false, real DB host/user/pass, APP_URL
```

- **Apache / XAMPP**: keep the project in `htdocs`, ensure `AllowOverride All`
  is enabled for the vhost so the bundled `.htaccess` applies.
- **nginx** (no `.htaccess`): replicate the deny rules in your server block —
  deny `/config`, `/includes`, `/database`, disable directory listing, and serve
  only static files from `/uploads`.
- Enable HTTPS so the HSTS header is sent and the session cookie is `secure`.
- Import `database/restaurant.sql` then change the default admin password.

## Security Notes

- All DB access uses **PDO prepared statements** (emulation disabled).
- Output escaped with `e()` (`htmlspecialchars`) to prevent XSS.
- CSRF tokens used on every form.
- Passwords hashed with `password_hash` (bcrypt).
- Sessions use HttpOnly + SameSite cookies.

## Database

Normalised InnoDB schema with foreign keys and indexes. Tables: roles, users,
menu_categories, menu_items, reservations, messages, gallery, testimonials,
newsletter, events, settings, activity_logs.