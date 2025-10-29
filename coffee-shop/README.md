# ☕ Coffee Shop E-Commerce

A full-stack e-commerce web application for a coffee shop built with Laravel 10, Blade Templates, and Tailwind CSS.

## 🚀 Features

### Guest Features
- Beautiful landing page with hero section
- Promo slider (auto-slide every 4 seconds)
- Best seller products showcase
- Category quick links
- Google OAuth authentication

### User Features
- **Home/Dashboard**
  - Welcome message with user avatar
  - Order type toggle (Take Away / Dine In)
  - Product grid with filters
  - Search functionality
  - Category sidebar filter
  
- **Product Details**
  - Large product images
  - Rating and reviews display
  - Quantity selector
  - Add to cart functionality
  
- **Shopping Cart**
  - Cart items management
  - Quantity update (AJAX)
  - Real-time cart counter
  - Order summary
  
- **Checkout**
  - Customer information form
  - Table number selection (Dine In)
  - Address input (Take Away)
  - Multiple payment methods (Bank Transfer & E-Wallet)
  - Terms & conditions checkbox
  
- **Orders**
  - Order success page with payment instructions
  - Order history with status tracking
  - Order details view
  - Reorder functionality
  
- **Reviews**
  - Leave reviews for completed orders
  - Star rating system (1-5 stars)
  - Comment validation (min 10 characters)
  - One review per product per order
  
- **Profile**
  - View and edit profile information
  - Update phone and address
  - View order history

### Admin Features
- **Dashboard**
  - Today's orders count
  - Today's revenue
  - Pending orders count
  - Low stock products alert
  - Recent orders table
  
- **Product Management**
  - CRUD operations for products
  - Image upload
  - Stock management
  - Best seller toggle
  - Category assignment
  
- **Category Management**
  - CRUD operations for categories
  - Icon support
  - Product count display
  
- **Promo Management**
  - CRUD operations for promos
  - Discount percentage
  - Valid until date picker
  - Active/inactive toggle
  
- **Order Management**
  - View all orders
  - Filter by status
  - Update payment status
  - Update order status
  - Order details view
  
- **Review Management**
  - View all reviews
  - Delete inappropriate reviews

## 🛠️ Tech Stack

- **Backend**: Laravel 10
- **Frontend**: Blade Templates, Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Socialite (Google OAuth)
- **Asset Bundling**: Vite

## 📋 Requirements

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL
- Laragon/XAMPP (for local development)

## 🔧 Installation

1. **Clone the repository**
   ```bash
   cd coffee-shop
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Configure database**
   
   Edit `.env` file:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=coffee_shop
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Configure Google OAuth**
   
   - Go to [Google Cloud Console](https://console.cloud.google.com/)
   - Create a new project
   - Enable Google+ API
   - Create OAuth 2.0 credentials
   - Add authorized redirect URI: `http://localhost:8000/auth/google/callback`
   
   Edit `.env` file:
   ```
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

8. **Run migrations**
   ```bash
   php artisan migrate
   ```

9. **Seed database**
   ```bash
   php artisan db:seed
   ```

10. **Create storage link**
    ```bash
    php artisan storage:link
    ```

11. **Build assets**
    ```bash
    npm run build
    ```
    
    Or for development:
    ```bash
    npm run dev
    ```

12. **Start the server**
    ```bash
    php artisan serve
    ```

13. **Access the application**
    - User Site: http://localhost:8000
    - Admin Panel: http://localhost:8000/admin/login

## 👤 Default Credentials

### Admin
- Email: admin@coffeeshop.com
- Password: admin123

### Test Users
10 dummy users are seeded with Google OAuth credentials.

## 📊 Database Structure

### Tables
1. **users** - User accounts (customers & admin)
2. **categories** - Product categories
3. **products** - Coffee shop products
4. **promos** - Promotional offers
5. **orders** - Customer orders
6. **order_items** - Order line items
7. **reviews** - Product reviews
8. **carts** - Shopping cart items

## 🎨 Design Features

- **Responsive Design**: Mobile-first approach
- **Custom Color Scheme**: Coffee-themed colors
- **Smooth Animations**: Transitions and hover effects
- **Toast Notifications**: Success/error messages
- **Loading Spinners**: Async operation indicators
- **Star Rating System**: Interactive 5-star rating
- **Image Lazy Loading**: Optimized performance
- **Back to Top Button**: Better UX for long pages

## 🔐 Security Features

- CSRF protection
- Password hashing
- SQL injection prevention
- XSS protection
- Authentication middleware
- Admin role verification

## 📱 Responsive Breakpoints

- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🚦 Order Flow

1. User browses products
2. Selects order type (Take Away / Dine In)
3. Adds products to cart
4. Proceeds to checkout
5. Fills customer information
6. Selects payment method
7. Places order
8. Receives order confirmation
9. Admin processes order
10. User can leave review after completion

## 📝 Payment Methods

### Bank Transfer
- BCA: 1234567890
- Mandiri: 0987654321
- BNI: 5555666677

### E-Wallet
- GoPay
- OVO
- Dana
- ShopeePay

## 🎯 Order Statuses

### Payment Status
- Pending
- Paid
- Failed

### Order Status
- Processing
- Ready
- Completed
- Cancelled

## 📦 Seeded Data

- 1 Admin user
- 10 Regular users
- 3 Categories
- 15 Products (5 per category, 3 bestsellers)
- 5 Promos (3 active, 2 expired)
- 20 Orders (various statuses)
- 30+ Reviews

## 🔄 API Endpoints (AJAX)

- `POST /cart/add` - Add item to cart
- `POST /cart/update` - Update cart quantity
- `POST /cart/remove` - Remove item from cart
- `GET /cart/count` - Get cart item count
- `POST /set-order-type` - Set order type (takeaway/dinein)

## 🐛 Troubleshooting

### Issue: Google OAuth not working
**Solution**: Make sure you've configured Google OAuth credentials correctly in `.env` and added the correct redirect URI in Google Cloud Console.

### Issue: Images not displaying
**Solution**: Run `php artisan storage:link` to create symbolic link.

### Issue: CSS not loading
**Solution**: Run `npm run build` or `npm run dev` to compile assets.

### Issue: Database connection error
**Solution**: Check your `.env` database credentials and ensure MySQL is running.

## 📄 License

This project is open-sourced software licensed under the MIT license.

## 👨‍💻 Developer

Built with ❤️ for Coffee Lovers

## 🙏 Acknowledgments

- Laravel Framework
- Tailwind CSS
- Google OAuth
- Unsplash (for placeholder images)

---

**Note**: This is a demonstration project. For production use, please implement additional security measures, proper error handling, and testing.
