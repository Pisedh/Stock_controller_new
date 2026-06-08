# ShopFlow — Laravel API Backend

## Requirements
- PHP >= 8.1
- Composer
- MySQL 8.x
- Laravel 10.x

---

## Setup

### 1. Install Laravel project
```bash
composer create-project laravel/laravel shopflow-backend
cd shopflow-backend
```

### 2. Install Sanctum (API auth)
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3. Copy files
Replace / merge the files from this folder into your fresh Laravel install:
- `app/Http/Controllers/` → all controllers
- `app/Models/` → User, Product, Order, Payment
- `database/migrations/` → all migration files
- `database/seeders/DatabaseSeeder.php`
- `routes/api.php`
- `config/cors.php`

### 4. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` — set your DB credentials:
```
DB_DATABASE=shopflow
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run migrations & seed
```bash
php artisan migrate --seed
```
Default credentials after seed:
- Admin: `admin@shopflow.com` / `admin123`
- Staff: `staff@shopflow.com` / `staff123`

### 6. Storage link (for product images)
```bash
php artisan storage:link
```

### 7. Update `config/auth.php`
Make sure the `api` guard uses `sanctum`:
```php
'guards' => [
    'api' => [
        'driver'   => 'sanctum',
        'provider' => 'users',
    ],
],
```

### 8. Run the API server
```bash
php artisan serve
# Runs on http://localhost:8000
```

---

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/login` | Login, returns token |
| POST | `/api/logout` | Logout (auth required) |
| GET | `/api/me` | Current user |
| GET/POST | `/api/customers` | List / create users |
| GET/PUT/DELETE | `/api/customers/{id}` | Show / update / delete user |
| GET/POST | `/api/products` | List / create products |
| GET/PUT/DELETE | `/api/products/{id}` | Show / update / delete product |
| POST | `/api/products/{id}/stock` | Update stock status |
| GET/POST | `/api/orders` | List / create orders |
| PUT/DELETE | `/api/orders/{id}` | Update qty / delete order |
| GET/POST | `/api/payments` | List / create payments |
| DELETE | `/api/payments/{id}` | Delete payment |
| GET | `/api/stats` | Dashboard stats |
| GET | `/api/monthly-revenue` | Revenue chart data |

All protected routes require header: `Authorization: Bearer {token}`
