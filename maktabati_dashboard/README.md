# Maktabati Dashboard (لوحة تحكم صاحب المكتبة)

Laravel + Blade dashboard for the library owner. All data comes from the backend API in `../makktabti_Backend`.

## Run

Start the backend first (`php artisan serve --port=8001 --no-reload` inside `makktabti_Backend`), then:

```sh
composer install
cp .env.example .env        # BACKEND_API_URL=http://127.0.0.1:8001/api
php artisan key:generate
php artisan serve --no-reload
```

On Windows/PowerShell keep `--no-reload`, otherwise PHP fails with "Unable to start curl module".

Open http://127.0.0.1:8000 and log in with the owner account seeded by the backend: `0999999999` / `12345678`.

## Pages

- **Books**: list, search (title / author / category), category filter, add book (Arabic + English fields), book details.
- **Orders**: filter by status, change order status (Preparing / Sent / Received) and payment status (Unpaid / Paid). The backend deducts stock when an order becomes "Sent".
- **Reports**: borrowed books and orders for a date range.
- **Notifications**: new borrow requests (badge in the top bar).
- **AR / EN** switch with RTL / LTR (book data also comes back in the chosen language).
