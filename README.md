# BeautyTouch Backend

A robust, scalable, and modern salon/SaaS management backend built with Laravel 12, PHP 8.3, MySQL 8, Filament v4, Sanctum, and Spatie Permission.

---

## Features

- **Clean Architecture**: Service & Repository Pattern with strict separation of concerns.
- **Authentication**: Secure admin/user login APIs using Laravel Sanctum.
- **Authorization**: Role & permission management with Spatie Permission.
- **Admin Panel**: Powered by Filament v4.
- **Modern PHP/JS Stack**: Laravel 12, PHP 8.3, MySQL 8, Vite.
- **REST APIs**: FormRequest validation, Resource responses, DTO, enums.
- **Production Ready**: Tests, DB transactions, PSR-12, SOLID.

---

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Running the Application](#running-the-application)
- [Admin Login](#admin-login)
- [Testing](#testing)
- [Coding Standards & Architecture](#coding-standards--architecture)
- [Common Commands](#common-commands)
- [Troubleshooting](#troubleshooting)

---

## Requirements

- PHP 8.3+
- Composer 2.x
- MySQL 8.x
- Node.js 18+ and npm/yarn
- (Optional) Redis, Memcached

---

## Installation

1. **Clone the Repository**
  ```sh
    git clone https://github.com/sumuhridoy2002/beautytouch-filament.git
    cd beautytouch-filament
  ```
2. **Install PHP Dependencies**
  ```sh
    composer install
  ```
3. **Install JS Dependencies**
  ```sh
    npm install
    # or
    yarn install
  ```
4. **Copy & Configure Environment File**
  ```sh
    cp .env.example .env
    php artisan key:generate
  ```
5. **Set up Database**
  - Ensure your `.env` DB credentials are set:

---

## Database Setup

1. **Run Migrations**
  ```sh
    php artisan migrate
  ```
2. **Seed Roles, Admin, and Settings**
  ```sh
    php artisan db:seed
  ```
    *Creates default roles and a super admin.*

---

## Running the Application

- **Start Laravel Server**
- **Start Vite (for Admin Panel assets)**
- Visit: [http://localhost:8000/admin](http://localhost:8000/admin) (Filament Admin Panel)

---

## Admin Login

Default Super Admin credentials (*change after first login*):

- **Email**: `admin@beautytouch.com`
- **Password**: `password`

---

## Testing

1. **Run Tests**
  ```sh
    php artisan test
  ```

---

## Coding Standards & Architecture

This project follows:

- **Repository Pattern** for data access.
- **Service Layer** for business logic.
- Only Resources (never raw Models) returned from APIs.
- **FormRequest** for validation.
- **Eager Loading** in Repository queries.
- **Use of DTOs** where appropriate.
- All enums for statuses/attributes.
- **PSR-12**, SOLID, and Laravel best practices.
- **Filament Resources** for ALL admin modules.

---

## Common Commands

- **Clear/Cache Configurations**
- **Re-run Migrations**
- **Install Filament**

---

## Troubleshooting

- **Permission Issues:** Ensure storage and bootstrap/cache are writable.
- **Seeder Errors:** Ensure database connection is correct; run `php artisan migrate:fresh --seed`.
- **XDebug/OPcache:** Disable XDebug and clear OPcache for development if you run into weird errors.

---

## Contribution

- Fork, create a feature branch, submit PRs.
- Follow PSR-12, PR must pass all tests.

---

## License

MIT

---

*Contact maintainer at [contact@beautytouch.com](mailto:contact@beautytouch.com) for any queries.*