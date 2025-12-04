# Copilot Instructions - Laravel API Flutter Code

## Project Overview
A **Laravel 12 REST API** designed for Flutter mobile app integration. Built with modern PHP 8.2+, uses Eloquent ORM for database operations, and integrates Vite for asset bundling with Tailwind CSS.

## Architecture

### Directory Structure
- **`app/Models/`** - Eloquent models (User, Category) - define data structures and relationships
- **`app/Http/Controllers/`** - API controller logic (currently minimal)
- **`routes/`** - Route definitions (`web.php` for web routes, `console.php` for CLI commands)
- **`database/migrations/`** - Database schema definitions; run with `artisan migrate`
- **`database/seeders/`** - Test data factories; `DatabaseSeeder.php` is the entry point
- **`database/factories/`** - Model factories for test data generation (see `UserFactory.php` pattern)
- **`config/`** - Configuration files loaded from `.env` (app, database, cache, mail, etc.)
- **`bootstrap/app.php`** - Application bootstrap; defines routing and middleware configuration
- **`tests/`** - PHPUnit tests split into Feature/ and Unit/ subdirectories

### Database
- **Default connection:** SQLite (dev) via `config/database.php`
- **Current schema:** Users table (default), Categories table (user_id foreign key, name, timestamps)
- **Eloquent pattern:** Models inherit `Illuminate\Database\Eloquent\Model` with optional `HasFactory` trait

## Key Patterns

### Model Definition
Models use **attribute casting** and **factory traits**:
```php
// app/Models/User.php
protected function casts(): array {
    return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
}
use HasFactory; // Links to Database\Factories\UserFactory
```

### Database Migrations
Migration files follow the naming convention `YYYY_MM_DD_HHMMSS_description.php`. Use `Schema::create()` and `Blueprint` for column definitions. Always include `down()` for reversibility.

### Testing Setup
- Tests run against in-memory SQLite (via `phpunit.xml` env vars)
- Extend `Tests\TestCase` for feature/unit tests
- Use `User::factory()->create()` pattern for test data

## Developer Workflows

### Setup & Installation
```bash
composer install                    # Install PHP dependencies
cp .env.example .env               # Create environment config
php artisan key:generate            # Generate APP_KEY
php artisan migrate                # Run database migrations
npm install && npm run build       # Install/build frontend assets
```

### Running the Application
```bash
composer run dev    # Runs server, queue listener, Vite dev server concurrently
php artisan serve   # Manual server start (port 8000)
```

### Testing
```bash
composer run test     # Clear config cache + run phpunit
php artisan test      # Direct phpunit execution
```

### Database Operations
```bash
php artisan migrate              # Run pending migrations
php artisan migrate:fresh        # Drop and re-run all migrations
php artisan migrate:reset        # Rollback all migrations
php artisan db:seed              # Run DatabaseSeeder
php artisan tinker               # Interactive REPL for database queries
```

### Frontend (Vite + Tailwind)
```bash
npm run dev     # Development server (HMR enabled)
npm run build   # Production build
```

## Artisan Commands
- **`php artisan list`** - All available commands
- **`php artisan make:model ModelName -m`** - Create model + migration
- **`php artisan make:migration create_table_name --create=table_name`** - Create migration
- **`php artisan make:factory ModelNameFactory`** - Create factory
- **`php artisan make:controller ControllerName`** - Create controller
- **`php artisan tinker`** - Interactive shell for testing queries

## Important Notes

### Naming Conventions
- **Models:** PascalCase singular (`User`, `Category`)
- **Migrations:** snake_case with timestamps (`2025_12_02_090733_create_categories_table.php`)
- **Factories:** `ModelNameFactory` class naming
- **Controllers:** PascalCase with `Controller` suffix

### Configuration
- `.env` file controls environment settings (APP_NAME, DB_CONNECTION, etc.)
- `config/app.php`, `config/database.php` are primary configuration sources
- Use `env('KEY_NAME')` to access `.env` values in code

### Frontend Integration
- Vite configuration in `vite.config.js` handles Laravel plugin setup
- Tailwind CSS v4 is configured as Vite plugin
- Asset refresh enabled for development (auto-reload on file changes)
- Entry points: `resources/css/app.css`, `resources/js/app.js`

## When Adding Features

1. **Creating API endpoints:** Add route in `routes/web.php`, create controller method in `app/Http/Controllers/`
2. **Adding database tables:** Use `php artisan make:migration`, then run `php artisan migrate`
3. **Adding model relationships:** Define in model class (e.g., `Category::user()` belongs-to)
4. **Writing tests:** Extend `Tests\TestCase`, use factory pattern for test data
5. **Adding frontend pages:** Create blade templates in `resources/views/`, reference in routes

## PHP & Laravel Versions
- **PHP:** 8.2+ (see `composer.json`)
- **Laravel:** 12.x (latest modern framework syntax)
- **Key packages:** laravel/framework, laravel/tinker, fakerphp/faker (dev), phpunit/phpunit (dev)
