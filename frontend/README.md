# Multi-Tenant E-Commerce Frontend (Next.js)

A modern, responsive e-commerce storefront and admin dashboard built with Next.js 14, React, TypeScript, and Tailwind CSS.

## Features

- **Storefront**: Product browsing, cart, checkout
- **Admin Dashboard**: Product, category, order, and customer management
- **Authentication**: Customer and admin login/registration
- **Shopping Cart**: Persistent cart with Zustand
- **Responsive Design**: Mobile-first design with Tailwind CSS
- **Multi-Tenant Support**: Automatic tenant detection from hostname

## Tech Stack

- **Framework**: Next.js 14 (App Router)
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **State Management**: Zustand
- **HTTP Client**: Axios
- **Form Handling**: React Hook Form

## Installation

1. **Install Dependencies**
```bash
npm install
# or
yarn install
# or
pnpm install
```

2. **Environment Configuration**
```bash
cp .env.local.example .env.local
```

Edit `.env.local`:
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_CENTRAL_API_URL=http://localhost:8000/api/central
```

3. **Run Development Server**
```bash
npm run dev
# or
yarn dev
# or
pnpm dev
```

Open [http://localhost:3000](http://localhost:3000) in your browser.

## Project Structure

```
src/
├── app/                    # Next.js App Router pages
│   ├── admin/             # Admin dashboard pages
│   ├── products/          # Product pages
│   ├── cart/              # Shopping cart
│   ├── login/             # Authentication pages
│   └── register/
├── components/            # Reusable components
│   ├── Header.tsx
│   └── ProductCard.tsx
├── lib/                   # Utilities and API client
│   └── api.ts
├── store/                 # Zustand stores
│   ├── authStore.ts
│   └── cartStore.ts
└── types/                 # TypeScript types
    └── index.ts
```

## Pages

### Storefront
- `/` - Homepage with featured products
- `/products` - Product listing with filters
- `/products/[id]` - Product detail page
- `/cart` - Shopping cart
- `/checkout` - Checkout process
- `/login` - Customer login
- `/register` - Customer registration

### Admin Dashboard
- `/admin` - Dashboard overview
- `/admin/products` - Product management
- `/admin/categories` - Category management
- `/admin/orders` - Order management
- `/admin/customers` - Customer management

## API Integration

The frontend communicates with the Laravel backend API. All API calls are handled through the `api.ts` client:

```typescript
import { api } from '@/lib/api';

// Get products
const products = await api.getProducts();

// Create order
const order = await api.createOrder(orderData);
```

## State Management

### Cart Store (Zustand)
```typescript
import { useCartStore } from '@/store/cartStore';

const { items, addItem, removeItem, getTotal } = useCartStore();
```

### Auth Store (Zustand)
```typescript
import { useAuthStore } from '@/store/authStore';

const { user, isAuthenticated, setAuth, logout } = useAuthStore();
```

## Styling

The project uses Tailwind CSS for styling. Custom styles can be added in:
- `src/app/globals.css` - Global styles
- `tailwind.config.ts` - Tailwind configuration

## Building for Production

```bash
npm run build
npm start
```

## Multi-Tenant Configuration

The frontend automatically detects the tenant from the hostname:
- `store1.example.com` → Tenant: store1
- `store2.example.com` → Tenant: store2

The API client includes the hostname in requests, allowing the backend to identify the tenant.

## Features Overview

### Shopping Cart
- Add/remove products
- Update quantities
- Persistent storage (localStorage)
- Real-time total calculation

### Authentication
- Customer registration and login
- Admin login
- Token-based authentication (Laravel Sanctum)
- Protected routes

### Product Browsing
- Category filtering
- Search functionality
- Product details with images
- Stock availability

### Admin Dashboard
- Product CRUD operations
- Category management
- Order tracking
- Customer management

## Development Tips

1. **Hot Reload**: Changes are automatically reflected in the browser
2. **TypeScript**: Use proper types for better development experience
3. **API Errors**: Check browser console for API error details
4. **State Persistence**: Cart and auth state persist across page reloads

## License

MIT License
