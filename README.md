# 4BForte – Clothing Brand E‑commerce

A full Laravel e‑commerce site for your clothing brand (Uniqlo-style): storefront, cart, checkout, and admin panel.

---

## Documentation

**Full documentation is in the [`docs/`](docs/) folder.** Use it as the main reference for setup, features, and usage.

| Document | Description |
|----------|-------------|
| [**Documentation index**](docs/README.md) | Hub for all docs and quick links |
| [Getting Started](docs/getting-started.md) | Requirements, installation, configuration, running the app |
| [Architecture](docs/architecture.md) | Project structure, models, services, routes |
| [User Guide](docs/user-guide.md) | Storefront: home, categories, products, cart, checkout, auth |
| [Admin Guide](docs/admin-guide.md) | Admin panel: dashboard, categories, products, orders |
| [Configuration](docs/configuration.md) | Environment variables, customization (brand, shipping, payments) |
| [Deployment](docs/deployment.md) | Apache setup, production checklist, security |
| [Development](docs/development.md) | Local development, troubleshooting, extending the project |

**First time?** Start with [Getting Started](docs/getting-started.md).

---

## Quick start

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Set DB_* in .env (MySQL), create database, then:
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Open **http://localhost:8000**. Admin: **/admin** (login as `admin@4bforte.com` / `password` after seeding).

---

## Default accounts (after seeding)

| Role     | Email               | Password  |
|----------|---------------------|-----------|
| Customer | `test@example.com` | `password` |
| Admin    | `admin@4bforte.com` | `password` |

---

## License

MIT (same as Laravel).
