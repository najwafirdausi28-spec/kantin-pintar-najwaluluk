## Fixed

### Critical Bugs Fixed
- [x] Menu items now display properly on `/menu` page (was showing role-selection splash page before)
- [x] Fixed SQL injection in `CartController@store` (used raw `DB::raw` concatenation)
- [x] Changed menu delete route from GET to POST/DELETE with CSRF protection
- [x] Added `AdminMiddleware` for proper admin route protection
- [x] Removed duplicate empty migration `2026_05_13_015745_add_role_to_users_table.php`

### Other Fixes
- [x] Fixed CSS loading to use Vite (`@vite(['resources/css/app.css'])`)
- [x] Updated edit form to use `@method('PUT')` (was missing)
- [x] Cleaned up unused imports in `CartController.php`
- [x] Routes now use proper HTTP verbs (PUT for update, DELETE for delete) with admin middleware


