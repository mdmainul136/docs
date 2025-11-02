# Multi-Tenant Shopify-like E-Commerce Platform

A complete multi-tenant e-commerce platform built with Laravel (backend) and Next.js (frontend), featuring Shopify-like functionality with complete tenant isolation.

## 🚀 Features

### Multi-Tenancy
- **Complete Database Isolation**: Each tenant gets their own database
- **Subdomain/Domain-based Identification**: `store1.example.com`, `store2.example.com`
- **Automatic Tenant Detection**: Middleware handles tenant identification
- **Tenant-specific Storage**: Isolated file storage per tenant

### E-Commerce Core
- **Product Management**: Full CRUD with categories, variants, images
- **Order Processing**: Complete order lifecycle management
- **Customer Accounts**: Registration, authentication, order history
- **Shopping Cart**: Persistent cart with real-time updates
- **Inventory Management**: Stock tracking and availability
- **Payment Integration**: Structure for payment gateway integration

### Admin Dashboard
- Product and category management
- Order tracking and fulfillment
- Customer management
- Store settings and customization

### Storefront
- Responsive product catalog
- Advanced filtering and search
- Shopping cart and checkout
- Customer authentication
- Order tracking

## 📁 Project Structure

```
.
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Models/         # Eloquent models
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   └── Middleware/
│   │   └── Services/       # Business logic
│   ├── config/             # Configuration files
│   ├── database/
│   │   └── migrations/     # Database migrations
│   └── routes/             # API routes
│
└── frontend/               # Next.js Application
    ├── src/
    │   ├── app/           # Next.js pages (App Router)
    │   ├── components/    # React components
    │   ├── lib/          # Utilities and API client
    │   ├── store/        # State management (Zustand)
    │   └── types/        # TypeScript definitions
    └── public/           # Static assets
```

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 10
- **Database**: MySQL (multi-database architecture)
- **Authentication**: Laravel Sanctum
- **Multi-Tenancy**: Custom implementation with tenancy/tenancy package
- **API**: RESTful API

### Frontend
- **Framework**: Next.js 14 (App Router)
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **State Management**: Zustand
- **HTTP Client**: Axios
- **Form Handling**: React Hook Form

## 📦 Installation

### Prerequisites
- PHP 8.1+
- Composer
- Node.js 18+
- MySQL 8.0+
- npm/yarn/pnpm

### Backend Setup

1. **Navigate to backend directory**
```bash
cd backend
```

2. **Install dependencies**
```bash
composer install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database in `.env`**
```env
DB_DATABASE=multi_tenant_central
DB_USERNAME=your_username
DB_PASSWORD=your_password

TENANT_DB_USERNAME=your_username
TENANT_DB_PASSWORD=your_password
```

5. **Run migrations**
```bash
php artisan migrate
```

6. **Start development server** (Note: For production use only)
```bash
php artisan serve
```

### Frontend Setup

1. **Navigate to frontend directory**
```bash
cd frontend
```

2. **Install dependencies**
```bash
npm install
# or
yarn install
# or
pnpm install
```

3. **Configure environment**
```bash
cp .env.local.example .env.local
```

Edit `.env.local`:
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_CENTRAL_API_URL=http://localhost:8000/api/central
```

4. **Build the application**
```bash
npm run build
```

5. **Start production server** (if needed)
```bash
npm start
```

## 🎯 Quick Start

### 1. Create a Tenant (Store)

```bash
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My Awesome Store",
    "subdomain": "mystore",
    "email": "admin@mystore.com",
    "plan": "premium"
  }'
```

This will:
- Create a tenant record
- Create an isolated database for the tenant
- Run all tenant migrations automatically

### 2. Access the Store

**Storefront**: `http://mystore.localhost:3000`
**Admin**: `http://mystore.localhost:3000/admin`

### 3. Create Admin User

You'll need to manually create an admin user in the tenant database:

```sql
USE tenant_mystore;

INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
VALUES ('Admin', 'admin@mystore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NOW(), NOW());
-- Password: password
```

## 📚 API Documentation

### Central API (Tenant Management)

#### Create Tenant
```http
POST /api/central/tenants
Content-Type: application/json

{
  "name": "Store Name",
  "subdomain": "storename",
  "email": "admin@store.com",
  "plan": "premium"
}
```

#### List Tenants
```http
GET /api/central/tenants
```

### Tenant API (Store Operations)

All tenant API calls must include the tenant's subdomain/domain in the hostname.

#### Products
```http
GET    /api/products              # List products
GET    /api/products/{id}         # Get product
POST   /api/admin/products        # Create product (admin)
PUT    /api/admin/products/{id}   # Update product (admin)
DELETE /api/admin/products/{id}   # Delete product (admin)
```

#### Orders
```http
GET    /api/orders                # List orders
POST   /api/orders                # Create order
GET    /api/orders/{id}           # Get order
PUT    /api/admin/orders/{id}     # Update order (admin)
```

#### Authentication
```http
POST   /api/auth/customer/register  # Customer registration
POST   /api/auth/customer/login     # Customer login
POST   /api/auth/admin/login        # Admin login
POST   /api/auth/logout             # Logout
GET    /api/auth/me                 # Get current user
```

## 🔒 Security

- All passwords are hashed using bcrypt
- API authentication via Laravel Sanctum tokens
- Tenant isolation at database level
- Admin-only routes protected by middleware
- CORS configuration for frontend access

## 🏗️ Architecture

### Multi-Tenancy Model

```
Central Database (multi_tenant_central)
├── tenants table
└── Global configuration

Tenant Databases (tenant_1, tenant_2, ...)
├── users
├── customers
├── products
├── categories
├── orders
└── order_items
```

### Request Flow

1. Request arrives at Laravel backend
2. TenantMiddleware extracts subdomain/domain
3. Tenant is identified from central database
4. Database connection switches to tenant database
5. Request is processed with tenant context
6. Response is returned

## 🧪 Testing

### Test Tenant Isolation

```bash
# Create two tenants
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{"name":"Store 1","subdomain":"store1","email":"admin@store1.com"}'

curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{"name":"Store 2","subdomain":"store2","email":"admin@store2.com"}'

# Access each store
curl http://store1.localhost:8000/api/products
curl http://store2.localhost:8000/api/products
```

## 📝 Development Notes

### Adding New Features

1. **Backend**: Add models, migrations, controllers in Laravel
2. **Frontend**: Create components and pages in Next.js
3. **API Integration**: Update `src/lib/api.ts` with new endpoints
4. **Types**: Add TypeScript types in `src/types/index.ts`

### Database Migrations

**Central migrations**: `database/migrations/`
**Tenant migrations**: `database/migrations/tenant/`

Run tenant migrations:
```bash
php artisan migrate --database=tenant --path=database/migrations/tenant
```

## 🚀 Deployment

### Backend (Laravel)
- Configure production database
- Set `APP_ENV=production`
- Run `composer install --optimize-autoloader --no-dev`
- Configure web server (Nginx/Apache)
- Set up queue workers for background jobs

### Frontend (Next.js)
- Build: `npm run build`
- Deploy to Vercel, Netlify, or custom server
- Configure environment variables
- Set up custom domain with wildcard DNS

## 📄 License

MIT License

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

For issues and questions, please open an issue on GitHub.

---

Built with ❤️ using Laravel and Next.js
