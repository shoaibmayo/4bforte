# Architecture

This document describes the project structure, models, services, routes, and data flow of 4BForte.

---

## Project structure

```
4bforte/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Web controllers
│   │   │   ├── Admin/            # Admin panel controllers
│   │   │   ├── AuthController.php
│   │   │   ├── CartController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── HomeController.php
│   │   │   └── ProductController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/                   # Eloquent models
│   ├── Providers/
│   └── Services/
│       └── CartService.php       # Cart logic (session/user, merge)
├── config/                       # Laravel config files
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Sample data
├── docs/                         # Documentation (this folder)
├── public/                       # Web root (point Apache here)
├── resources/
│   ├── css/
│   ├── js/
│   └── views/                    # Blade templates
│       ├── admin/
│       ├── auth/
│       ├── layouts/
│       └── partials/
├── routes/
│   └── web.php                   # All web routes
└── storage/                      # Logs, cache, uploads
```

---

## Models and relationships

| Model | Purpose | Key relationships |
|-------|---------|--------------------|
| **User** | Customer or admin | `orders`, `cart` |
| **Category** | Product category (can have parent) | `parent`, `children`, `products` |
| **Product** | Sellable item | `category`, `variants` |
| **ProductVariant** | Size/color/stock per product | `product` |
| **Cart** | Shopping cart (session or user) | `user`, `items` |
| **CartItem** | Line in cart | `cart`, `productVariant` |
| **Order** | Placed order | `user`, `items` |
| **OrderItem** | Line in order | `order`, `product` |

### Data flow

- **Cart:** Guest cart is stored by `session_id`; logged-in user cart by `user_id`. On login, session cart is merged into the user cart via `CartService`.
- **Checkout:** Cart items are copied into `orders` and `order_items`; variant `stock` is decremented; cart is cleared.
- **Product display price:** Product has `price` and optional `sale_price`. Variant can override with `price_override`; otherwise uses product’s current price (sale if set).

---

## Services

### CartService (`app/Services/CartService.php`)

- **getCart()** – Returns the current cart (creates one if needed; merges session cart into user cart on login).
- **add(ProductVariant, quantity)** – Adds or updates quantity for a variant.
- **updateQuantity(CartItem, quantity)** – Updates or removes a cart line.
- **remove(CartItem)** – Removes a line from the cart.
- **clear()** – Removes all items from the current cart.
- **itemCount()** – Total number of items (for header badge).

Registered as a singleton in `AppServiceProvider`; shared with views for cart count.

---

## Routes summary

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | `/` | home | Home page |
| GET | `/category/{slug}` | category.show | Category listing |
| GET | `/product/{slug}` | product.show | Product detail |
| POST | `/product/add-to-cart` | product.add-to-cart | Add to cart |
| GET | `/cart` | cart | Cart page |
| POST | `/cart/update` | cart.update | Update cart item quantity |
| POST | `/cart/remove/{item}` | cart.remove | Remove cart item |
| GET | `/checkout` | checkout | Checkout form |
| POST | `/checkout` | checkout.store | Place order |
| GET | `/checkout/confirmation/{order}` | checkout.confirmation | Order confirmation |
| GET | `/login` | login | Login form |
| POST | `/login` | — | Login submit |
| GET | `/register` | register | Register form |
| POST | `/register` | — | Register submit |
| POST | `/logout` | logout | Logout |
| GET | `/admin` | admin.dashboard | Admin dashboard |
| * | `/admin/categories/*` | admin.categories.* | Categories CRUD |
| * | `/admin/products/*` | admin.products.* | Products CRUD |
| GET | `/admin/orders` | admin.orders.index | Orders list |
| GET | `/admin/orders/{order}` | admin.orders.show | Order detail |
| PATCH | `/admin/orders/{order}/status` | admin.orders.update-status | Update order status |

Admin routes use `auth` and `admin` middleware.

---

## Middleware

- **auth** – User must be logged in.
- **guest** – User must not be logged in (login/register pages).
- **admin** – User must have `is_admin = true` (all `/admin` routes).

---

## Views and layout

- **Storefront:** `resources/views/layouts/app.blade.php` – Header (nav, cart count, auth links), footer, flash messages. All store pages extend this layout.
- **Admin:** `resources/views/layouts/admin.blade.php` – Sidebar nav, main content area. All admin pages extend this layout.
- **Shared data:** `AppServiceProvider` shares `navCategories` (for main nav) and `cartCount` (for header) with the app layout.

---

## Database migrations (overview)

- `users` – id, name, email, password, is_admin, phone, address, timestamps
- `categories` – id, name, slug, parent_id, description, image, sort_order, is_active, timestamps
- `products` – id, category_id, name, slug, description, short_description, price, sale_price, image, gallery, is_featured, is_active, sort_order, meta_*, timestamps
- `product_variants` – id, product_id, sku, size, color, color_code, stock, price_override, timestamps
- `carts` – id, user_id, session_id, timestamps
- `cart_items` – id, cart_id, product_variant_id, quantity, timestamps
- `orders` – id, order_number, user_id, email, phone, first_name, last_name, address, city, state, postal_code, country, subtotal, shipping_cost, tax, total, status, notes, timestamps
- `order_items` – id, order_id, product_id, product_variant_id, product_name, variant_info, sku, quantity, price, timestamps

See `database/migrations/` for the exact schema.
