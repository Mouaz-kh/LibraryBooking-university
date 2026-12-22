# Maktabati — Library Book Borrowing App (University project)

Damascus University, "Programming Languages" final project 2026-2027.
The goal is to meet the **minimum requirements** of the spec, not to build a production system.
Keep everything simple, readable, and easy for every team member to explain in the final interview.

## Repository layout

| Folder | What | Status |
|---|---|---|
| `maktabati_app_midterm/` | Flutter mobile app for the **borrower** | UI done, uses mock data, not connected to the backend yet |
| `maktabati_dashboard/` | Laravel + Blade web dashboard for the **library owner** | Connected to the backend API (this is our part) |
| `makktabti_Backend/` | Laravel REST API with Sanctum (another teammate) | Done; work happens on the `backend` branch |

Each folder is an independent project. Do not mix code between them.

## Rules for working in this repo

1. **Keep it simple.** No extra packages, no SPA frameworks, no Vite/npm build for the dashboard, no repository/interface layers, no tests unless asked. Plain Blade + plain CSS + a few lines of inline JS.
2. **Do not install Laravel Boost or other tooling** even if a generated file suggests it.
3. **Same look as the mobile app.** Colors from `maktabati_app_midterm/lib/core/theme/app_colors.dart`, font Cairo, rounded corners 14–18px, soft shadows, category cover gradients from `lib/widgets/book_card.dart`. In the dashboard all of this lives in `maktabati_dashboard/public/css/app.css` as CSS variables — reuse them, do not hard-code new colors.
4. **Arabic first, English second.** Default locale is `ar` (RTL). Every user-facing string goes through `__('English text')` and its Arabic translation is added to `maktabati_dashboard/lang/ar.json`. Use CSS logical properties (`margin-inline-start`, `inset-inline-end`, `text-align: start`) so RTL/LTR both work.
5. **Don't touch the Flutter app or the backend** unless explicitly asked. If the dashboard needs something the API doesn't offer, say so instead of changing the backend.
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
| Auto-deduct book quantities when an order becomes "Sent" | Backend `OrderObserver` (dashboard just PATCHes the status) |
| Notification to owner on a new borrow request (extra) | `/notifications` + badge in top bar |
| Arabic / English switch with RTL/LTR (extra, dashboard = "web app") | AR / EN switch in top bar and login page |
| At least 2 reports for a date range: borrowed books + orders (extra) | `/reports` |

Borrower-side requirements (register by phone, browse by category, place an order with a return date per book, view own orders, favorites, remaining-days notification) belong to the mobile app + backend.

## Dashboard architecture (`maktabati_dashboard/`)

- Laravel 13, PHP 8.5 (via Laravel Herd). The dashboard has **no database of its own**: everything comes from the backend API (`SESSION_DRIVER=file`).
- `app/Services/LibraryService.php` — **the only place that talks to the API** (`Http::` client, base URL `config('services.backend.url')` = `BACKEND_API_URL`). It sends the Sanctum token from `session('token')` and `Accept-Language` = current locale (the API then returns `title`/`author`/`name` in that language), and maps API responses to simple arrays for the views.
- API error handling in `LibraryService::request()`: 401 → session cleared, back to login; 422 → `ValidationException` (errors show under the form fields); other failures → `DomainException`. `bootstrap/app.php` renders `DomainException`/`ConnectionException` as a flash error (POST) or `errors/backend.blade.php` (GET).
- Controllers in `app/Http/Controllers/` are thin: validate → call `LibraryService` → view / redirect with a flash message.
- Middleware: `EnsureAdmin` (alias `admin`, checks `session('token')`), `SetLocale` (reads `session('locale')`, default `ar`).
- Login: only users with `role = admin` may enter; borrower tokens are revoked right away.
- Views: `resources/views/layouts/app.blade.php` (sidebar + top bar), one folder per page, shared bits in `resources/views/partials/`. Book covers: `App\Support\BookCover` maps the category `icon` (code, book, landmark, brain) to the app's gradients; a real `cover_image` is shown when the book has one.

### API endpoints used

| Dashboard | API |
|---|---|
| login / logout | `POST auth/login`, `POST auth/logout` |
| books list, search, category filter | `GET books?search=&category_id=`, `GET categories` |
| add book | `POST books` (`title_ar`, `title_en`, `author_ar`, `author_en`, `description_ar`, `description_en`, `category_id`, `available_quantity`, `price`) |
| orders | `GET orders?status=`, `PATCH orders/{id}/status`, `PATCH orders/{id}/payment-status` |
| notifications | `GET notifications` (`unread_count` + list), `PATCH notifications/{id}/read` |
| reports | `GET reports/borrowing-stats?from_date=&to_date=` |

Not used yet (optional): edit/delete book, add category, activity logs, book cover upload.

## Running (two servers)

```sh
# 1) backend API on port 8001
cd makktabti_Backend
composer install && cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed     # SQLite, seeds admin + sample books
php artisan serve --port=8001 --no-reload

# 2) dashboard on port 8000 (BACKEND_API_URL=http://127.0.0.1:8001/api in .env)
cd maktabati_dashboard
php artisan serve --no-reload
```

**Windows / PowerShell: always use `--no-reload`.** Without it, `artisan serve` drops env vars whose names aren't uppercase (`Path`, `SystemRoot`), and Herd's PHP dies with "Unable to start curl module". Side effect: restart the server after editing `.env`.

Seeded owner account (from the backend's `DatabaseSeeder`): phone `0999999999`, password `12345678`.
PHP/Composer come from Herd (`C:\Users\msi\.config\herd\bin`); in Git Bash use `php.bat` / `composer.bat` or add that folder to PATH.
