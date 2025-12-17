# Copilot instructions for "Cuisine avec Thaie" 🎯

## Quick context
- Simple PHP MVC-like app (no framework, no Composer). Run under a local PHP/Apache dev server (XAMPP in this repo). Public entrypoint: `public/index.php`.
- Main components:
  - Controllers: `app/Controllers/` (single `RecetteController.php`) — **now namespaced `App\Controllers`**
  - Models: `app/Models/` (`Recette.php`, `User.php`) — **now namespaced `App\Models`**  - Recipes: recipes are now stored in `data/recettes.json` (loaded via `RECIPES_DATA_PATH` constant in `app/config.php`; `Recette::toutelesrecettes()` falls back to embedded data if missing).  - Views: `app/Views/` (templates + `partials/`)
  - Storage: `app/Storage/users.json` (persistent user data)

## How to run locally ✅
- Use XAMPP or any Apache+PHP stack and serve the `public/` folder as the document root.
- Typical dev URL: `http://localhost/Site_RecetteCuisine/public/index.php` (or omit `index.php`).
- If you intend to use the new PSR-4 autoloaded classes, run `composer install` in the project root to generate `vendor/autoload.php` (or run `php scripts/setup.php` which checks for Composer and creates `app/Storage/users.json`).
- Ensure PHP has write permission to `app/Storage/` so `users.json` can be created/updated. Use `php scripts/reset-users.php` to reset local user storage during development.

## Routing & request conventions 🔧
- Routing is handled by `public/index.php` via `?action=...` (e.g. `?action=detail&id=12`). The project now includes a small `App\Router` which dispatches `action` to methods on namespaced controllers (e.g. `App\Controllers\RecetteController::detail`).
- Match controller methods: implement `public function myAction()` in the controller and the router will call it automatically (parameter names map to `$_GET` keys — e.g., `detail($id)`). A legacy switch-based dispatch is kept as a fallback in `public/index.php`.
- Use POST for form submissions (login/register). Use `?ajax=1` to request JSON responses for AJAX endpoints (see `toggleFavorite`).

## Auth & user storage ⚠️
- Authentication state stored in `$_SESSION['user']` after `User::verifyLogin()`.
- User records are stored in JSON at `app/Storage/users.json` (configurable via `STORAGE_PATH` in `app/config.php`). The code uses safe file operations (file locking + atomic writes). Use `User::create()`, `User::findByEmail()`.
- Favorites are stored as the `favorites` array on the user object and managed via `User::addFavorite($userId, $recetteId)` and `User::removeFavorite(...)`.
- Frontend expects `index.php?action=togglefavorite&id=...&ajax=1` to return JSON `{ ok, favorited }`. To reset storage locally, stop the app and delete `app/Storage/users.json` (it will be recreated on next request).

## Frontend conventions & patterns 🎨
- Views are simple PHP templates — include shared header via `app/Views/partials/header.php`.
- Tailwind CDN is used for styling in views (`<script src="https://cdn.tailwindcss.com"></script>`).
- Client-side interactions are minimal and inline in views (e.g., favorites button uses `fetch('index.php?action=togglefavorite&...&ajax=1')`). Mirror this style for small JS features.

## Typical change pattern (example: add new page)
1. Add route in `public/index.php` (new `case 'about'` → call controller method).
2. Add method `public function about()` to `RecetteController` and `include __DIR__ . '/../Views/about.php';`.
3. Add `app/Views/about.php` and re-use `partials/header.php` for consistent layout.
4. If page needs data, add helpers to a model (e.g., `Recette::...`) and call from controller.

## Tests & debugging 📋
- No automated tests exist. Use the browser to exercise flows (register, login, add favorites).
- Enable `display_errors` in your PHP dev config or check Apache/PHP logs for runtime errors.

## Small gotchas & notes ⚠️
- PHP version: code uses type hints and return types (e.g., `: void`) — target PHP 7.1+.
- Make sure `app/Storage/` is writable by PHP (XAMPP on Windows may require folder permission adjustments).
- When returning JSON from an AJAX route, the pattern is to check `isset($_GET['ajax'])` and `header('Content-Type: application/json')` before `echo json_encode(...)` and `exit;`.

## When modifying code, follow these local conventions:
- Keep routes opinionated (use `action` param). Avoid adding new global routing systems.
- Prefer inline small JS in the same view file for simple behaviors (this repo keeps scripts adjacent to markup).
- Preserve the simple, readable style: clear method names in controller, minimal logic in views.

---
If anything above is unclear or you want me to include more examples (e.g., a sample PR for adding a route + view), tell me which area to expand. 👍