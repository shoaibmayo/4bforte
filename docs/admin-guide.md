# Admin Guide

This guide explains how to use the admin panel: dashboard, categories, products, and orders. Only users with Admin role can access `/admin`.

---

## Accessing the admin panel

**URL:** `/admin`

**Requirements:**

- Be logged in.
- Your user must have Admin role (`is_admin = true` in the `users` table).

**Default admin account (after seeding):** `admin@4bforte.com` / `password`

If you get 403 Access denied, you are not an admin. Log in with an admin account or set `is_admin = 1` for your user in the database.

---

## Dashboard (`/admin`)

**What it does:** Overview of the store with key numbers and recent orders.

**Contents:**

- Orders today – Count of orders created today.
- Total orders – Count of all orders.
- Products – Count of all products.
- Categories – Count of all categories.
- Recent orders – Table with order number, customer (email), total, status, date. View opens the order detail page.

---

## Categories (`/admin/categories`)

**What it does:** List, create, edit, and delete categories. Categories can have a parent (e.g. Men, then T-Shirts).

### List view

- Table: Name, Slug, Parent, Sort order, Active (Yes/No).
- Add category – Opens the create form.
- Edit – Opens the edit form.
- Delete – Deletes the category. Fails if the category has products; move or delete products first. Child categories are kept but their parent is set to null.

### Create / Edit form

| Field | Required | Description |
|-------|----------|-------------|
| Name | Yes | Display name (e.g. Men, T-Shirts). |
| Slug | No | URL segment. If empty, generated from name. |
| Parent | No | Parent category or None for top-level. |
| Description | No | Optional text. |
| Sort order | No | Number; lower values appear first. |
| Active | No | Check to show the category on the storefront. |

Save – Stores the category. Cancel – Returns to the list.

---

## Products (`/admin/products`)

**What it does:** List, create, edit, and delete products. Each product has one image and multiple variants (size, color, stock, SKU).

### List view

- Search – Type in the search box (searches name and slug).
- Category filter – Choose a category and click Filter.
- Add product – Opens the create form.
- Table: thumbnail, Name, Category, Price (and sale price if set), Status (Active/Draft).
- Edit / Delete per row.

### Create / Edit form

**Basic fields**

| Field | Required | Description |
|-------|----------|-------------|
| Category | Yes | Category the product belongs to. |
| Name | Yes | Product name. |
| Slug | No | URL segment. If empty, generated from name. |
| Description | No | Full description. |
| Short description | No | Short text (e.g. for cards). |
| Price | Yes | Regular price. |
| Sale price | No | If set and lower than price, storefront shows a sale. |
| Image | No | One image per product. Shown when editing. |
| Sort order | No | Number for ordering in category. |
| Featured | No | Check to show on home Featured section. |
| Active | No | Check to show on the storefront. |

**Variants**

- Each row is one variant. Fields: Size, Color, Color code (e.g. #000000), Stock, SKU.
- Add variant button – Adds another row.
- Submit the form to save. Variants not in the list are removed.
- Customers can add to cart only if at least one variant exists and has stock. You can leave one empty row for no variants if you handle that case.

Save – Stores the product and variants. Cancel – Returns to the list.

---

## Orders (`/admin/orders`)

**What it does:** List all orders and open order detail. Update order status (e.g. Pending to Shipped).

### List view

- Search – Order number or customer email.
- Status filter – Pending, Processing, Shipped, Delivered, Cancelled. Click Filter.
- Table: Order number, Customer (email), Total, Status, Date. View opens the order.

### Order detail (`/admin/orders/{id}`)

**Contents:**

- Customer and shipping – Name, email, phone, full address.
- Order summary – Line items (product name, variant, quantity, price), subtotal, shipping, total.

**Update status**

1. Choose a new status from the dropdown (Pending, Processing, Shipped, Delivered, Cancelled).
2. Click Update status.

Back to orders – Returns to the orders list.

---

## Next steps

- [Configuration](configuration.md) – Brand, shipping, payments
- [Deployment](deployment.md) – Putting the site live
