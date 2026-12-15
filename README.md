# CampusBites — Engineering Faculty Canteen Pre-Order System

**CampusBites** is a web-based canteen pre-order application built with **Laravel 12** and **MySQL/MariaDB** for our English course project. Students can browse menus and pre-order from four campus canteens (*Kantin Pojok*, *Kantin Bu Lilik*, *Kantin Family*, and *Kantin Pakde*), while each canteen owner gets a private dashboard to manage menus, orders, payments, and reports.

## Key Features

### Student / Buyer
- Student account sign-up and sign-in using name, NIM, and password.
- Browse all canteens or filter by stall, with search, category tabs, sorting, and pagination.
- Canteen detail pages with menu highlights, reviews, and AJAX add-to-cart.
- Favorites, star ratings, and reviews with optional photos.
- AJAX cart that updates without reloading or resetting the scroll position.
- Checkout with dine-in/takeaway mode and capacity-limited pickup slots.
- Order history with a status timeline, payment proof upload, and reorder.
- Open/closed and stock validation before checkout.

### Canteen Owner
- Secure owner sign-in using the canteen slug as username.
- Dashboard with order notifications, stock overview, and today's pickup slots.
- Open/close the stall and update stall details.
- Full menu editor: name, description, category, price, stock, photos, cover, and duplication.
- Menu trash with restore and permanent delete.
- 3x3 stock grid with category tabs, search, sorting, pagination, and bulk actions.
- Complete order lifecycle: `Pending → Preparing → Ready → Completed / Cancelled`.
- Cancel orders with a reason; stock is restored automatically.
- Payment verification: `unpaid`, `pending_verification`, `paid`, and `refunded`.
- Sales reports with date filters, best sellers, low stock, payment summary, and CSV export.
- Review moderation: approve, reject, reply, or delete.

### System
- Polling-based notifications for order and status updates (no WebSocket required).
- Image resizing, generated card thumbnails, and managed upload cleanup.
- Per-stall menu catalogs: 84 unique menus, 21 per canteen.
- Responsive layout, dark mode, favicon, and consistent brand styling.
- Feature tests covering authentication, menus, checkout, stock, payments, reviews, reports, and live feeds.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL 8 / MariaDB
- **Frontend:** Blade templates, HTML5, CSS3, vanilla JavaScript
- **Build tool:** Vite (optional for the current Blade styling)

## Requirements

- PHP 8.2+ with `pdo_mysql`
- Composer
- MySQL or MariaDB
- Node.js and npm (only needed for Vite assets)

## How to Run Locally

1. **Clone the repository**

   ```bash
   git clone https://github.com/marshaalyariandra/campus-bites.git
   cd campus-bites
   ```

2. **Install PHP and frontend dependencies**

   ```bash
   composer install
   npm install
   ```

3. **Create the environment file**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Create a MySQL/MariaDB database**

   ```sql
   CREATE DATABASE campus_bites CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   Then update the `DB_*` values in `.env` to match your local database.

5. **Run migrations and seed the demo data**

   ```bash
   php artisan migrate --seed
   ```

   This creates 4 canteens, 84 unique menus, menu photos, ratings, and 5 pickup slots.

6. **Build frontend assets (optional)**

   ```bash
   npm run build
   ```

7. **Start the application**

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000`.

## Deployment

Panduan deploy ke **Render + Supabase** ada di [`DEPLOY.md`](DEPLOY.md).

## Demo Accounts

### Canteen Owners

Use the canteen slug as the username and `canteen123` as the password:

| Canteen | Username |
|---|---|
| Kantin Pojok | `kantin-pojok` |
| Kantin Bu Lilik | `kantin-bu-lilik` |
| Kantin Family | `kantin-family` |
| Kantin Pakde | `kantin-pakde` |

Owner login: `http://127.0.0.1:8000/owner/login`

### Students

Open `http://127.0.0.1:8000/student/login`. The first sign-in creates a student account using name, NIM, and password.

## Important Routes

| Route | Description |
|---|---|
| `/` | Buyer menu and cart |
| `/canteens/{slug}` | Canteen detail page |
| `/student/login` | Student sign-in / registration |
| `/checkout` | Checkout and pickup slot selection |
| `/orders` | Student order history |
| `/owner/login` | Owner sign-in |
| `/owner/dashboard` | Owner dashboard |
| `/owner/reports` | Sales reports and CSV export |

## Testing

Tests use a separate MariaDB database named `campus_bites_test`. Create it first:

```sql
CREATE DATABASE campus_bites_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then run:

```bash
php artisan test
```

The suite covers 18 feature tests and 118 assertions.

## Image Storage

- Source menu photos live in `public/images/menus/`.
- Generated thumbnails live in `public/images/menus/thumbs/` and are ignored by Git.
- Payment proofs and review photos are stored in ignored upload folders.
- Uploaded images are resized automatically; generated files are cleaned up when a menu or order is permanently removed.
