# Configuration

This document covers environment variables and how to customize brand, shipping, payments, and other behaviour.

---

## Environment variables (`.env`)

### Application

| Variable | Description | Example |
|----------|-------------|---------|
| `APP_NAME` | Application name (used in layout, emails) | `"4BForte"` |
| `APP_ENV` | Environment (local, production) | `local` |
| `APP_DEBUG` | Show detailed errors (set `false` in production) | `true` |
| `APP_URL` | Full URL of the site (for links, assets) | `http://localhost:8000` |

### Database (MySQL)

| Variable | Description | Example |
|----------|-------------|---------|
| `DB_CONNECTION` | Driver | `mysql` |
| `DB_HOST` | Database host | `127.0.0.1` |
| `DB_PORT` | Port | `3306` |
| `DB_DATABASE` | Database name | `4bforte` |
| `DB_USERNAME` | Database user | `root` |
| `DB_PASSWORD` | Database password | `your_password` |

### Session

| Variable | Description | Example |
|----------|-------------|---------|
| `SESSION_DRIVER` | Where sessions are stored (file, database) | `database` |
| `SESSION_LIFETIME` | Session lifetime in minutes | `120` |

If `SESSION_DRIVER=database`, ensure migrations are run (the `sessions` table is required).

### Mail (optional)

| Variable | Description | Example |
|----------|-------------|---------|
| `MAIL_MAILER` | Driver (smtp, log) | `log` |
| `MAIL_HOST` | SMTP host | `smtp.mailtrap.io` |
| `MAIL_PORT` | SMTP port | `2525` |
| `MAIL_USERNAME` | SMTP user | — |
| `MAIL_PASSWORD` | SMTP password | — |
| `MAIL_FROM_ADDRESS` | From address for emails | `noreply@4bforte.com` |
| `MAIL_FROM_NAME` | From name | `${APP_NAME}` |

By default mail is logged only (`MAIL_MAILER=log`). Configure SMTP (or another driver) to send real emails (e.g. order confirmation).

---

## Customization

### Brand name

- **In views:** Search the project for **4BForte** (especially in `resources/views/`) and replace with your brand name.
- **In config:** Set `APP_NAME` in `.env` if you use it in the layout or emails.

### Shipping rules

Shipping cost is calculated in `app/Http/Controllers/CheckoutController.php`, method `store()`.

Current logic (example):

- Free shipping when subtotal ≥ $75.
- Otherwise flat rate (e.g. $9.99).

Edit the lines that set `$shippingCost` and `$total` to change thresholds and amounts. You can also add weight-based or zone-based logic in the same place.

### Payments

Checkout currently **does not** charge a payment gateway; it only creates the order. To add Stripe, PayPal, or another provider:

1. Install the provider’s Laravel package and add credentials to `.env`.
2. In `CheckoutController@store`:
   - After validating the request, create a payment intent/order with the provider.
   - Redirect the user to the provider’s checkout or show their form.
3. Use a **webhook** or **return URL** from the provider to:
   - Confirm payment.
   - Create or update the order (e.g. set status to “paid”).
   - Redirect the user to the confirmation page.

Keep existing validation (cart not empty, stock check) before creating the payment.

### Order statuses

Order status is a string. The admin panel uses: `pending`, `processing`, `shipped`, `delivered`, `cancelled`. To add or change statuses:

1. Update the dropdown in `resources/views/admin/orders/show.blade.php`.
2. Update the validation in `app/Http/Controllers/Admin/OrderController.php`, method `updateStatus()`: add allowed values to the `in:` rule.

### Sending order confirmation email

1. Configure mail in `.env` (see [Mail](#mail-optional)).
2. Create a Mailable (e.g. `php artisan make:mail OrderConfirmation`).
3. In `CheckoutController@store`, after creating the order and clearing the cart, send the email:
   ```php
   Mail::to($order->email)->send(new OrderConfirmation($order));
   ```

---

## File uploads (product images)

- Images are stored in `storage/app/public/products/` (via the `products` disk).
- The `public/storage` link (created by `php artisan storage:link`) points to `storage/app/public`, so URLs like `/storage/products/...` work.
- Max file size and allowed types can be enforced in `Admin\ProductController` (e.g. in the `validateProduct` or form request). Default Laravel limits apply unless overridden in `php.ini` or config.

---

## Next steps

- [Deployment](deployment.md) – Production setup and security
- [Development](development.md) – Local development and troubleshooting
