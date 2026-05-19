# Laravel API Starter

Production-ready Laravel REST API boilerplate with authentication, role-based access control, and clean architecture patterns.

## What's Included

- **Laravel Sanctum** — token-based API authentication
- **Spatie Laravel Permission** — role & permission management
- **ApiResponse trait** — consistent JSON response format across all endpoints
- **Form Requests** — validation with proper error responses
- **API Resources** — clean data transformation layer
- **Versioned routes** — `/api/v1/` prefix ready for versioning

## Stack

- Laravel 11
- PHP 8.2+
- MySQL
- Laravel Sanctum
- Spatie Laravel Permission

## Quick Start

```bash
git clone https://github.com/msajid-dev/laravel-api-starter.git
cd laravel-api-starter
composer install
cp .env.example .env
php artisan key:generate
# Configure DB in .env, then:
php artisan migrate --seed
php artisan serve
```

Default admin: `admin@example.com` / `password`

## API Endpoints

```
POST   /api/v1/register
POST   /api/v1/login
POST   /api/v1/logout        (auth required)
GET    /api/v1/me            (auth required)
GET    /api/v1/users         (admin only)
GET    /api/v1/users/{id}    (admin only)
DELETE /api/v1/users/{id}    (admin only)
```

## Response Format

All endpoints return a consistent structure:

```json
{
  "success": true,
  "message": "Success",
  "data": { ... }
}
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/Api/    # API controllers
│   ├── Requests/           # Form request validation
│   └── Resources/          # API resource transformers
└── Traits/
    └── ApiResponse.php     # Consistent response helper
```

## Extending

To add a new resource:
1. Create controller in `app/Http/Controllers/Api/`
2. Create Form Request in `app/Http/Requests/`
3. Create Resource in `app/Http/Resources/`
4. Add route in `routes/api.php`

---

Built by [Muhammad Sajid](https://github.com/msajid-dev)
