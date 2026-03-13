# E-Commerce Website Project V2 (API Driven)

A fully dynamic, API-driven E-Commerce platform built with PHP, MySQL, and Vanilla JS.

## 🚀 New V2 Features
-   **API-First Architecture**: All data is fetched via JSON APIs (`/api/`).
-   **Dynamic Frontend**: No page reloads for Filtering, Search, Cart updates, or Login.
-   **Persistent Cart**: Shopping cart is now stored in the database (`carts` table) instead of temporary sessions.
-   **Live Admin Dashboard**: Admin stats update in real-time via API.

## 🛠 Technology Stack
-   **Backend**: Core PHP (REST API style)
-   **Database**: MySQL (Normalized Schema)
-   **Frontend**: HTML5, TailwindCSS, Vanilla JS (Fetch API)

## 📦 Installation
1.  **Setup Server**: Run on XAMPP/WAMP or built-in PHP server.
2.  **Database**:
    -   Import `database.sql` (Base Schema).
    -   Import `database_v2.sql` (V2 Updates).
    -   *Or just run `setup.php` then `update_schema.php`*.
3.  **Run**:
    ```bash
    php -S localhost:8000
    ```
4.  **Visit**: `http://localhost:8000`

## 📂 API Endpoints
-   `GET /api/products.php?category=x&search=y` - List products
-   `GET /api/cart.php` - Get user cart
-   `POST /api/cart.php` - Add item
-   `POST /api/orders.php` - Place order

## 🔐 Credentials
-   **Admin**: `admin@example.com` / `admin123`
