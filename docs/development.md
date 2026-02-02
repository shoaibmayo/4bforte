# Development

This document covers local development workflow and troubleshooting for 4BForte.

---

## Local development workflow

### 1. Clone and install

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure `.env` (database, `APP_URL`). Create the database and run:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 2. Run the app

**Terminal 1 – Laravel:**

```bash
php artisan serve
```

**Terminal 2 – Frontend (optional, for hot reload):**

```bash
npm run dev
```

Open http://localhost:8000. If you use `npm run dev`, Vite will serve and hot-reload CSS/JS.

### 3. Build for production-style testing

```bash
npm run build
```

Then run the app as above. Assets will be loaded from `public/build`.

---

## Code style and tools

- **PHP:** Laravel Pint is included. Run `./vendor/bin/pint` to fix style.
- **Blade/JS:** No enforced formatter; keep existing style consistent.

---

## Running tests

```bash
php artisan test
```

Default Laravel test suite is present; you can add feature tests for cart, checkout, and admin in `tests/Feature/`.

---

## Troubleshooting

### "could not find driver" when running migrations

- **Cause:** PHP is missing the PDO driver for your database.
- **Fix:**  
  - For **MySQL:** Install the `pdo_mysql` extension and enable it in `php.ini`.  
  - For **SQLite:** Use MySQL instead (recommended), or enable `pdo_sqlite` in `php.ini`.  
  - Set the correct `DB_*` values in `.env` and run `php artisan migrate` again.

### 404 on all routes (except `/`)

- **Cause:** Web server is not redirecting requests to `public/index.php`.
- **Fix:**  
  - **Apache:** Set document root to the `public` folder and ensure `AllowOverride All` so `public/.htaccess` is used.  
  - **php artisan serve:** Use the URL printed by the command (e.g. http://localhost:8000).

### Styles or JavaScript not loading

- **Cause:** Assets not built or wrong `APP_URL`.
- **Fix:**  
  - Run `npm run build` (or keep `npm run dev` running).  
  - Set `APP_URL` in `.env` to the URL you use (e.g. `http://localhost:8000`).  
  - Hard-refresh the browser (Ctrl+F5) to avoid cached old assets.

### Product images return 404

- **Cause:** `public/storage` link missing or broken.
- **Fix:** Run `php artisan storage:link`. On Windows, run the terminal as Administrator if the command fails. Ensure `storage/app/public` exists.

### 403 on `/admin`

- **Cause:** Logged-in user is not an admin.
- **Fix:** Log in with a user that has `is_admin = 1` (e.g. `admin@4bforte.com` after seeding). To make another user admin, set `is_admin = 1` in the `users` table.

### Cart empty after login

- **Cause:** Session driver or cart merge issue.
- **Fix:**  
  - If using `SESSION_DRIVER=database`, run `php artisan migrate` so the `sessions` table exists.  
  - Clear browser cookies for the site and log in again.  
  - Check that `CartService` and session are not cleared elsewhere (e.g. custom middleware).

### "419 Page Expired" on forms

- **Cause:** CSRF token missing or session expired.
- **Fix:** Refresh the page and submit again. Ensure layout includes `<meta name="csrf-token" content="{{ csrf_token() }}">` and that forms use `@csrf`. If using a different domain or port for frontend, configure CSRF allowed origins in Laravel.

### Changes to `.env` not applied

- **Cause:** Config is cached.
- **Fix:** Run `php artisan config:clear` and reload the app.

---

## Extending the project

- **New payment gateway:** See [Configuration → Payments](configuration.md#payments).
- **New order status:** See [Configuration → Order statuses](configuration.md#order-statuses).
- **Email notifications:** See [Configuration → Sending order confirmation email](configuration.md#sending-order-confirmation-email).
- **New admin section:** Add routes under the `admin` prefix with `auth` and `admin` middleware; add a controller and views; link from `resources/views/layouts/admin.blade.php`.

---

## Documentation index

- [Getting Started](getting-started.md)
- [Architecture](architecture.md)
- [User Guide](user-guide.md)
- [Admin Guide](admin-guide.md)
- [Configuration](configuration.md)
- [Deployment](deployment.md)
