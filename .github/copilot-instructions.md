## Purpose
Short guidance to help AI coding assistants be immediately productive in this Laravel project.

## Quick architecture summary
- Laravel 12 MVC app. Models live in `app/Models` (key examples: `Evenement`, `Atelier`, `Expert`, `Inscription`, `Participant`).
- Controllers in `app/Http/Controllers` implement standard CRUD methods (`index`, `create`, `store`, `edit`, `update`, `destroy`) and non-resource routes (see `RechercheController`).
- Views are Blade templates under `resources/views` organized by feature (e.g., `evenement/`, `atelier/`, etc.).
- DB schema via `database/migrations` and initial data via `database/seeders` + `database/factories`.

## Developer workflows (commands you can run)
- Install PHP deps: `composer install` (or `composer run-script setup` to run the repo setup script).
- Frontend: `npm install` then `npm run dev` (Vite) or `npm run build` for production.
- App key and env: copy `.env.example` to `.env` (Windows: `copy .env.example .env`), then `php artisan key:generate`.
- Migrate + seed: `php artisan migrate --seed` or `php artisan migrate:fresh --seed` if resetting.
- Serve locally: `php artisan serve` (project lives in XAMPP htdocs, so Apache+PHP is another option).
- Run tests: `composer test` (runs `php artisan test`) or `vendor/bin/phpunit`.

Notes: the `composer` script `dev` runs `concurrently` (server, queue listener, pail, vite). On Windows ensure Node/npm and `npx` are available if using that script.

## Project-specific patterns & important caveats
- Field and column naming is French and non-standard (examples: `nomAtelier`, `nomExp`, `dateInscription`). Preserve exact column names when writing migrations and factories.
- Routes are defined manually in `routes/web.php` (not `Route::resource`). Some controllers have legacy GET delete endpoints like `/evenement/{id}/delete` that call `destroy` — keep backward-compatible behavior.
- Eloquent relationships: `Evenement` -> `hasMany` `Atelier` and `Inscription`; `Atelier` -> `belongsTo` `Evenement`. See `app/Models/Evenement.php` for examples.
- There are multiple `create_evenements_table` migrations present (e.g., `database/migrations/2026_01_08_155030_create_evenements_table.php` and `database/migrations/2026_01_08_215456_create_evenements_table.php`). Review migration ordering and duplicates before adding new migrations.
- Seeders and factories are used to generate sample data. Use `php artisan db:seed` or `migrate --seed` when testing locally.

## Integration points & dependencies
- Frontend pipeline: Vite + `laravel-vite-plugin` (see `vite.config.js` and `resources/js/app.js`).
- Queue processing: dev script starts `php artisan queue:listen` — check `.env` for `QUEUE_CONNECTION`. If adding async jobs, ensure queue driver configured.
- Mail and third-party services: config files live in `config/` (e.g., `config/mail.php`, `config/services.php`). Use `.env` for credentials.

## Where to look for common tasks
- Add a field to a model: update `app/Models/<Model>.php` `$fillable`, create a migration in `database/migrations`, update factory in `database/factories`, and adjust relevant views in `resources/views`.
- Add a route: edit `routes/web.php` and corresponding controller under `app/Http/Controllers`.
- Find blade/layout patterns: `resources/views/layout.blade.php` and `resources/views/dashboard.blade.php`.

## Safety and style
- Follow existing naming (French attributes) and keep controller method signatures consistent with other controllers.
- Avoid removing the debug helper `route_exists()` in `routes/web.php` — it's used for safe link generation.

## Examples (quick references)
- Model relationships: [app/Models/Evenement.php](app/Models/Evenement.php#L1)
- Routes: [routes/web.php](routes/web.php#L1)
- Composer scripts (setup/dev/test): [composer.json](composer.json#L1)

If anything in this file is unclear or you want more detail for a specific area (migrations, seeders, or the Vite/dev setup), tell me which part to expand.
