# User Guide

This guide explains how to use the storefront: home, categories, products, cart, checkout, and authentication.

---

## Home page (`/`)

**What it does:** Main landing page with a hero section, featured products, and new arrivals.

**How to use:**

- Click the brand name (e.g. 4BForte) in the header to go home.
- Use the main navigation (Women, Men, Kids, Accessories) to open category pages.
- Hover over Women or Men to see subcategories (e.g. T-Shirts, Hoodies).
- Click any product card to open its product page.
- Use the Shop Now button in the hero to jump to a category (e.g. Men).

---

## Category pages (`/category/{slug}`)

**What it does:** Lists all products in a category. Supports sorting and pagination.

**How to use:**

- Open a category from the main nav or from the dropdown under Women/Men.
- Use the Sort by dropdown: Newest, Price Low to High, Price High to Low.
- Click a product to open its detail page.
- Use pagination at the bottom when there are many products.

---

## Product page (`/product/{slug}`)

**What it does:** Shows one product with description, price, sale price (if any), and size/color variants. Lets you add to cart.

**How to use:**

1. Choose a variant by clicking one of the option chips (e.g. White / S, Black / M). One must be selected.
2. Set quantity (1 to 10).
3. Click Add to Cart.

**Notes:**

- If the product is on sale, the sale price and original price are shown.
- Breadcrumb at the top: Home, then Category, then Product name.
- You May Also Like at the bottom shows related products from the same category.
- If a variant is out of stock, it is not shown in the options.

---

## Cart (`/cart`)

**What it does:** Shows all items in the current cart. You can change quantity and remove items.

**How to use:**

- Update quantity: Change the number in the input and click Update.
- Remove item: Click Remove and confirm.
- Proceed to checkout: Click Proceed to Checkout.
- Continue shopping: Click Continue Shopping to return to the store.

**Notes:**

- The cart icon in the header shows the total number of items.
- Cart is stored by session for guests and by user when logged in. Logging in merges the guest cart into your account cart.

---

## Checkout (`/checkout`)

**What it does:** Collects shipping and contact details and places the order. No payment gateway is integrated; the order is saved with status pending.

**How to use:**

1. Fill in First name, Last name, Email (required).
2. Optionally Phone.
3. Address, City, Postal code, Country (required). State/Province optional.
4. Optionally Order notes.
5. Review the Order summary on the right (items, subtotal, shipping, total).
6. Click Place Order.

**Notes:**

- If the cart is empty, you are redirected to the cart with an error.
- If any item has insufficient stock, you are redirected to the cart with an error message.
- Shipping cost is calculated by the app (e.g. free over 75 USD, otherwise a flat rate). See Configuration to change it.

---

## Order confirmation (`/checkout/confirmation/{order}`)

**What it does:** Thank-you page after placing an order. Shows order number and order details.

**How to use:**

- You land here automatically after Place Order.
- Note the Order number (e.g. 4BF000001) for support or tracking.
- Click Continue Shopping to return to the store.

---

## Authentication

### Register (`/register`)

**What it does:** Creates a new customer account.

**How to use:**

1. Enter Name, Email, Password, Confirm password.
2. Click Register.

You are logged in and redirected to the home page. Use Log in at the bottom if you already have an account.

### Login (`/login`)

**What it does:** Logs in an existing user (customer or admin).

**How to use:**

1. Enter Email and Password.
2. Optionally check Remember me.
3. Click Log in.

You are redirected to the home page (or the page you tried to open before login). Use Register at the bottom to create an account.

### Logout

**What it does:** Ends the current session.

**How to use:** Click Logout in the header when logged in. There is no separate logout page.

---

## Next steps

- [Admin Guide](admin-guide.md) – Managing products and orders (admin users only)
- [Configuration](configuration.md) – Customizing brand, shipping, and payments
