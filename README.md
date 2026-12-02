# Mister Handy Bali — API Service

REST API backend for **Mister Handy Bali**, a platform that connects customers who need home services with service vendors in Bali. Built with **Laravel 8** and **Laravel Sanctum** as my undergraduate final project (Tugas Akhir) at INSTIKI.

This repository is the backend. It is used by:

- [misterhandybali-admin](https://github.com/de2z/misterhandybali-admin) — admin panel (Next.js)
- [misterhandy-admin](https://github.com/de2z/misterhandy-admin) — admin web services panel (Next.js, TypeScript)
- [misterhandy-app](https://github.com/de2z/misterhandy-app) — client app (TypeScript)

---

## Features

**Authentication & roles**
- Token-based authentication with Laravel Sanctum (login, logout, token request, token check and revoke)
- Role-based access control: `admin` and `customer`, enforced through route middleware
- Separate token endpoints for customers and vendors

**Customers**
- Customer self-registration
- Admin can list, view, update, soft-delete and restore customers
- Contact management with verification (`vendor` and `customer` contacts)

**Vendors & services**
- Vendor management (CRUD + restore) by admin
- Service catalogue with a category tree and price history ("price as of" a given date)
- Vendor-specific services that admin can update or remove

**Jobs (service orders)**
- Customers create, update and cancel jobs
- Job verification and status workflow managed by admin
- Customers can see the assigned vendor, schedule and payment for each job

**Scheduling**
- Admin creates schedules for jobs and assigns or removes staff

**Payments**
- Payment records per job
- Customers upload proof of transfer for a payment

**Admin utilities**
- Dashboard resource counts
- Global search across resources (spatie/laravel-searchable)
- Centralized validation messages for the frontend

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Language | PHP 7.3+ / 8.0 |
| Framework | Laravel 8 |
| Auth | Laravel Sanctum |
| Libraries | laravel-cors, laravel-phone (phone validation), laravel-searchable, laravel-username-generator, Guzzle |
| Testing | PHPUnit |

---

## API Overview

All protected routes require a Sanctum bearer token: `Authorization: Bearer <token>`.

| Area | Example endpoints | Access |
| --- | --- | --- |
| Auth | `POST /api/login`, `DELETE /api/logout`, `GET /api/me` | Public / authenticated |
| Registration | `POST /api/customer/registration` | Public |
| Customers | `GET /api/customer`, `GET /api/customer/{id}/restore` | Admin |
| Vendors | `GET /api/vendor`, `GET /api/vendor/{id}/service` | Admin |
| Services | `GET /api/service/tree`, `GET /api/service/priceasoff` | Admin |
| Jobs | `POST /api/job`, `GET /api/job/{id}/schedule`, `PUT /api/job/{id}/status` | Customer / Admin |
| Schedules | `POST /api/schedule`, `POST /api/schedule/{id}/staff` | Admin |
| Payments | `GET /api/payment`, `POST /api/transaction/{payment}/upload` | Admin / Customer |
| Search | `GET /api/resource/search`, `GET /api/resource/count` | Admin |

See [`routes/api.php`](routes/api.php) for the full list.

---

## Getting Started

### Requirements
- PHP 7.3 or newer
- Composer
- A database supported by Laravel (configure it in `.env`)

### Installation

```bash
git clone https://github.com/de2z/misterhandybali-services.git
cd misterhandybali-services

composer install
cp .env.example .env
php artisan key:generate

# set your database credentials in .env, then:
php artisan migrate --seed

php artisan serve
```

The API is now available at `http://localhost:8000/api`. Quick check:

```bash
curl http://localhost:8000/api/test
# "Hi There !"
```

### Running tests

```bash
php artisan test
```

---

## Project Structure

```
app/
  Http/Controllers/   # Auth, Customer, Vendor, Service, Job, Schedule, Payment, ...
routes/
  api.php             # all API routes, grouped by role
database/
  migrations/         # database schema
  seeders/            # initial data
```

---

## Author

**Dede Kurniawan Kadek** — Backend Developer, Bali, Indonesia
GitHub: [@de2z](https://github.com/de2z)

Built as the final project (Tugas Akhir) for the Bachelor of Computer program, Information Technology Management, INSTIKI.
