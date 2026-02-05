# News Portal CMS (Laravel 12)

![Project banner](https://dummyimage.com/1400x360/0f172a/ffffff.png&text=News+Portal+CMS)

![Laravel](https://img.shields.io/badge/Laravel-12-red?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.3-blue?style=flat-square)
![Database](https://img.shields.io/badge/Database-SQLite%2FMySQL%2FPostgres-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)
![Status](https://img.shields.io/badge/Status-Active-success?style=flat-square)

Production-ready, multi-role news portal CMS built with Laravel 12.  
Includes editorial workflow, SEO support, media library, and performance-friendly defaults.

---

## Features

| Module | Highlights |
| --- | --- |
| Editorial Workflow | Draft, review, scheduled, published, archived + author approval |
| Multi-Role Access | Admin, Managing Editor, Editor, Author, Contributor, Moderator |
| Media Library | Centralized uploads, metadata (alt, caption, source), picker |
| SEO | Slug management, OpenGraph/Twitter, JSON-LD NewsArticle |
| Sitemap | Standard sitemap + Google News sitemap for news channel |
| Performance | Cached routes/config/views, optimized images (WebP) |
| Analytics | Post view tracking, unique visitor counts |
| Admin Panel | Content moderation, user roles, taxonomy, reports |

---

## Tech Stack

- PHP 8.3
- Laravel 12
- Blade UI
- SQLite (default), MySQL/Postgres supported

---

## Quick Start (Windows / PowerShell)

```powershell
composer install
Copy-Item .env.example .env -ErrorAction SilentlyContinue
php -c php.ini artisan key:generate
php -c php.ini artisan migrate --seed
php -c php.ini artisan serve
```

Open: `http://127.0.0.1:8000`

---

## Local Accounts (Seeded)

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@portalberita.test` | `password` |
| Author | `penulis@portalberita.test` | `password` |

---

## Environment Notes (PHPRC / mbstring)

If PHP CLI doesn’t load `php.ini` automatically:

```powershell
$env:PHPRC=(Resolve-Path php.ini).Path
php artisan migrate
php artisan serve
```

Or explicitly:

```powershell
php -c php.ini artisan <command>
```

---

## Media Processing

- Raster images are resized to max width **800px**
- Converted to **WebP** when possible
- Metadata stored in `media_items`

---

## SEO & Social Sharing

Each article supports:

- Meta title / description
- OpenGraph + Twitter cards
- JSON-LD `NewsArticle` schema (headline, image, author, dates)
- Canonical URL
- News sitemap (Google News XML)

---

## Project Structure (Admin)

```
app/
  Http/Controllers/Admin/
  Services/Admin/
  Http/Requests/Admin/
resources/
  views/admin/
```

---

## Production Checklist

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

```powershell
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

To clear optimized caches:

```powershell
php artisan optimize:clear
```

---

## Roadmap Ideas

- Full media folder management
- RSS feed manager (publisher center ready)
- API for mobile (Sanctum)
- Advanced analytics (charts, cohorts)

---

## License

MIT License. See `LICENSE`.
