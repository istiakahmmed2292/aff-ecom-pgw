# Quick Setup Guide

## Immediate Next Steps

### 1. Update Bkash Credentials

Edit `.env` file and replace with your actual Bkash sandbox credentials:

```bash
# Get these from https://developer.bka.sh/
BKASH_APP_KEY=your_sandbox_app_key_here
BKASH_APP_SECRET=your_sandbox_app_secret_here
BKASH_USERNAME=your_sandbox_username_here
BKASH_PASSWORD=your_sandbox_password_here
```

### 2. Create Database

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE ecom_bkash;
exit;
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Create Admin User

```bash
php artisan tinker

# Then run:
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@example.com';
$user->password = Hash::make('password');
$user->role = 'admin';
$user->save();
```

### 5. Create Sample Data (Optional)

Create a seeder or manually add:

-   Categories
-   Products (with cost_price for profit calculation)

### 6. Test the Application

#### As Customer:

1. Visit `/products`
2. Add items to cart
3. Register/Login
4. Checkout
5. Choose Bkash payment
6. Test payment in sandbox

#### As Affiliate:

1. Login
2. Go to `/affiliate/dashboard`
3. Create affiliate account
4. Get referral link
5. Share link

#### As Admin:

1. Login with admin account
2. Visit `/admin`
3. Manage products, orders, returns
4. View analytics

## File Structure Created

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   ├── RegisterController.php
│   │   │   └── LogoutController.php
│   │   ├── Admin/
│   │   │   ├── AdminDashboardController.php
│   │   │   ├── AdminOrderController.php
│   │   │   ├── AdminProductController.php
│   │   │   └── AdminDamageController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── PaymentController.php
│   │   ├── UserDashboardController.php
│   │   └── AffiliateController.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── Category.php
│   ├── Product.php
│   ├── Cart.php
│   ├── Order.php
│   ├── OrderItem.php
│   ├── Affiliate.php
│   ├── Referral.php
│   ├── Payment.php
│   ├── ProductReturn.php
│   ├── Damage.php
│   └── User.php (updated)
└── Services/
    ├── CartService.php
    ├── OrderService.php
    ├── AffiliateService.php
    ├── BkashService.php
    ├── ProductService.php
    ├── ReturnService.php
    └── AnalyticsService.php

database/migrations/
├── 2024_01_01_000001_create_categories_table.php
├── 2024_01_01_000002_create_products_table.php
├── 2024_01_01_000003_create_carts_table.php
├── 2024_01_01_000004_create_affiliates_table.php
├── 2024_01_01_000005_create_referrals_table.php
├── 2024_01_01_000006_create_orders_table.php
├── 2024_01_01_000007_create_order_items_table.php
├── 2024_01_01_000008_create_payments_table.php
├── 2024_01_01_000009_create_product_returns_table.php
├── 2024_01_01_000010_create_damages_table.php
└── 2024_01_01_000011_add_role_to_users_table.php

routes/
├── web.php (updated)
└── auth.php (new)
```

## Key Features Implemented

✅ **Migrations**: All database tables with proper relationships
✅ **Models**: Complete with relationships and helper methods
✅ **Services**: Business logic separated from controllers
✅ **Controllers**: Follow service-controller pattern
✅ **Bkash Integration**: Sandbox ready with full payment flow
✅ **Cart System**: Works for guest and logged-in users
✅ **Affiliate System**: Referral tracking and commission
✅ **Order Management**: Complete lifecycle with returns
✅ **Profit/Loss Analytics**: Comprehensive reporting
✅ **Admin Dashboard**: Full admin controls
✅ **User Dashboard**: Order tracking and profile
✅ **Authentication**: Login, register, logout with cart merge

## Next: Create Views

You need to create blade templates for:

1. **Layouts**: `resources/views/layouts/app.blade.php`
2. **Auth**: login.blade.php, register.blade.php
3. **Products**: index.blade.php, show.blade.php
4. **Cart**: index.blade.php
5. **Checkout**: index.blade.php, success.blade.php
6. **User Dashboard**: dashboard.blade.php, orders.blade.php, etc.
7. **Admin Dashboard**: dashboard.blade.php, products/, orders/, etc.
8. **Affiliate**: dashboard.blade.php

Or you can use a frontend framework like:

-   Laravel Breeze (simple)
-   Laravel Livewire
-   Vue.js/React with Inertia

## Testing Checklist

-   [ ] Database migrations run successfully
-   [ ] Can register new user
-   [ ] Can add products to cart as guest
-   [ ] Cart merges after login
-   [ ] Can place order with COD
-   [ ] Can create affiliate account
-   [ ] Referral tracking works
-   [ ] Bkash payment initializes
-   [ ] Admin can manage products
-   [ ] Admin can process orders
-   [ ] Profit/loss calculations accurate
-   [ ] Return requests work

## Common Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Check routes
php artisan route:list

# Create admin
php artisan tinker

# Run queue (for background jobs)
php artisan queue:work
```

## Need Help?

Refer to `ECOMMERCE_README.md` for detailed documentation.
