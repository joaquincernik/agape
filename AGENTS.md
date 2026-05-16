# AGENTS.md - Agape Jeans Laravel App

## Tech Stack
- **Framework**: Laravel 12
- **Admin Panel**: Backpack CRUD 6.8 with theme-tabler
- **Frontend**: Tailwind CSS 4 + Vite
- **Database**: MySQL (production), SQLite in-memory (testing)
- **Code Style**: Laravel Pint
- **Testing**: PHPUnit

## Developer Commands

```bash
# Run all tests (clears config cache first)
composer test

# Run dev server with all services (PHP server, queue, logs, vite)
composer run dev

# Run tests only
php artisan test

# Run a single test
php artisan test --filter=TestName

# Code style fix
./vendor/bin/pint

# Clear config cache
php artisan config:clear
```

## Project Structure

- **Admin Controllers**: `app/Http/Controllers/Admin/*CrudController.php`
- **Models**: `app/Models/*.php`
- **Console Commands**: `app/Console/Commands/*.php`
- **Routes**: `routes/web.php`, `routes/backpack/custom.php`, `routes/console.php`
- **Config**: `config/backpack/*.php` (theme, operations, UI)

## Key Entry Points

- **Web Routes**: `routes/web.php`
- **Backpack Routes**: Automatically registered via Backpack package
- **Custom Backpack Routes**: `routes/backpack/custom.php`
- **Scheduler**: `routes/console.php` (contains daily `CalcularVentaDiaria` scheduled task)

## Database

- **Production**: MySQL (`agape_jeans` database)
- **Development**: SQLite file at `database/database.sqlite`
- **Testing**: In-memory SQLite (configured in `phpunit.xml`)

## Important Notes

1. Tests run with `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:` - do not assume MySQL features in tests
2. Backpack CRUD controllers use the `CheckIfAdmin` middleware
3. The app uses Laravel Pint for code style (not pre-configured to run automatically)
4. Vite config uses Tailwind CSS 4 (`@tailwindcss/vite` plugin)
5. The `composer run dev` script runs 4 processes concurrently: PHP server, queue listener, log watcher, and Vite dev server