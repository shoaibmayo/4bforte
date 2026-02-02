# Deployment

This document covers deploying 4BForte to a production server (e.g. Apache) and a short production checklist.

---

## Server requirements

- PHP 8.2+ with extensions: BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PCRE, PDO, Tokenizer, XML.
- MySQL 5.7+ or MariaDB.
- Composer (for deployment or build steps).
- Node.js & npm (for building assets, can be done locally and committed).

---

## Apache setup

### Document root

Point the **document root** of your vhost to the `public` folder of the project, **not** the project root.

**Example (Windows):**

```apache
DocumentRoot "C:/Apache24/htdocs/4bforte/public"
<Directory "C:/Apache24/htdocs/4bforte/public">
    AllowOverride All
    Require all granted
</Directory>
```

**Example (Linux):**

```apache
DocumentRoot /var/www/4bforte/public
<Directory /var/www/4bforte/public>
    AllowOverride All
    Require all granted
</Directory>
```

This ensures only `public/` is web-accessible; `.env` and application code stay outside the docroot.

### .htaccess

Laravel’s `public/.htaccess` enables URL rewriting so that all requests are handled by `index.php`. Keep `AllowOverride All` so `.htaccess` is applied.

---

## Production checklist

| Task | Description |
|------|-------------|
| **Environment** | Copy `.env.example` to `.env`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to your real URL. |
| **Key** | Run `php artisan key:generate` if not set. |
| **Database** | Set `DB_*` in `.env` and run `php artisan migrate --force`. |
| **Storage link** | Run `php artisan storage:link` so product images are served. |
| **Assets** | Run `npm run build` and deploy the `public/build` folder (or build on the server). |
| **Permissions** | Ensure `storage` and `bootstrap/cache` are writable by the web server. |
| **Caching** | Run `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache` (optional). |
| **Seeding** | Do **not** run `db:seed` in production unless you intend to reset/refill data. Create admin user manually or via a one-off script. |

---

## Security notes

- Set `APP_DEBUG=false` and `APP_ENV=production` in production.
- Keep `.env` out of version control and never commit secrets.
- Use HTTPS in production; set `APP_URL` to `https://...` and configure SSL in Apache.
- Restrict access to `/admin` if needed (e.g. IP allowlist, additional auth) at the server or application level.
- Keep Laravel and PHP dependencies updated for security fixes.

---

## Optional: deployment script

Example steps you might run on the server after each deploy (adjust paths and commands):

```bash
cd /var/www/4bforte
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
# If you build assets on the server:
# npm ci && npm run build
```

Run `php artisan storage:link` once; no need to repeat unless the link was removed.

---

## Next steps

- [Configuration](configuration.md) – Environment and customization
- [Development](development.md) – Local setup and troubleshooting
