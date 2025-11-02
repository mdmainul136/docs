# Setup Guide - Multi-Tenant E-Commerce Platform

This guide will walk you through setting up the complete multi-tenant e-commerce platform.

## Prerequisites

Before you begin, ensure you have the following installed:

- **PHP**: 8.1 or higher
- **Composer**: Latest version
- **Node.js**: 18.x or higher
- **npm/yarn/pnpm**: Latest version
- **MySQL**: 8.0 or higher
- **Git**: For version control

## Step 1: Database Setup

### Create Central Database

```sql
CREATE DATABASE multi_tenant_central CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Create Database User (Optional)

```sql
CREATE USER 'tenant_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON multi_tenant_central.* TO 'tenant_user'@'localhost';
GRANT ALL PRIVILEGES ON `tenant_%`.* TO 'tenant_user'@'localhost';
FLUSH PRIVILEGES;
```

## Step 2: Backend Setup (Laravel)

### 1. Navigate to Backend Directory

```bash
cd backend
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

Edit `.env` file:

```env
APP_NAME="Multi-Tenant Shop"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

# Central Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multi_tenant_central
DB_USERNAME=tenant_user
DB_PASSWORD=secure_password

# Tenant Database Configuration
TENANT_DB_CONNECTION=tenant
TENANT_DB_HOST=127.0.0.1
TENANT_DB_PORT=3306
TENANT_DB_USERNAME=tenant_user
TENANT_DB_PASSWORD=secure_password

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,127.0.0.1,127.0.0.1:3000
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Central Database Migrations

```bash
php artisan migrate
```

### 6. (Optional) Start Development Server

**Note**: Only for testing purposes. Do not use in production.

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## Step 3: Frontend Setup (Next.js)

### 1. Navigate to Frontend Directory

```bash
cd ../frontend
```

### 2. Install Node Dependencies

```bash
npm install
# or
yarn install
# or
pnpm install
```

### 3. Configure Environment

```bash
cp .env.local.example .env.local
```

Edit `.env.local`:

```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_CENTRAL_API_URL=http://localhost:8000/api/central
```

### 4. Build the Application

```bash
npm run build
```

### 5. (Optional) Start Development Server

**Note**: Only for testing purposes.

```bash
npm run dev
```

The frontend will be available at `http://localhost:3000`

## Step 4: Create Your First Tenant

### Using cURL

```bash
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Demo Store",
    "subdomain": "demo",
    "email": "admin@demo.com",
    "plan": "premium"
  }'
```

### Using Postman

1. Create a new POST request
2. URL: `http://localhost:8000/api/central/tenants`
3. Headers: `Content-Type: application/json`
4. Body (raw JSON):
```json
{
  "name": "Demo Store",
  "subdomain": "demo",
  "email": "admin@demo.com",
  "plan": "premium"
}
```

This will:
- Create a tenant record in the central database
- Create a new database named `tenant_demo`
- Run all tenant migrations automatically

## Step 5: Create Admin User for Tenant

After creating a tenant, you need to create an admin user to access the admin panel.

### Connect to Tenant Database

```bash
mysql -u tenant_user -p
```

### Create Admin User

```sql
USE tenant_demo;

INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
VALUES (
  'Admin User',
  'admin@demo.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'admin',
  1,
  NOW(),
  NOW()
);
```

**Default Password**: `password`

**Important**: Change this password immediately in production!

## Step 6: Configure Local Hosts (Optional)

To test subdomain-based tenancy locally, add entries to your hosts file:

### Linux/Mac

```bash
sudo nano /etc/hosts
```

Add:
```
127.0.0.1 demo.localhost
127.0.0.1 store1.localhost
127.0.0.1 store2.localhost
```

### Windows

Edit `C:\Windows\System32\drivers\etc\hosts` as Administrator:

```
127.0.0.1 demo.localhost
127.0.0.1 store1.localhost
127.0.0.1 store2.localhost
```

## Step 7: Test the Application

### 1. Access the Storefront

Open your browser and navigate to:
- `http://localhost:3000` (if using default domain)
- `http://demo.localhost:3000` (if using subdomain)

### 2. Test Customer Registration

1. Click "Register" in the header
2. Fill in the registration form
3. Submit to create a customer account

### 3. Access Admin Panel

1. Navigate to `http://localhost:3000/admin`
2. Login with admin credentials:
   - Email: `admin@demo.com`
   - Password: `password`

### 4. Create Sample Products

In the admin panel:
1. Go to "Products"
2. Click "Add Product"
3. Fill in product details
4. Save

### 5. Test Shopping Flow

1. Browse products on the storefront
2. Add products to cart
3. Proceed to checkout
4. Complete order

## Step 8: Create Additional Tenants

To test multi-tenancy:

```bash
# Create Store 1
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Store One",
    "subdomain": "store1",
    "email": "admin@store1.com"
  }'

# Create Store 2
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Store Two",
    "subdomain": "store2",
    "email": "admin@store2.com"
  }'
```

Access each store:
- `http://store1.localhost:3000`
- `http://store2.localhost:3000`

## Troubleshooting

### Database Connection Issues

**Error**: `SQLSTATE[HY000] [1045] Access denied`

**Solution**: Check database credentials in `.env` file

### Tenant Database Not Created

**Error**: `Database not found`

**Solution**: Ensure the database user has permission to create databases:

```sql
GRANT ALL PRIVILEGES ON `tenant_%`.* TO 'tenant_user'@'localhost';
FLUSH PRIVILEGES;
```

### CORS Issues

**Error**: `CORS policy: No 'Access-Control-Allow-Origin' header`

**Solution**: Update `config/cors.php` in Laravel:

```php
'allowed_origins' => ['http://localhost:3000'],
'supports_credentials' => true,
```

### Subdomain Not Working

**Solution**: 
1. Check hosts file configuration
2. Ensure you're using the correct port
3. Clear browser cache

### Frontend Build Errors

**Error**: `Module not found` or TypeScript errors

**Solution**:
```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

## Production Deployment

### Backend (Laravel)

1. **Set Production Environment**
```env
APP_ENV=production
APP_DEBUG=false
```

2. **Optimize**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Configure Web Server** (Nginx example)
```nginx
server {
    listen 80;
    server_name *.example.com;
    root /var/www/backend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Frontend (Next.js)

1. **Build**
```bash
npm run build
```

2. **Deploy to Vercel** (Recommended)
```bash
vercel deploy
```

3. **Or use PM2**
```bash
pm2 start npm --name "shop-frontend" -- start
```

### DNS Configuration

For wildcard subdomains:
```
A    @              -> Your-Server-IP
A    *              -> Your-Server-IP
```

## Next Steps

1. **Customize Branding**: Update logos, colors, and themes
2. **Add Payment Gateway**: Integrate Stripe, PayPal, etc.
3. **Email Configuration**: Set up SMTP for order notifications
4. **Add More Features**: Reviews, wishlists, coupons, etc.
5. **Set Up Monitoring**: Use tools like Laravel Telescope
6. **Configure Backups**: Automate database backups

## Support

For issues or questions:
- Check the main README.md
- Review Laravel documentation: https://laravel.com/docs
- Review Next.js documentation: https://nextjs.org/docs

---

Happy coding! 🚀
