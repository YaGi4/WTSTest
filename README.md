<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Docker

1. Copy Docker env template and set values:
   ```bash
   cp .env.docker.example .env
   ```
2. Build and start containers:
   ```bash
   docker compose up --build -d
   ```
3. Generate app key and run migrations:
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate
   ```

Application URL: `http://localhost:8000`

### После запуска

1. Выполнить миграции:
   ```bash
   docker compose exec app php artisan migrate
   ```
2. Создать администратора для входа в Orchid:
   ```bash
   docker compose exec app php artisan orchid:admin
   ```
   Либо зарегистрировать пользователя через API и поставить ему `is_admin=1` в БД.

## API

База URL: `http://localhost:8000/api`

- `POST /auth/register` — регистрация, возвращает `access_token`
- `POST /auth/login` — авторизация, возвращает `accessToken`
- `POST /posts` — создать публикацию (`Authorization: Bearer <token>`)
- `GET /posts` — список публикаций с параметрами:
  - `sort_by=created_at|title`
  - `sort_direction=asc|desc`
  - `limit`, `offset`
  - `date_from`, `date_to`
- `GET /posts/my` — публикации текущего пользователя (Bearer token)

## Админка (Orchid)

- URL входа: `http://localhost:8000/admin/login`
- Доступ только пользователям с `is_admin = 1`
- Реализованы CRUD-экраны:
  - Пользователи
  - Публикации
