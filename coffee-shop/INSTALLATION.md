# 🚀 Coffee Shop E-Commerce - Installation Guide

## Prerequisites

Before you begin, ensure you have the following installed:

- ✅ PHP >= 8.1
- ✅ Composer
- ✅ Node.js >= 16.x
- ✅ NPM or Yarn
- ✅ MySQL >= 5.7
- ✅ Laragon/XAMPP (for local development)

---

## Step-by-Step Installation

### Step 1: Navigate to Project Directory

```bash
cd /vercel/sandbox/coffee-shop
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

**Expected Output**: Composer will download all Laravel dependencies.

### Step 3: Install Node Dependencies

```bash
npm install
```

**Expected Output**: NPM will install Tailwind CSS, Vite, and other frontend dependencies.

### Step 4: Environment Configuration

```bash
cp .env.example .env
```

Edit `.env` file with your configuration:

```env
APP_NAME="Coffee Shop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffee_shop
DB_USERNAME=root
DB_PASSWORD=

GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

**Expected Output**: `Application key set successfully.`

### Step 6: Create Database

Open MySQL and create the database:

```sql
CREATE DATABASE coffee_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or using command line:

```bash
mysql -u root -p -e "CREATE DATABASE coffee_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 7: Run Migrations

```bash
php artisan migrate
```

**Expected Output**: 
```
Migration table created successfully.
Migrating: 2024_01_01_000001_create_users_table
Migrated:  2024_01_01_000001_create_users_table
Migrating: 2024_01_01_000002_create_categories_table
Migrated:  2024_01_01_000002_create_categories_table
...
```

### Step 8: Seed Database

```bash
php artisan db:seed
```

**Expected Output**: 
```
Seeding: Database\Seeders\UserSeeder
Seeded:  Database\Seeders\UserSeeder
Seeding: Database\Seeders\CategorySeeder
Seeded:  Database\Seeders\CategorySeeder
...
```

### Step 9: Create Storage Link

```bash
php artisan storage:link
```

**Expected Output**: `The [public/storage] link has been connected to [storage/app/public].`

### Step 10: Build Frontend Assets

For production:
```bash
npm run build
```

For development (with hot reload):
```bash
npm run dev
```

**Expected Output**: Vite will compile CSS and JavaScript files.

### Step 11: Start Development Server

```bash
php artisan serve
```

**Expected Output**: 
```
Starting Laravel development server: http://127.0.0.1:8000
```

### Step 12: Access the Application

Open your browser and navigate to:

- **User Site**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/login

---

## Google OAuth Setup (Required for Login)

### 1. Go to Google Cloud Console

Visit: https://console.cloud.google.com/

### 2. Create a New Project

- Click "Select a project" → "New Project"
- Name: "Coffee Shop"
- Click "Create"

### 3. Enable Google+ API

- Go to "APIs & Services" → "Library"
- Search for "Google+ API"
- Click "Enable"

### 4. Create OAuth 2.0 Credentials

- Go to "APIs & Services" → "Credentials"
- Click "Create Credentials" → "OAuth client ID"
- Application type: "Web application"
- Name: "Coffee Shop Web"
- Authorized redirect URIs: `http://localhost:8000/auth/google/callback`
- Click "Create"

### 5. Copy Credentials to .env

Copy the Client ID and Client Secret to your `.env` file:

```env
GOOGLE_CLIENT_ID=your-actual-client-id-here
GOOGLE_CLIENT_SECRET=your-actual-client-secret-here
```

### 6. Restart Server

```bash
# Stop the server (Ctrl+C)
# Start again
php artisan serve
```

---

## Default Login Credentials

### Admin Panel
- **URL**: http://localhost:8000/admin/login
- **Email**: admin@coffeeshop.com
- **Password**: admin123

### Regular Users
Use Google OAuth to login as a regular user.

---

## Verification Checklist

After installation, verify the following:

- [ ] Landing page loads at http://localhost:8000
- [ ] "Login with Google" button is visible
- [ ] Admin login works at http://localhost:8000/admin/login
- [ ] Admin dashboard displays statistics
- [ ] Products are visible in admin panel
- [ ] Categories are seeded (Coffee, Non-Coffee, Food)
- [ ] Promos are visible
- [ ] Orders are seeded with dummy data

---

## Troubleshooting

### Issue: "Class not found" errors

**Solution**:
```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
php artisan cache:clear
```

### Issue: "Permission denied" on storage

**Solution**:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Issue: CSS not loading

**Solution**:
```bash
npm run build
php artisan config:clear
```

### Issue: Database connection error

**Solution**:
- Check MySQL is running
- Verify database credentials in `.env`
- Ensure database `coffee_shop` exists

### Issue: Google OAuth not working

**Solution**:
- Verify Google OAuth credentials in `.env`
- Check redirect URI matches in Google Console
- Ensure Google+ API is enabled

### Issue: "419 Page Expired" on forms

**Solution**:
- Clear browser cache
- Check `@csrf` token is present in forms
- Run `php artisan config:clear`

---

## File Permissions (Linux/Mac)

```bash
sudo chown -R $USER:www-data storage
sudo chown -R $USER:www-data bootstrap/cache
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

## Database Structure Verification

Check if all tables are created:

```bash
php artisan migrate:status
```

**Expected Output**:
```
+------+------------------------------------------------+-------+
| Ran? | Migration                                      | Batch |
+------+------------------------------------------------+-------+
| Yes  | 2024_01_01_000001_create_users_table          | 1     |
| Yes  | 2024_01_01_000002_create_categories_table     | 1     |
| Yes  | 2024_01_01_000003_create_products_table       | 1     |
| Yes  | 2024_01_01_000004_create_promos_table         | 1     |
| Yes  | 2024_01_01_000005_create_orders_table         | 1     |
| Yes  | 2024_01_01_000006_create_order_items_table    | 1     |
| Yes  | 2024_01_01_000007_create_reviews_table        | 1     |
| Yes  | 2024_01_01_000008_create_carts_table          | 1     |
+------+------------------------------------------------+-------+
```

---

## Seeded Data Verification

Check if data is seeded correctly:

```bash
# Check users
php artisan tinker
>>> \App\Models\User::count()
=> 11  # 1 admin + 10 users

# Check products
>>> \App\Models\Product::count()
=> 15  # 5 per category

# Check categories
>>> \App\Models\Category::count()
=> 3   # Coffee, Non-Coffee, Food

# Exit tinker
>>> exit
```

---

## Quick Test Commands

```bash
# Test routes
php artisan route:list

# Test database connection
php artisan migrate:status

# Clear all caches
php artisan optimize:clear

# View logs
tail -f storage/logs/laravel.log
```

---

## Production Deployment

For production deployment:

1. Set environment to production:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize application:
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

3. Set proper permissions:
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

4. Configure web server (Apache/Nginx)

---

## Support & Documentation

- **README.md** - Project overview
- **SETUP_GUIDE.md** - Detailed setup guide
- **PROJECT_SUMMARY.md** - Feature completion summary
- **Laravel Docs**: https://laravel.com/docs
- **Tailwind CSS**: https://tailwindcss.com/docs

---

## Next Steps

After successful installation:

1. ✅ Test Google OAuth login
2. ✅ Browse products as a user
3. ✅ Add items to cart
4. ✅ Complete a test order
5. ✅ Login to admin panel
6. ✅ Manage products and orders
7. ✅ Leave a review on completed order

---

**Installation Complete! Enjoy your Coffee Shop E-Commerce Application! ☕**
