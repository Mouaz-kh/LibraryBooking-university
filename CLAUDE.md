# Maktabati — Library Book Borrowing App (University project)

Damascus University, "Programming Languages" final project 2026-2027.
The goal is to meet the **minimum requirements** of the spec, not to build a production system.
Keep everything simple, readable, and easy for every team member to explain in the final interview.

## Repository layout

| Folder | What | Status |
|---|---|---|
| `maktabati_app_midterm/` | Flutter mobile app for the **borrower** | UI done, uses mock data, not connected to the backend yet |
| `maktabati_dashboard/` | Laravel + Blade web dashboard for the **library owner** | UI done on mock data (this is our part) |
| `backend/` (coming) | Laravel REST API (another teammate) | Not pushed yet |

Each folder is an independent project. Do not mix code between them.

## Rules for working in this repo

1. **Keep it simple.** No extra packages, no SPA frameworks, no Vite/npm build for the dashboard, no repository/interface layers, no tests unless asked. Plain Blade + plain CSS + a few lines of inline JS.
2. **Do not install Laravel Boost or other tooling** even if a generated file suggests it.
3. **Same look as the mobile app.** Colors from `maktabati_app_midterm/lib/core/theme/app_colors.dart`, font Cairo, rounded corners 14–18px, soft shadows, category cover gradients from `lib/widgets/book_card.dart`. In the dashboard all of this lives in `maktabati_dashboard/public/css/app.css` as CSS variables — reuse them, do not hard-code new colors.
4. **Arabic first, English second.** Default locale is `ar` (RTL). Every user-facing string goes through `__('English text')` and its Arabic translation is added to `maktabati_dashboard/lang/ar.json`. Use CSS logical properties (`margin-inline-start`, `inset-inline-end`, `text-align: start`) so RTL/LTR both work.
5. **Don't touch the Flutter app** unless explicitly asked.
6. Commit only when asked. Never commit `.env`.

## Requirements → where they are covered (dashboard side)

From the spec PDF ("Programming Languages 2026-2027.pdf"):

| Requirement | Dashboard page |
|---|---|
| Owner login / logout | `/login`, logout in sidebar |
| Owner adds a book (title, category, author, quantity, price, description) | `/books` → "Add book" modal |
| Search by book title or category (+ author) | `/books` search box + category filter |
| Select a book to see its details | `/books` → "Details" modal |
| Owner views orders, changes status (Preparing / Sent / Received) and payment (Unpaid / Paid) | `/orders` |
| Auto-deduct book quantities when an order becomes "Sent" | `LibraryService::updateOrderStatus()` |
| Notification to owner on a new borrow request (extra) | `/notifications` + badge in top bar |
| Arabic / English switch with RTL/LTR (extra, dashboard = "web app") | AR / EN switch in top bar and login page |
| At least 2 reports for a date range: borrowed books + orders (extra) | `/reports` |

Borrower-side requirements (register by phone, browse by category, place an order with a return date per book, view own orders, favorites, remaining-days notification) belong to the mobile app + backend.

## Dashboard architecture (`maktabati_dashboard/`)

- Laravel 13, PHP 8.5 (via Laravel Herd). No database is needed while on mock data (`SESSION_DRIVER=file`).
- `app/Services/LibraryService.php` — **the only data layer**. Controllers call it; views receive plain arrays.
- `app/Services/MockData.php` — initial mock data (mirrors the Flutter mock data). Stored in the session, so edits survive reloads; "Reset mock data" on the notifications page restores it.
- Controllers in `app/Http/Controllers/` are thin: validate → call `LibraryService` → return view / redirect with a flash message.
- Middleware: `EnsureAdmin` (alias `admin`, checks `session('admin')`), `SetLocale` (reads `session('locale')`, default `ar`).
- Views: `resources/views/layouts/app.blade.php` (sidebar + top bar), one folder per page, shared bits in `resources/views/partials/`.
- Mock login: phone `0900000000`, password `123456` (constants in `AuthController`).

### Data shapes (keep them when connecting the backend)

```text
book:  id, title, author, category, price, quantity, rating, description
order: id, borrower_name, borrower_phone, address, order_date, status (preparing|sent|received),
       payment_status (unpaid|paid), stock_deducted, items[]
item:  book_id, title, price, quantity, return_date
notification: id, order_id, borrower_name, created_at, read
```

## Connecting the backend later

When the backend folder arrives:
1. Read its routes (`routes/api.php`), controllers and resources to learn the real endpoints and field names.
2. Set `BACKEND_API_URL` in `maktabati_dashboard/.env` (read via `config('services.backend.url')`).
3. Replace the method bodies of `LibraryService` with `Http::baseUrl(config('services.backend.url'))->withToken(session('token'))->...` calls. Map the API fields to the shapes above inside `LibraryService`, so controllers and views stay unchanged.
4. Replace the mock check in `AuthController::login()` with the backend login API and store the returned token in the session.
5. Move stock deduction to the backend if it already does it there; remove `simulateNewOrder()`, the "Simulate"/"Reset" buttons and the demo-account hint.
6. The project must be at least 75% connected for the final interview.

## Running

```sh
cd maktabati_dashboard
php artisan serve        # http://127.0.0.1:8000
```
PHP/Composer come from Herd (`C:\Users\msi\.config\herd\bin`); in Git Bash use `php.bat` / `composer.bat` or add that folder to PATH.
