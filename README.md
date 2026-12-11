<p align="center"><img src="public/images/brand/tutora-logo.svg" width="300" alt="Tutora Logo"></p>

<p align="center">
<a href="https://github.com/2seg/tutora/actions/workflows/tests.yml"><img src="https://github.com/2seg/tutora/actions/workflows/tests.yml/badge.svg?branch=main" alt="Tests"></a>
</p>

## About Tutora

**Easy learning on demand.** Tutora gives private teachers one place to run their teaching:
a weekly calendar of lessons and time off, synced with Google Calendar, and a student
directory with contact details, timezone and each student's next lesson. Students request
lessons, and tutors plan, confirm or cancel them.
Many more feature to come ✌️

🌐 **Production:** https://tutora-learning.fr

## Screenshots

![Calendar](docs/screenshots/calendar.png)
![Students](docs/screenshots/students.png)

## Stack

- **Backend:** PHP 8.5, Laravel 13, MySQL 8.4, Google Calendar API
- **Frontend:** Vue 3 + Inertia, TypeScript, Tailwind CSS 4, reka-ui, Laravel Wayfinder, Vite
- **Tests:** PHPUnit (back), Vitest (front)
- **Infra:** Docker (Laravel Sail locally), GitHub Actions, GHCR images deployed with Coolify

## Run it locally

Requirements: Docker, PHP 8.5 + Composer, Node 26.

```bash
cp .env.example .env
composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
npm install
npm run dev
```

The app is at http://localhost. Seeded login: `dev@tutora.test` / `password`

## Tests

```bash
./vendor/bin/sail artisan test
npm test
```
