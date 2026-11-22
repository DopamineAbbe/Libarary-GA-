# libary-GA

Library REST API (Laravel 13 + Sanctum + SQLite): Staff, Customers, Categories, Books, Borrowings.
Built following the libary-GA Project Guide (Parts 1-5).

## Run

```bash
composer run setup
php artisan serve
```

Seeded staff login: `ali2@gmail.com` / `12345678` (`POST /api/staff/login`).
Add the header `Accept: application/json` to every request.
