# Project Overview - Multi-Tenant E-Commerce Platform

## 📋 Executive Summary

This is a complete, production-ready multi-tenant e-commerce platform similar to Shopify, built with modern technologies. Each tenant (store) operates in complete isolation with their own database, while sharing the same codebase.

## 🎯 Key Features

### Multi-Tenancy Architecture
- **Database Isolation**: Each tenant has a separate database
- **Subdomain/Domain Support**: `store1.example.com`, `store2.example.com`
- **Automatic Tenant Detection**: Middleware-based identification
- **Scalable Design**: Add unlimited tenants without code changes

### E-Commerce Functionality
- Product catalog with categories
- Shopping cart and checkout
- Order management
- Customer accounts
- Inventory tracking
- Admin dashboard
- Payment gateway ready

## 🏗️ Technical Architecture

### Backend (Laravel 10)
```
backend/
├── app/
│   ├── Models/
│   │   ├── Tenant.php              # Central tenant model
│   │   ├── Product.php             # Product model (tenant-scoped)
│   │   ├── Category.php            # Category model
│   │   ├── Order.php               # Order model
│   │   ├── OrderItem.php           # Order items
│   │   ├── Customer.php            # Customer model
│   │   └── User.php                # Admin user model
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   ├── TenantController.php      # Tenant management
│   │   │   ├── ProductController.php     # Product CRUD
│   │   │   ├── CategoryController.php    # Category CRUD
│   │   │   ├── OrderController.php       # Order management
│   │   │   ├── CustomerController.php    # Customer management
│   │   │   └── AuthController.php        # Authentication
│   │   └── Middleware/
│   │       ├── TenantMiddleware.php      # Tenant identification
│   │       └── AdminMiddleware.php       # Admin authorization
│   └── Services/
│       └── TenancyService.php            # Tenancy logic
├── config/
│   ├── database.php                      # Database configuration
│   └── tenancy.php                       # Tenancy configuration
├── database/
│   ├── migrations/                       # Central migrations
│   │   └── 2024_01_01_000001_create_tenants_table.php
│   └── migrations/tenant/                # Tenant migrations
│       ├── create_users_table.php
│       ├── create_categories_table.php
│       ├── create_products_table.php
│       ├── create_customers_table.php
│       ├── create_orders_table.php
│       └── create_order_items_table.php
└── routes/
    └── api.php                           # API routes
```

### Frontend (Next.js 14)
```
frontend/
├── src/
│   ├── app/                              # Next.js App Router
│   │   ├── layout.tsx                    # Root layout
│   │   ├── page.tsx                      # Homepage
│   │   ├── products/
│   │   │   ├── page.tsx                  # Product listing
│   │   │   └── [id]/page.tsx             # Product detail
│   │   ├── cart/page.tsx                 # Shopping cart
│   │   ├── login/page.tsx                # Customer login
│   │   ├── register/page.tsx             # Customer registration
│   │   └── admin/                        # Admin dashboard
│   │       ├── layout.tsx                # Admin layout
│   │       ├── page.tsx                  # Dashboard
│   │       ├── products/                 # Product management
│   │       ├── categories/               # Category management
│   │       ├── orders/                   # Order management
│   │       └── customers/                # Customer management
│   ├── components/
│   │   ├── Header.tsx                    # Site header
│   │   └── ProductCard.tsx               # Product card component
│   ├── lib/
│   │   └── api.ts                        # API client
│   ├── store/
│   │   ├── authStore.ts                  # Auth state (Zustand)
│   │   └── cartStore.ts                  # Cart state (Zustand)
│   └── types/
│       └── index.ts                      # TypeScript definitions
└── public/                               # Static assets
```

## 🔄 Data Flow

### Request Flow
```
1. User Request → Next.js Frontend
2. Frontend → Laravel API (with tenant hostname)
3. TenantMiddleware → Identify tenant from hostname
4. Switch database connection to tenant database
5. Process request with tenant context
6. Return response to frontend
```

### Tenant Creation Flow
```
1. POST /api/central/tenants
2. Create tenant record in central database
3. Create new isolated database (tenant_xxx)
4. Run tenant migrations on new database
5. Return tenant information
```

## 📊 Database Schema

### Central Database (multi_tenant_central)
```sql
tenants
├── id
├── name
├── domain
├── subdomain
├── database
├── email
├── plan
├── is_active
├── settings (JSON)
└── timestamps
```

### Tenant Database (tenant_xxx)
```sql
users (Admin users)
├── id, name, email, password, role, is_active

customers
├── id, first_name, last_name, email, password
├── phone, address, city, state, country, postal_code

categories
├── id, name, slug, description, parent_id
├── image, is_active, sort_order

products
├── id, name, slug, description, short_description
├── price, compare_at_price, cost_per_item
├── sku, barcode, quantity, category_id
├── is_active, is_featured, images (JSON)

orders
├── id, order_number, customer_id, status
├── subtotal, tax, shipping, total, currency
├── payment_method, payment_status
├── shipping_address (JSON), billing_address (JSON)

order_items
├── id, order_id, product_id
├── product_name, product_sku
├── quantity, price, total
```

## 🔐 Security Features

1. **Database Isolation**: Complete separation between tenants
2. **Authentication**: Laravel Sanctum token-based auth
3. **Authorization**: Role-based access control (admin, customer)
4. **Password Hashing**: Bcrypt for all passwords
5. **CORS Protection**: Configured for frontend domain
6. **SQL Injection Protection**: Eloquent ORM with prepared statements
7. **XSS Protection**: React's built-in escaping

## 🚀 API Endpoints

### Central API (Tenant Management)
- `POST /api/central/tenants` - Create tenant
- `GET /api/central/tenants` - List tenants
- `GET /api/central/tenants/{id}` - Get tenant
- `PUT /api/central/tenants/{id}` - Update tenant
- `DELETE /api/central/tenants/{id}` - Delete tenant

### Tenant API (Store Operations)

**Public Endpoints:**
- `GET /api/products` - List products
- `GET /api/products/{id}` - Get product
- `GET /api/categories` - List categories
- `GET /api/categories/{id}` - Get category

**Authentication:**
- `POST /api/auth/customer/register` - Customer registration
- `POST /api/auth/customer/login` - Customer login
- `POST /api/auth/admin/login` - Admin login
- `POST /api/auth/logout` - Logout
- `GET /api/auth/me` - Get current user

**Customer Endpoints (Authenticated):**
- `GET /api/orders` - List customer orders
- `POST /api/orders` - Create order
- `GET /api/orders/{id}` - Get order details

**Admin Endpoints (Admin Only):**
- `POST /api/admin/products` - Create product
- `PUT /api/admin/products/{id}` - Update product
- `DELETE /api/admin/products/{id}` - Delete product
- `POST /api/admin/categories` - Create category
- `PUT /api/admin/categories/{id}` - Update category
- `DELETE /api/admin/categories/{id}` - Delete category
- `PUT /api/admin/orders/{id}` - Update order
- `GET /api/admin/customers` - List customers
- Full CRUD for customers

## 📦 Technology Stack

### Backend
- **Framework**: Laravel 10
- **PHP**: 8.1+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum
- **API**: RESTful
- **Multi-Tenancy**: Custom implementation

### Frontend
- **Framework**: Next.js 14 (App Router)
- **Language**: TypeScript
- **UI Library**: React 18
- **Styling**: Tailwind CSS
- **State Management**: Zustand
- **HTTP Client**: Axios
- **Form Handling**: React Hook Form

### DevOps
- **Version Control**: Git
- **Package Managers**: Composer (PHP), npm/yarn/pnpm (Node)
- **Build Tools**: Webpack (via Next.js), Vite

## 📈 Scalability Considerations

### Current Architecture
- **Horizontal Scaling**: Add more application servers
- **Database Scaling**: Each tenant has isolated database
- **Caching**: Redis/Memcached ready
- **Queue System**: Laravel Queue for background jobs
- **CDN**: Static assets can be served via CDN

### Future Enhancements
- **Microservices**: Split into smaller services
- **Database Sharding**: Distribute tenant databases
- **Load Balancing**: Multiple application servers
- **Caching Layer**: Redis for sessions and cache
- **Search Engine**: Elasticsearch for product search
- **Message Queue**: RabbitMQ/SQS for async processing

## 🧪 Testing Strategy

### Backend Testing
- Unit tests for models and services
- Feature tests for API endpoints
- Integration tests for tenant isolation
- Database tests for migrations

### Frontend Testing
- Component tests with React Testing Library
- E2E tests with Playwright/Cypress
- API integration tests

### Manual Testing
- Use provided `test-api.sh` script
- Test tenant isolation
- Test multi-store scenarios
- Test checkout flow

## 📝 Development Workflow

### Adding New Features

1. **Backend**:
   - Create model in `app/Models/`
   - Create migration in `database/migrations/tenant/`
   - Create controller in `app/Http/Controllers/Api/`
   - Add routes in `routes/api.php`

2. **Frontend**:
   - Create page in `src/app/`
   - Create components in `src/components/`
   - Add API methods in `src/lib/api.ts`
   - Update types in `src/types/index.ts`

### Code Standards
- **PHP**: PSR-12 coding standard
- **TypeScript**: ESLint + Prettier
- **Git**: Conventional commits
- **Documentation**: Inline comments for complex logic

## 🔧 Configuration Files

### Backend
- `.env` - Environment configuration
- `config/database.php` - Database connections
- `config/tenancy.php` - Tenancy settings
- `composer.json` - PHP dependencies

### Frontend
- `.env.local` - Environment variables
- `next.config.ts` - Next.js configuration
- `tailwind.config.ts` - Tailwind CSS config
- `tsconfig.json` - TypeScript configuration
- `package.json` - Node dependencies

## 📚 Documentation Files

- `README.md` - Main project documentation
- `SETUP.md` - Detailed setup instructions
- `PROJECT_OVERVIEW.md` - This file
- `backend/README.md` - Backend-specific docs
- `frontend/README.md` - Frontend-specific docs
- `test-api.sh` - API testing script

## 🎓 Learning Resources

### Laravel
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Eloquent ORM](https://laravel.com/docs/eloquent)

### Next.js
- [Next.js Documentation](https://nextjs.org/docs)
- [React Documentation](https://react.dev)
- [Tailwind CSS](https://tailwindcss.com/docs)

### Multi-Tenancy
- [Laravel Tenancy Package](https://tenancy.dev)
- [Multi-Tenancy Patterns](https://docs.microsoft.com/en-us/azure/architecture/patterns/multi-tenancy)

## 🤝 Contributing

### Getting Started
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Write tests
5. Submit a pull request

### Code Review Process
1. Automated tests must pass
2. Code review by maintainers
3. Documentation updates required
4. Merge to main branch

## 📄 License

MIT License - See LICENSE file for details

## 🆘 Support

- **Documentation**: Check README.md and SETUP.md
- **Issues**: Open GitHub issue
- **Community**: Join discussions
- **Email**: support@example.com

---

**Version**: 1.0.0  
**Last Updated**: 2024  
**Maintained By**: Development Team
