Doccure - Local Refactor Scaffold

What I added in `src/`:
- `DB.php` — simple PDO wrapper using existing `config/database.php`.
- `AuthService.php` — basic login/register helpers (uses `users` table; password hashing).
- `Router.php` — tiny router with compatibility fallback to existing .php pages.

Next recommended steps:
1. Wire a front controller (e.g. `public/index.php`) that loads `src/Bootstrap.php` and `src/Router.php`.
2. Refactor existing pages to use `src/DB.php` and `src/AuthService.php` where appropriate.
3. Implement session handling in a centralized place (start session in bootstrap).
4. Add server-side booking persistence and validation (`appointments` table).

How to try the current scaffold locally (XAMPP):
- Ensure the database from `sql/db.sql` is imported into MySQL.
- Copy `.env.example` to `.env` and update if you plan to centralize config.

Note: This is an incremental refactor. I intentionally kept the router compatibility fallback so existing pages still work while we migrate features to a modern structure.