# Tutora

Laravel 13 + Inertia/Vue 3 app, run locally with Laravel Sail.

## Running commands
- All PHP and Node commands run inside the Sail containers through `./vendor/bin/sail`. Never run `npm` or `php` on the host: `node_modules` is built for Linux.

## Tests
- Backend (PHPUnit): `./vendor/bin/sail artisan test`
- Single backend test: `./vendor/bin/sail artisan test --filter=<TestName>`
- Frontend (Vitest): `./vendor/bin/sail npm test`
- Single frontend test file: `./vendor/bin/sail npx vitest run <path>`

## App
- URL: http://localhost
- Seeded login: `dev@tutora.test` / `password`
