# Laravel Modular API Starter

![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP 8.2–8.4](https://img.shields.io/badge/PHP-8.2–8.4-5865A8?logo=php&logoColor=white)
![JWT](https://img.shields.io/badge/Auth-JWT-166534)

Build a Laravel API with separate user and administrator routes. Seven modules handle accounts, permissions, location data, contact messages, FAQs, notifications and shared services. The FAQ module is a useful starting point for tracing a request from its route to a cached, localized response.

## Choose an API

Public FAQ reads belong under `/api/user/v1`. Management operations live under `/api/admin/v1` and require an administrator session. Start with the public topic list to check routing and seed data before troubleshooting a token.

## Run locally

Use PHP 8.2–8.4 with PDO MySQL, Composer 2 and an empty MySQL database. In a fresh checkout, run the following commands.

```sh
git clone https://github.com/mahmoudkhairy159/laravel-modular-api-starter.git
cd laravel-modular-api-starter
php -r "if (!file_exists('.env')) { copy('.env.example', '.env'); }"
```

Set the database connection in `.env`. For a local API session, set `SESSION_DRIVER=file`, `CACHE_STORE=file` and `QUEUE_CONNECTION=sync`. Keep the generated application key and JWT secret private.

```sh
composer install
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

The [database seeder](database/seeders/DatabaseSeeder.php) creates roles, demo accounts, FAQ topics and questions. It skips the country, state and city seeders. Use the sample accounts only in development.

## Explore the API

Start with an unauthenticated request. Pick a topic ID from the response and substitute it for `{id}` below.

```sh
curl -H "Accept: application/json" http://127.0.0.1:8000/api/user/v1/faq-topics
```

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/api/user/v1/faqs/topic/{id}` | List questions for one topic |
| POST | `/api/user/v1/auth/login` | Submit a user’s email and password as JSON |
| POST | `/api/user/v1/auth/refresh-token` | Refresh a user token |
| GET | `/api/admin/v1/faqs/trashed` | Review deleted FAQs through the admin API |

For user login, see the [validation rules](Modules/User/App/Http/Requests/Api/Auth/UserLoginRequest.php). Send the returned token as `Authorization: Bearer <token>` on authenticated user requests. Use a separate administrator session for management operations.

## Follow a request

1. Check [enabled modules](modules_statuses.json). Each module keeps its own providers, routes and database files.
2. Open the [FAQ route provider](Modules/FAQs/Providers/RouteServiceProvider.php) to see how it mounts the [user](Modules/FAQs/routes/api.php) and [administrator](Modules/FAQs/routes/admin-api.php) routes.
3. Inspect the [topic controller](Modules/FAQs/App/Http/Controllers/Api/FaqTopicController.php) to see how the current locale selects the cache key.

Run `php artisan route:list --path=api` to inspect the installed routes. For background jobs, change the queue connection to `database` and start `php artisan queue:work` in a separate terminal. Configure Firebase credentials outside version control before testing push delivery.

## Verify the authentication boundary

Run the [FAQ access test](tests/Feature/FaqAccessTest.php) and compare it with an unauthenticated request to the running application.

```sh
php artisan test --filter=FaqAccessTest
curl -i -H "Accept: application/json" http://127.0.0.1:8000/api/admin/v1/faq-topics
```

Both checks expect HTTP 401. The [test configuration](phpunit.xml) selects in-memory SQLite, so enable PDO SQLite for the test runner. Use a separate test environment and keep production credentials out of local tests.

| Symptom | First check |
| --- | --- |
| FAQ route returns 404 | Confirm the FAQs module is enabled and inspect `php artisan route:list --path=faq`. |
| Public topics are empty | Check the selected database, seed data and request locale. |
| Administrator request returns 401 | Check the token type and expiry. A customer token cannot authorize an administrator request. |

## Frontend assets

Use Node.js 24 for frontend work. Run `npm ci` and `npm run build` from the repository root. Each module has a separate lockfile. To build a module on its own, run the same two commands from its directory under `Modules/`.
