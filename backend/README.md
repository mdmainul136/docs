# Multi-Tenant E-Commerce Backend (Laravel)

A robust multi-tenant e-commerce API built with Laravel, featuring complete tenant isolation and Shopify-like functionality.

## Features

- **Multi-Tenancy**: Complete database isolation per tenant (store)
- **Subdomain/Domain-based Identification**: Each store has its own subdomain or custom domain
- **E-Commerce Core**: Products, Categories, Orders, Customers, Inventory
- **Authentication**: Laravel Sanctum for API authentication
- **RESTful API**: Complete API for storefront and admin operations

## Architecture

### Database Structure
- **Central Database**: Manages tenants and global configuration
- **Tenant Databases**: Each tenant gets an isolated database for their store data

### Tenant Isolation
- Automatic tenant identification via subdomain/domain
- Dynamic database connection switching
- Tenant-specific file storage

## Installation

1. **Install Dependencies**
```bash
composer install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure Database**
Edit `.env` file:
```env
DB_DATABASE=multi_tenant_central
DB_USERNAME=your_username
DB_PASSWORD=your_password

TENANT_DB_USERNAME=your_username
TENANT_DB_PASSWORD=your_password
```

4. **Run Migrations**
```bash
# Central database migrations
php artisan migrate

# Tenant migrations will run automatically when creating a tenant
```

## API Endpoints

### Central API (Tenant Management)
```
POST   /api/central/tenants          - Create new tenant/store
GET    /api/central/tenants          - List all tenants
GET    /api/central/tenants/{id}     - Get tenant details
PUT    /api/central/tenants/{id}     - Update tenant
DELETE /api/central/tenants/{id}     - Delete tenant
```

### Tenant API (Store Operations)

#### Public Endpoints
```
GET    /api/products                 - List products
GET    /api/products/{id}            - Get product details
GET    /api/categories               - List categories
GET    /api/categories/{id}          - Get category details
```

#### Authentication
```
POST   /api/auth/customer/register   - Customer registration
POST   /api/auth/customer/login      - Customer login
POST   /api/auth/admin/login         - Admin login
POST   /api/auth/logout              - Logout
GET    /api/auth/me                  - Get current user
```

#### Customer Endpoints (Authenticated)
```
GET    /api/orders                   - List customer orders
POST   /api/orders                   - Create new order
GET    /api/orders/{id}              - Get order details
```

#### Admin Endpoints (Admin Only)
```
POST   /api/admin/products           - Create product
PUT    /api/admin/products/{id}      - Update product
DELETE /api/admin/products/{id}      - Delete product

POST   /api/admin/categories         - Create category
PUT    /api/admin/categories/{id}    - Update category
DELETE /api/admin/categories/{id}    - Delete category

PUT    /api/admin/orders/{id}        - Update order status

GET    /api/admin/customers          - List customers
POST   /api/admin/customers          - Create customer
GET    /api/admin/customers/{id}     - Get customer
PUT    /api/admin/customers/{id}     - Update customer
DELETE /api/admin/customers/{id}     - Delete customer
```

## Creating a Tenant

```bash
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My Store",
    "subdomain": "mystore",
    "email": "admin@mystore.com",
    "plan": "premium"
  }'
```

This will:
1. Create a tenant record in the central database
2. Create a new isolated database for the tenant
3. Run all tenant migrations automatically

## Accessing Tenant Stores

Once a tenant is created, access their store via:
- Subdomain: `http://mystore.localhost:8000/api/products`
- Custom domain: `http://mystore.com/api/products` (if configured)

## Models

### Central Models
- **Tenant**: Store/tenant management

### Tenant Models (Isolated per tenant)
- **User**: Admin users for store management
- **Customer**: Store customers
- **Product**: Product catalog
- **Category**: Product categories
- **Order**: Customer orders
- **OrderItem**: Order line items

## Security

- All passwords are hashed using bcrypt
- API authentication via Laravel Sanctum tokens
- Tenant isolation at database level
- Admin-only routes protected by middleware

## Configuration

### Tenancy Configuration (`config/tenancy.php`)
```php
'tenant_model' => App\Models\Tenant::class,
'tenant_connection' => 'tenant',
'database_prefix' => 'tenant_',
'storage_path' => storage_path('app/tenants'),
```

## Testing

Test tenant isolation:
```bash
# Create tenant
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Store","subdomain":"test","email":"test@example.com"}'

# Access tenant store
curl http://test.localhost:8000/api/products
```

## License

MIT License
