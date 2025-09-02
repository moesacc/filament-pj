# Filament Project

A Laravel + [Filament](https://filamentphp.com/) project for building modern admin panels and dashboards.

## 🚀 Features
- User-friendly admin panel powered by Filament
- Authentication & authorization (Laravel Breeze / Jetstream / Custom)
- CRUD operations with Filament resources
- Responsive design out-of-the-box
- Customizable theme & widgets
- Extendable with Filament plugins

## 🛠️ Requirements
- PHP >= 8.1
- Composer
- Node.js & npm (for frontend assets if required)
- MySQL / PostgreSQL / SQLite (or any Laravel-supported database)

## ⚙️ Installation

Clone the repository:

- git clone https://github.com/moesacc/filament-pj.git
- cd filament-pj
- composer install
- npm install && npm run build
- php artisan key:generate
- php artisan migrate --seed
- php artisan serve

Admin Access
php artisan make:filament-user
```bash
admin@gmail.com
12345




