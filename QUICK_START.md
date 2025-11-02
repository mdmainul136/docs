# Quick Start Guide

Get your multi-tenant e-commerce platform up and running in minutes!

## 🚀 5-Minute Setup

### Step 1: Database Setup (1 minute)

```bash
# Create central database
mysql -u root -p -e "CREATE DATABASE multi_tenant_central CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Create database user (optional but recommended)
mysql -u root -p -e "
CREATE USER 'tenant_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON multi_tenant_central.* TO 'tenant_user'@'localhost';
GRANT ALL PRIVILEGES ON \`tenant_%\`.* TO 'tenant_user'@'localhost';
FLUSH PRIVILEGES;
"
```

### Step 2: Backend Setup (2 minutes)

```bash
# Navigate to backend
cd backend

# Install dependencies
composer install

# Setup environment
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure database in .env
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# Run migrations
php artisan migrate
```

### Step 3: Frontend Setup (2 minutes)

```bash
# Navigate to frontend
cd ../frontend

# Install dependencies
npm install

# Setup environment
cp .env.local.example .env.local

# Build the application
npm run build
```

### Step 4: Create Your First Store

```bash
# Create a tenant
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My First Store",
    "subdomain": "mystore",
    "email": "admin@mystore.com"
  }'
```

### Step 5: Access Your Store

Open your browser:
- **Storefront**: `http://localhost:3000`
- **Admin Panel**: `http://localhost:3000/admin`

## 🎯 What You Get

### ✅ Complete E-Commerce Platform
- Product catalog with categories
- Shopping cart and checkout
- Order management
- Customer accounts
- Admin dashboard

### ✅ Multi-Tenant Architecture
- Unlimited stores from one codebase
- Complete data isolation per store
- Subdomain-based store access
- Scalable and secure

### ✅ Modern Tech Stack
- **Backend**: Laravel 10 (PHP)
- **Frontend**: Next.js 14 (React + TypeScript)
- **Styling**: Tailwind CSS
- **Database**: MySQL with multi-database architecture

## 📁 Project Structure

```
multi-tenant-shop/
├── backend/          # Laravel API
├── frontend/         # Next.js App
├── README.md         # Main documentation
├── SETUP.md          # Detailed setup guide
├── VALIDATION.md     # Validation checklist
└── test-api.sh       # API testing script
```

## 🔑 Key Concepts

### Multi-Tenancy
Each store (tenant) gets:
- Own database (e.g., `tenant_mystore`)
- Own subdomain (e.g., `mystore.example.com`)
- Isolated data and customers
- Shared codebase and infrastructure

### API Structure
```
Central API:  /api/central/*     (Tenant management)
Tenant API:   /api/*             (Store operations)
```

### Authentication
- **Customers**: Shop and place orders
- **Admins**: Manage store (products, orders, etc.)
- **Token-based**: Laravel Sanctum

## 🛠️ Common Tasks

### Create a New Tenant
```bash
curl -X POST http://localhost:8000/api/central/tenants \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Store Name",
    "subdomain": "storename",
    "email": "admin@store.com"
  }'
```

### Create Admin User for Tenant
```sql
USE tenant_storename;

INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
VALUES (
  'Admin',
  'admin@store.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'admin',
  1,
  NOW(),
  NOW()
);
-- Password: password
```

### Add a Product (via API)
```bash
curl -X POST http://localhost:8000/api/admin/products \
  -H "Host: mystore.localhost" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Sample Product",
    "price": 29.99,
    "quantity": 100,
    "is_active": true
  }'
```

### Test the API
```bash
# Make the script executable
chmod +x test-api.sh

# Run tests
./test-api.sh
```

## 📚 Documentation

- **README.md** - Overview and features
- **SETUP.md** - Detailed installation instructions
- **PROJECT_OVERVIEW.md** - Technical architecture
- **VALIDATION.md** - Testing checklist
- **backend/README.md** - Backend API documentation
- **frontend/README.md** - Frontend documentation

## 🔧 Configuration

### Backend (.env)
```env
APP_URL=http://localhost:8000
DB_DATABASE=multi_tenant_central
DB_USERNAME=tenant_user
DB_PASSWORD=your_password
TENANT_DB_USERNAME=tenant_user
TENANT_DB_PASSWORD=your_password
```

### Frontend (.env.local)
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_CENTRAL_API_URL=http://localhost:8000/api/central
```

## 🐛 Troubleshooting

### Backend won't start
```bash
# Check PHP version
php -v  # Should be 8.1+

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

### Frontend won't build
```bash
# Clear cache and reinstall
rm -rf node_modules package-lock.json .next
npm install
npm run build
```

### Can't create tenant
```bash
# Check database permissions
mysql -u tenant_user -p -e "SHOW GRANTS;"

# Should see: GRANT ALL PRIVILEGES ON `tenant_%`.*
```

### CORS errors
Update `backend/config/cors.php`:
```php
'allowed_origins' => ['http://localhost:3000'],
'supports_credentials' => true,
```

## 🎓 Learning Path

### Beginner
1. Read README.md
2. Follow SETUP.md
3. Create your first tenant
4. Add products via admin panel
5. Test the shopping flow

### Intermediate
1. Understand the API (backend/README.md)
2. Customize the frontend
3. Add new features
4. Integrate payment gateway

### Advanced
1. Study PROJECT_OVERVIEW.md
2. Implement custom tenancy logic
3. Add microservices
4. Scale to production

## 🚀 Deployment

### Quick Deploy Options

**Backend:**
- Laravel Forge
- DigitalOcean App Platform
- AWS Elastic Beanstalk

**Frontend:**
- Vercel (Recommended)
- Netlify
- AWS Amplify

**Database:**
- AWS RDS
- DigitalOcean Managed Database
- PlanetScale

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set up SSL certificates
- [ ] Configure wildcard DNS
- [ ] Set up backups
- [ ] Configure email service
- [ ] Set up monitoring
- [ ] Configure queue workers
- [ ] Set up CDN for assets

## 💡 Tips

1. **Start Small**: Create one tenant, add a few products, test thoroughly
2. **Use the Admin Panel**: Easier than API for initial setup
3. **Check Logs**: `backend/storage/logs/laravel.log` for backend errors
4. **Browser Console**: Check for frontend errors
5. **Test Isolation**: Create multiple tenants to verify data separation

## 🤝 Getting Help

- **Documentation**: Check all .md files in the project
- **API Testing**: Use `test-api.sh` script
- **Validation**: Follow VALIDATION.md checklist
- **Issues**: Check common issues in SETUP.md

## 📈 Next Steps

After setup:
1. ✅ Customize branding (logo, colors)
2. ✅ Add product categories
3. ✅ Import products (or create via admin)
4. ✅ Configure payment gateway
5. ✅ Set up email notifications
6. ✅ Test complete checkout flow
7. ✅ Deploy to production

## 🎉 Success!

You now have a fully functional multi-tenant e-commerce platform!

**What you can do:**
- Create unlimited stores
- Manage products and orders
- Process customer orders
- Scale to thousands of tenants

**Ready for production:**
- Complete data isolation
- Secure authentication
- RESTful API
- Modern frontend
- Scalable architecture

---

**Need more details?** Check out the other documentation files!

**Ready to customize?** Start with the frontend components in `frontend/src/components/`

**Want to add features?** Follow the development workflow in PROJECT_OVERVIEW.md
