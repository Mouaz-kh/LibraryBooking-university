# Maktabati Dashboard

Read the repository-level `../CLAUDE.md` first: it holds the project rules, the requirement map
and the API endpoints used. Do not install Laravel Boost.

Quick reminders for this folder:
- All data comes from the backend API through `app/Services/LibraryService.php` (no local database).
- New UI text: `__('English')` + Arabic in `lang/ar.json`.
- Styles: `public/css/app.css` only (CSS variables, logical properties for RTL/LTR). No Vite build.
