# 🚀 Coffee Shop E-Commerce - Complete Setup Guide

## 📁 Project Structure

```
coffee-shop/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin panel controllers
│   │   │   ├── Auth/           # Authentication controllers
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── GuestController.php
│   │   │   ├── HomeController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ProductController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── PromoController.php
│   │   │   └── ReviewController.php
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php
│   │   │   └── UserMiddleware.php
│   │   └── Kernel.php
│   ├── Models/
│   │   ├── Cart.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Product.php
│   │   ├── Promo.php
│   │   ├── Review.php
│   │   └── User.php
│   └── Providers/
├── bootstrap/
├── config/
│   ├── app.php
│   └── services.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_categories_table.php
│   │   ├── 2024_01_01_000003_create_products_table.php
│   │   ├── 2024_01_01_000004_create_promos_table.php
│   │   ├── 2024_01_01_000005_create_orders_table.php
│   │   ├── 2024_01_01_000006_create_order_items_table.php
│   │   ├── 2024_01_01_000007_create_reviews_table.php
│   │   └── 2024_01_01_000008_create_carts_table.php
│   └── seeders/
│       ├── CategorySeeder.php
│       ├── DatabaseSeeder.php
│       ├── OrderSeeder.php
│       ├── ProductSeeder.php
│       ├── PromoSeeder.php
│       ├── ReviewSeeder.php
│       └── UserSeeder.php
├── public/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── index.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── orders/
│       │   └── products/
│       ├── auth/
│       │   └── admin-login.blade.php
│       ├── guest/
│       │   └── landing.blade.php
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   └── app.blade.php
│       ├── partials/
│       │   ├── footer.blade.php
│       │   └── navbar.blade.php
│       └── user/
│           ├── cart.blade.php
│           ├── checkout.blade.php
│           ├── home.blade.php
│           ├── leave-review.blade.php
│           ├── my-orders.blade.php
│           ├── order-detail.blade.php
│           ├── order-success.blade.php
│           ├── product-detail.blade.php
│           ├── profile.blade.php
│           └── promos.blade.php
├── routes/
│   └── web.php
├── storage/
├── .env.example
├── .gitignore
├── composer.json
├── package.json
├── postcss.config.js
├── README.md
├── tailwind.config.js
└── vite.config.js
```

## 🎯 Features Implemented

### ✅ Guest Features
- [x] Landing page with hero section
- [x] Auto-sliding promo carousel (4 seconds)
- [x] Best seller products showcase
- [x] Category quick links
- [x] Google OAuth login button

### ✅ User Features
- [x] Home dashboard with welcome message
- [x] Order type toggle (Take Away / Dine In)
- [x] Product grid with filters and search
- [x] Product detail page with reviews
- [x] Shopping cart with AJAX updates
- [x] Real-time cart counter
- [x] Checkout with customer information
- [x] Multiple payment methods
- [x] Order success page with payment instructions
- [x] Order history and tracking
- [x] Review system (1-5 stars)
- [x] Profile management
- [x] Promo page

### ✅ Admin Features
- [x] Admin dashboard with statistics
- [x] Product CRUD operations
- [x] Category CRUD operations
- [x] Promo CRUD operations
- [x] Order management
- [x] Payment status updates
- [x] Order status updates
- [x] Review management

## 🗄️ Database Schema

### Tables Created (8 tables)
1. **users** - User accounts with Google OAuth support
2. **categories** - Product categories (Coffee, Non-Coffee, Food)
3. **products** - Coffee shop products with ratings
4. **promos** - Promotional offers with validity dates
5. **orders** - Customer orders with payment tracking
6. **order_items** - Order line items
7. **reviews** - Product reviews (1 per product per order)
8. **carts** - Persistent shopping cart

## 🔐 Authentication

### Google OAuth Setup
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add redirect URI: `http://localhost:8000/auth/google/callback`
6. Update `.env` with credentials

### Admin Login
- Email: admin@coffeeshop.com
- Password: admin123

## 📦 Seeded Data

- **1 Admin** user
- **10 Regular** users with Google OAuth
- **3 Categories** (Coffee, Non-Coffee, Food)
- **15 Products** (5 per category, 3 bestsellers)
- **5 Promos** (3 active, 2 expired)
- **20 Orders** (various statuses)
- **30+ Reviews** for products

## 🎨 Design Features

### Tailwind CSS Custom Theme
- Coffee color palette (50-900 shades)
- Custom components (buttons, badges, cards)
- Responsive breakpoints
- Smooth transitions and animations

### Interactive Elements
- Toast notifications
- Loading spinners
- Star rating system
- Back to top button
- Mobile hamburger menu
- Dropdown menus

## 🚀 Quick Start Commands

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
DB_DATABASE=coffee_shop
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and seeders
php artisan migrate
php artisan db:seed

# Create storage link
php artisan storage:link

# Build assets
npm run build

# Start server
php artisan serve
```

## 🌐 Routes Overview

### Guest Routes
- `GET /` - Landing page

### Auth Routes
- `GET /auth/google` - Google OAuth redirect
- `GET /auth/google/callback` - OAuth callback
- `POST /logout` - User logout

### User Routes (Authenticated)
- `GET /home` - User dashboard
- `GET /products/{id}` - Product details
- `GET /cart` - Shopping cart
- `POST /cart/add` - Add to cart (AJAX)
- `POST /cart/update` - Update quantity (AJAX)
- `POST /cart/remove` - Remove item (AJAX)
- `GET /checkout` - Checkout page
- `POST /checkout/process` - Process order
- `GET /order/success/{id}` - Order success
- `GET /orders/my` - Order history
- `GET /reviews/create/{orderId}` - Leave review
- `GET /promos` - Promo page
- `GET /profile` - User profile

### Admin Routes (Admin Only)
- `GET /admin/login` - Admin login
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/products` - Product management
- `GET /admin/categories` - Category management
- `GET /admin/promos` - Promo management
- `GET /admin/orders` - Order management
- `GET /admin/reviews` - Review management

## 💡 Key Features Explained

### Order Type System
Users can toggle between "Take Away" and "Dine In":
- **Take Away**: Requires delivery address
- **Dine In**: Requires table number (1-20)

### Payment Methods
**Bank Transfer:**
- BCA: 1234567890
- Mandiri: 0987654321
- BNI: 5555666677

**E-Wallet:**
- GoPay, OVO, Dana, ShopeePay

### Review System
- Only for completed orders
- 1-5 star rating
- Minimum 10 characters comment
- One review per product per order
- Automatically updates product rating

### Cart System
- Persistent in database (not session)
- Real-time counter updates
- Stock validation
- AJAX operations

## 🔧 Configuration Files

### Important Files to Configure
1. `.env` - Environment variables
2. `config/services.php` - Google OAuth credentials
3. `tailwind.config.js` - Custom theme colors
4. `vite.config.js` - Asset bundling

## 📱 Responsive Design

- **Mobile**: < 768px (Hamburger menu, stacked layout)
- **Tablet**: 768px - 1024px (2-column grid)
- **Desktop**: > 1024px (Full layout with sidebar)

## 🐛 Common Issues & Solutions

### Issue: Google OAuth not working
**Solution**: Check `.env` credentials and redirect URI in Google Console

### Issue: Images not displaying
**Solution**: Run `php artisan storage:link`

### Issue: CSS not loading
**Solution**: Run `npm run build` or `npm run dev`

### Issue: Database connection error
**Solution**: Check `.env` database credentials

### Issue: Permission denied on storage
**Solution**: `chmod -R 775 storage bootstrap/cache`

## 📊 Order Status Flow

```
Order Created (Processing)
    ↓
Payment Pending → Payment Paid
    ↓
Order Ready
    ↓
Order Completed → User Can Review
```

## 🎯 Testing Checklist

- [ ] Landing page loads correctly
- [ ] Google OAuth login works
- [ ] Products display with filters
- [ ] Add to cart functionality
- [ ] Cart counter updates
- [ ] Checkout process completes
- [ ] Order appears in history
- [ ] Admin can update order status
- [ ] Review submission works
- [ ] Profile update works

## 📝 Notes

- All placeholder images use placeholder services
- Default admin credentials are seeded
- Google OAuth requires internet connection
- Payment is simulated (no real payment gateway)
- Email notifications are not implemented (optional)

## 🚀 Deployment Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Configure production database
- [ ] Set up real Google OAuth credentials
- [ ] Configure mail server (optional)
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)

## 📞 Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Laravel Socialite: https://laravel.com/docs/socialite

---

**Built with ❤️ for Coffee Lovers**
