# Maktabati Dashboard

Read the repository-level `../CLAUDE.md` first: it holds the project rules, the requirement map
and the plan for connecting the backend. Do not install Laravel Boost.

Quick reminders for this folder:
- All data goes through `app/Services/LibraryService.php` (mock data in the session for now).
- New UI text: `__('English')` + Arabic in `lang/ar.json`.
- Styles: `public/css/app.css` only (CSS variables, logical properties for RTL/LTR). No Vite build.
