# Monitoring Surat Desa

A Laravel-based academic web project exploring village letter administration and tracking.

## Stack
PHP 8.2+, Laravel 12, Eloquent ORM, Blade, MySQL-compatible database, Composer, and npm.

## Local development
```bash
git clone https://github.com/KahfiFauzan/monitoringsurat.git
cd monitoringsurat
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set database credentials in your local `.env` and create the database before running:
```bash
php artisan migrate
php artisan serve
```
Run `npm run dev` in another terminal if developing frontend assets.

## Project notes
This repository represents an academic/portfolio implementation, not an official public administration service. Review actual controllers, routes, and database schema for supported workflows. Use fictional records when demonstrating the system and keep personal data and credentials out of Git.

[Portfolio](https://kahfifauzan.github.io/) · [Author](https://github.com/KahfiFauzan)
