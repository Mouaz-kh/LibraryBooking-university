# Maktabati Dashboard (لوحة تحكم صاحب المكتبة)

Laravel + Blade dashboard for the library owner. Runs on mock data until the backend is connected.

## Run

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open http://127.0.0.1:8000 — demo account: `0900000000` / `123456`.

## Pages

- **Books**: list, search (title / author / category), category filter, add book, book details.
- **Orders**: filter by status, change order status (Preparing / Sent / Received) and payment status (Unpaid / Paid). Setting "Sent" deducts stock automatically.
- **Reports**: borrowed books and orders for a date range.
- **Notifications**: new borrow requests (badge in the top bar).
- **AR / EN** switch with RTL / LTR.
