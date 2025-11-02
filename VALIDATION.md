# Project Validation Checklist

This document helps you verify that the multi-tenant e-commerce platform is set up correctly.

## ✅ Pre-Installation Checklist

### System Requirements
- [ ] PHP 8.1 or higher installed
- [ ] Composer installed
- [ ] Node.js 18.x or higher installed
- [ ] npm/yarn/pnpm installed
- [ ] MySQL 8.0 or higher installed
- [ ] Git installed

### Verify Installations
```bash
# Check PHP version
php -v

# Check Composer
composer --version

# Check Node.js
node -v

# Check npm
npm -v

# Check MySQL
mysql --version
```

## ✅ Backend Validation

### 1. File Structure
Verify these files exist:
- [ ] `backend/composer.json`
- [ ] `backend/.env.example`
- [ ] `backend/config/database.php`
- [ ] `backend/config/tenancy.php`
- [ ] `backend/app/Models/Tenant.php`
- [ ] `backend/app/Models/Product.php`
- [ ] `backend/app/Services/TenancyService.php`
- [ ] `backend/app/Http/Middleware/TenantMiddleware.php`
- [ ] `backend/routes/api.php`
- [ ] `backend/database/migrations/2024_01_01_000001_create_tenants_table.php`
- [ ] `backend/database/migrations/tenant/` directory exists

### 2. Configuration
- [ ] `.env` file created from `.env.example`
- [ ] `APP_KEY` generated
- [ ] Database credentials configured
- [ ] Tenant database credentials configured

### 3. Database Setup
```bash
# Check if central database exists
mysql -u your_user -p -e "SHOW DATABASES LIKE 'multi_tenant_central';"

# Check if migrations table exists
mysql -u your_user -p multi_tenant_central -e "SHOW TABLES;"
```

### 4. Dependencies
```bash
cd backend

# Check if vendor directory exists
ls -la vendor/

# Verify key packages
composer show | grep laravel/framework
composer show | grep laravel/sanctum
```

### 5. API Routes
```bash
# List all routes (requires Laravel to be set up)
php artisan route:list
```

Expected routes:
- `POST api/central/tenants`
- `GET api/products`
- `POST api/auth/customer/login`
- `POST api/admin/products`

## ✅ Frontend Validation

### 1. File Structure
Verify these files exist:
- [ ] `frontend/package.json`
- [ ] `frontend/tsconfig.json`
- [ ] `frontend/next.config.ts`
- [ ] `frontend/tailwind.config.ts`
- [ ] `frontend/.env.local.example`
- [ ] `frontend/src/app/layout.tsx`
- [ ] `frontend/src/app/page.tsx`
- [ ] `frontend/src/lib/api.ts`
- [ ] `frontend/src/store/cartStore.ts`
- [ ] `frontend/src/store/authStore.ts`
- [ ] `frontend/src/types/index.ts`
- [ ] `frontend/src/components/Header.tsx`
- [ ] `frontend/src/components/ProductCard.tsx`

### 2. Configuration
- [ ] `.env.local` file created
- [ ] `NEXT_PUBLIC_API_URL` configured
- [ ] `NEXT_PUBLIC_CENTRAL_API_URL` configured

### 3. Dependencies
```bash
cd frontend

# Check if node_modules exists
ls -la node_modules/

# Verify key packages
npm list react
npm list next
npm list typescript
npm list tailwindcss
npm list zustand
npm list axios
```

### 4. TypeScript Configuration
```bash
# Check TypeScript compilation
npx tsc --noEmit
```

Should show no errors (or only minor warnings).

### 5. Build Test
```bash
# Test Next.js build
npm run build
```

Should complete without errors.

## ✅ Integration Testing

### 1. Backend Server
```bash
cd backend

# Start Laravel server (for testing only)
php artisan serve
```

Expected output:
```
Laravel development server started: http://127.0.0.1:8000
```

### 2. Frontend Server
```bash
cd frontend

# Start Next.js dev server (for testing only)
npm run dev
```

Expected output:
```
ready - started server on 0.0.0.0:3000
```

### 3. API Connectivity
```bash
# Test central API
curl http://localhost:8000/api/central/tenants

# Should return JSON response (empty array or list of tenants)
```

### 4. Create Test Tenant
```bash
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Store",
    "subdomain": "test",
    "email": "test@example.com"
  }'
```

Expected response:
```json
{
  "message": "Tenant created successfully",
  "tenant": {
    "id": 1,
    "name": "Test Store",
    "subdomain": "test",
    ...
  }
}
```

### 5. Verify Tenant Database
```bash
# Check if tenant database was created
mysql -u your_user -p -e "SHOW DATABASES LIKE 'tenant_%';"
```

Should show `tenant_test` or similar.

### 6. Test Tenant API
```bash
# Test products endpoint with tenant context
curl http://localhost:8000/api/products \
  -H "Host: test.localhost"
```

Expected response:
```json
{
  "data": [],
  "current_page": 1,
  ...
}
```

### 7. Frontend Access
Open browser and navigate to:
- [ ] `http://localhost:3000` - Homepage loads
- [ ] `http://localhost:3000/products` - Products page loads
- [ ] `http://localhost:3000/cart` - Cart page loads
- [ ] `http://localhost:3000/login` - Login page loads
- [ ] `http://localhost:3000/register` - Register page loads
- [ ] `http://localhost:3000/admin` - Admin page loads

## ✅ Functional Testing

### 1. Customer Registration
- [ ] Navigate to `/register`
- [ ] Fill in registration form
- [ ] Submit form
- [ ] Verify redirect to homepage
- [ ] Verify user is logged in (check header)

### 2. Product Browsing
- [ ] Navigate to `/products`
- [ ] Verify products load (may be empty initially)
- [ ] Test category filter
- [ ] Test search functionality

### 3. Shopping Cart
- [ ] Add product to cart (requires products to exist)
- [ ] Navigate to `/cart`
- [ ] Verify cart items display
- [ ] Test quantity update
- [ ] Test item removal

### 4. Admin Access
- [ ] Navigate to `/admin`
- [ ] Login with admin credentials
- [ ] Verify dashboard loads
- [ ] Navigate to Products section
- [ ] Navigate to Orders section

## ✅ Multi-Tenancy Testing

### 1. Create Multiple Tenants
```bash
# Create tenant 1
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{"name":"Store 1","subdomain":"store1","email":"admin@store1.com"}'

# Create tenant 2
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{"name":"Store 2","subdomain":"store2","email":"admin@store2.com"}'
```

### 2. Verify Isolation
```bash
# Check databases
mysql -u your_user -p -e "SHOW DATABASES LIKE 'tenant_%';"
```

Should show:
- `tenant_store1`
- `tenant_store2`

### 3. Test Tenant Separation
- [ ] Access `http://store1.localhost:3000`
- [ ] Create product in store1
- [ ] Access `http://store2.localhost:3000`
- [ ] Verify product from store1 is NOT visible in store2

## ✅ Performance Checks

### 1. Database Queries
```bash
# Enable query logging in Laravel
# Check .env: DB_LOG_QUERIES=true

# Monitor slow queries
mysql -u your_user -p -e "SHOW PROCESSLIST;"
```

### 2. Frontend Performance
- [ ] Check Lighthouse score in Chrome DevTools
- [ ] Verify page load times < 3 seconds
- [ ] Check for console errors
- [ ] Verify responsive design on mobile

### 3. API Response Times
```bash
# Test API response time
time curl http://localhost:8000/api/products
```

Should be < 500ms for simple queries.

## ✅ Security Checks

### 1. Authentication
- [ ] Verify unauthenticated users cannot access protected routes
- [ ] Verify tokens expire correctly
- [ ] Verify password hashing works

### 2. Authorization
- [ ] Verify customers cannot access admin routes
- [ ] Verify tenant isolation (no cross-tenant data access)
- [ ] Verify SQL injection protection

### 3. CORS
- [ ] Verify CORS headers are set correctly
- [ ] Verify frontend can make API requests
- [ ] Verify unauthorized domains are blocked

## ✅ Error Handling

### 1. Backend Errors
- [ ] Test invalid API requests
- [ ] Test database connection errors
- [ ] Test validation errors
- [ ] Verify error responses are JSON formatted

### 2. Frontend Errors
- [ ] Test API connection failures
- [ ] Test invalid form submissions
- [ ] Test 404 pages
- [ ] Verify error messages display correctly

## 🐛 Common Issues and Solutions

### Issue: "SQLSTATE[HY000] [1045] Access denied"
**Solution**: Check database credentials in `.env`

### Issue: "Tenant not found"
**Solution**: Verify tenant exists in central database and subdomain is correct

### Issue: "CORS policy error"
**Solution**: Update `config/cors.php` to allow frontend domain

### Issue: "Module not found" in Next.js
**Solution**: 
```bash
rm -rf node_modules package-lock.json
npm install
```

### Issue: "Class not found" in Laravel
**Solution**:
```bash
composer dump-autoload
```

### Issue: Frontend can't connect to API
**Solution**: Verify `NEXT_PUBLIC_API_URL` in `.env.local` and Laravel server is running

## 📊 Validation Summary

Once all checkboxes are marked:
- ✅ System is properly installed
- ✅ Backend is configured and running
- ✅ Frontend is configured and running
- ✅ Multi-tenancy is working
- ✅ API integration is functional
- ✅ Security measures are in place

## 🎉 Next Steps

After validation:
1. Create your first real tenant
2. Add products and categories
3. Customize branding and themes
4. Configure payment gateway
5. Set up email notifications
6. Deploy to production

---

**Note**: This checklist should be completed in order. If any step fails, resolve the issue before proceeding to the next step.
