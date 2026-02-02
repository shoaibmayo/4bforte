# Getting Started

This guide walks you through requirements, installation, configuration, and running the 4BForte e-commerce application.

---

## Requirements

| Requirement | Notes |
|------------|--------|
| **PHP** | 8.2 or higher |
| **Composer** | For PHP dependencies |
| **Node.js & npm** | For frontend assets (Vite) |
| **Database** | **MySQL 5.7+** or **MariaDB** recommended. SQLite works if `pdo_sqlite` is enabled in `php.ini`. |

If `php artisan migrate` fails with **"could not find driver"**, use MySQL (see [Configuration](#configuration)) or enable the SQLite extension in `php.ini`.

---

## Installation

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Install Node dependencies

```bash
npm install
```

### 3. Environment file

- If there is no `.env` file, copy from `.env.example`:
  ```bash
  cp .env.example .env
  ```
- Generate the application key:
  ```bash
  php artisan key:generate
  ```

### 4. Create the database (MySQL)

Create a database for the project:

```bash
mysql -u root -p -e "CREATE DATABASE 4bforte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Or create it in phpMyAdmin / MySQL Workbench with the same name.

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Seed sample data (optional but recommended)

Creates categories, sample products with variants, and default user accounts:

```bash
php artisan db:seed
```

### 7. Storage link (for product images)

Required so uploaded product images are served from `public/storage`:

```bash
php artisan storage:link
```

### 8. Build frontend assets

**Production:**

```bash
npm run build
```

**Development** (with hot reload):

```bash
npm run dev
```

Keep this running in a separate terminal while developing.

---

## Configuration

### Database (MySQL)

Set these in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=4bforte
DB_USERNAME=root
DB_PASSWORD=your_password
```

Replace `your_password` with your MySQL password.

### Application URL

For local development with `php artisan serve`:

```env
APP_URL=http://localhost:8000
```

If you use Apache and a different URL (e.g. `http://4bforte.test`), set `APP_URL` to that value.

### App name (optional)

```env
APP_NAME="4BForte"
```

See [Configuration](configuration.md) for more options.

---

## Running the application

**Option A – PHP built-in server**

```bash
php artisan serve
```

Then open: **http://localhost:8000**

**Option B – Apache**

Point the document root of your vhost to the `public` folder (e.g. `C:\Apache24\htdocs\4bforte\public`). See [Deployment](deployment.md) for details.

---

## Default accounts (after seeding)

| Role     | Email               | Password  |
|----------|---------------------|-----------|
| Customer | `test@example.com`  | `password` |
| Admin    | `admin@4bforte.com`  | `password` |

Use the **admin** account to access the admin panel at **/admin**.

---

## Next steps

- [User Guide](user-guide.md) – How to use the storefront
- [Admin Guide](admin-guide.md) – How to use the admin panel
- [Architecture](architecture.md) – How the project is structured
