# E-Commerce Application with Bkash Payment Gateway & Affiliate System

A comprehensive Laravel e-commerce application featuring affiliate marketing, Bkash payment integration, cart management, order processing, and profit/loss analytics.

## Features

### 1. **Affiliate System**

-   Users can create affiliate accounts with unique referral codes
-   Track referral clicks and conversions
-   Earn commission on referred sales
-   View earnings and withdrawal history in affiliate dashboard
-   Automatic commission calculation and tracking

### 2. **Bkash Payment Gateway Integration**

-   Sandbox environment for testing
-   Tokenized checkout integration
-   Payment creation, execution, and verification
-   Refund support
-   Transaction tracking and logging

### 3. **Smart Cart System**

-   Works for both guest and logged-in users
-   Session-based cart for guests
-   Automatic cart merge on login
-   Real-time stock validation
-   AJAX-based cart operations

### 4. **Order Management**

-   Complete order lifecycle (Pending → Processing → Completed)
-   Order cancellation
-   Product returns with approval workflow
-   Admin order management dashboard
-   User order tracking

### 5. **Profit/Loss Analytics**

-   Revenue tracking from completed orders
-   Profit calculation (selling price - cost price)
-   Loss tracking from returns and damages
-   Net profit/loss reporting
-   Product performance analytics
-   Monthly sales trends

### 6. **Admin Dashboard**

-   Sales statistics and reports
-   Order management
-   Product management (CRUD operations)
-   Return request management
-   Damage reporting and tracking
-   Profit/loss overview

### 7. **User Dashboard**

-   Order history and tracking
-   Return requests
-   Profile management
-   Affiliate earnings (if enrolled)

## Installation & Setup

### Prerequisites

-   PHP 8.1+
-   MySQL/MariaDB
-   Composer
-   Node.js & NPM

### Step 1: Clone and Install Dependencies

```bash
cd /opt/lampp/htdocs/Laravel/AffeComWithBkash

# Install PHP dependencies
composer install

# Install NPM dependencies
npm install
```

### Step 2: Configure Environment

The `.env` file has already been configured with Bkash sandbox settings. You need to update these values:

```env
# Database Configuration
DB_DATABASE=ecom_bkash
DB_USERNAME=root
DB_PASSWORD=

# Bkash Sandbox Credentials (Get from Bkash Merchant Portal)
BKASH_APP_KEY=your_actual_sandbox_app_key
BKASH_APP_SECRET=your_actual_sandbox_app_secret
BKASH_USERNAME=your_actual_sandbox_username
BKASH_PASSWORD=your_actual_sandbox_password

# Affiliate Commission Settings
AFFILIATE_COMMISSION_RATE=5
AFFILIATE_COMMISSION_TYPE=percentage
```

### Step 3: Get Bkash Sandbox Credentials

1. Go to [Bkash Merchant Portal](https://developer.bka.sh/)
2. Register as a merchant (sandbox)
3. Create an application
4. Get your credentials:
    - App Key
    - App Secret
    - Username
    - Password
5. Update the `.env` file with these credentials

### Step 4: Run Migrations

```bash
php artisan migrate
```

This will create all necessary tables:

-   categories
-   products
-   carts
-   affiliates
-   referrals
-   orders
-   order_items
-   payments
-   product_returns
-   damages
-   users (modified)

### Step 5: Seed Database (Optional)

Create a seeder for initial data:

```bash
php artisan db:seed
```

### Step 6: Build Assets

```bash
npm run dev
# or for production
npm run build
```

### Step 7: Start the Application

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Usage Guide

### For Users

#### 1. **Shopping**

-   Browse products at `/products`
-   Add products to cart (works without login)
-   When ready to checkout, login/register is required
-   Cart items are preserved after login

#### 2. **Checkout Process**

-   Go to `/checkout`
-   Enter shipping information
-   Choose payment method:
    -   **Bkash**: Redirects to Bkash payment page
    -   **Cash on Delivery**: Order placed directly

#### 3. **Affiliate Program**

-   Go to `/affiliate/dashboard`
-   Click "Create Affiliate Account"
-   Get your unique referral link
-   Share link to earn commissions
-   Track earnings and referrals

#### 4. **Order Management**

-   View orders in `/dashboard/orders`
-   Track order status
-   Request returns for completed orders
-   Cancel pending orders

### For Admin

#### 1. **Access Admin Panel**

-   Make your user an admin by updating the database:

```sql
UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
```

-   Access admin dashboard at `/admin`

#### 2. **Product Management**

-   Add products with cost price and selling price
-   Set stock quantities
-   Upload product images
-   Manage categories

#### 3. **Order Processing**

-   View all orders at `/admin/orders`
-   Update order status
-   Process returns
-   View order details

#### 4. **Analytics**

-   Dashboard shows:
    -   Total revenue
    -   Profit/Loss calculations
    -   Top-selling products
    -   Return statistics
    -   Damage reports

#### 5. **Damage Reporting**

-   Report damaged products at `/admin/damages`
-   System automatically:
    -   Deducts from stock
    -   Calculates loss
    -   Updates profit/loss analytics

## Architecture: Service-Controller Pattern

The application follows the **Service-Controller Pattern** where:

### Controllers

-   Handle HTTP requests/responses
-   Validate input data
-   Call appropriate service methods
-   Return views or JSON responses

### Services

-   Contain all business logic
-   Handle database operations
-   Process calculations
-   Manage transactions
-   Return data to controllers

### Service Classes

1. **CartService**: Cart operations, guest cart management
2. **OrderService**: Order creation, status updates, cancellation
3. **AffiliateService**: Referral tracking, commission calculation
4. **PaymentService (BkashService)**: Payment gateway integration
5. **ProductService**: Product CRUD, filtering, search
6. **ReturnService**: Return request management
7. **AnalyticsService**: Profit/loss calculations, reports

## API Endpoints

### Guest/User Routes

-   `GET /` - Home/Products listing
-   `GET /products/{slug}` - Product details
-   `POST /cart/add` - Add to cart (AJAX)
-   `GET /checkout` - Checkout page (auth required)
-   `POST /checkout/process` - Process order

### Payment Routes

-   `GET /payment/bkash/{order}` - Initialize Bkash payment
-   `GET /payment/bkash/callback` - Bkash callback

### Affiliate Routes

-   `GET /ref/{code}` - Track referral click
-   `GET /affiliate/dashboard` - Affiliate dashboard
-   `POST /affiliate/withdraw` - Withdrawal request

### Admin Routes

-   `GET /admin` - Dashboard
-   `/admin/products` - Product management (CRUD)
-   `/admin/orders` - Order management
-   `/admin/returns` - Return management
-   `/admin/damages` - Damage reporting

## Database Schema

### Key Tables

-   **products**: Store product information with cost_price for profit calculation
-   **carts**: Support both user_id and session_id for guest/auth users
-   **orders**: Track all order details including affiliate commission
-   **order_items**: Store price and cost_price at time of order
-   **affiliates**: Manage affiliate accounts and earnings
-   **referrals**: Track referred users and commissions
-   **payments**: Store payment gateway transactions
-   **product_returns**: Handle return requests
-   **damages**: Track damaged products for loss calculation

## Bkash Integration Flow

1. **Token Generation**: Get bearer token from Bkash
2. **Create Payment**: Initialize payment with order details
3. **User Payment**: Redirect user to Bkash payment page
4. **Callback**: Receive payment status
5. **Execute Payment**: Verify and complete payment
6. **Update Order**: Mark order as paid

## Commission System

### How it Works

1. User shares referral link (e.g., `/ref/ABC123XYZ`)
2. New user registers using that link
3. Referral is tracked in database
4. When referred user makes a purchase:
    - Commission is calculated based on order total
    - Commission is added to affiliate's pending earnings
5. When order is completed and paid:
    - Pending earnings become available for withdrawal

### Commission Configuration

In `.env`:

```env
AFFILIATE_COMMISSION_RATE=5
AFFILIATE_COMMISSION_TYPE=percentage  # or 'fixed'
```

## Profit/Loss Calculation

### Profit Sources

-   **Completed Orders**: (Selling Price - Cost Price) × Quantity
-   Minus affiliate commissions

### Loss Sources

-   **Returns**: Refund amounts
-   **Damages**: Cost price × damaged quantity

### Net Profit

```
Net Profit = Total Profit - Total Loss - Affiliate Commissions
```

## Security Features

-   Password hashing with bcrypt
-   CSRF protection on all forms
-   SQL injection prevention (Eloquent ORM)
-   Admin middleware for protected routes
-   Transaction management for data integrity

## Testing Bkash in Sandbox

### Test Credentials (Provided by Bkash)

After getting your sandbox account, Bkash provides test numbers and wallets for testing.

### Test Flow

1. Create an order
2. Choose Bkash payment
3. Use test Bkash wallet
4. Complete payment in sandbox
5. Order is marked as paid

## Troubleshooting

### Common Issues

1. **Bkash Token Error**

    - Check credentials in `.env`
    - Ensure URLs are correct for sandbox environment

2. **Cart Not Merging on Login**

    - Check session configuration in `config/session.php`
    - Ensure SESSION_DRIVER is set correctly

3. **Admin Access Denied**

    - Update user role to 'admin' in database
    - Clear application cache: `php artisan cache:clear`

4. **Migration Errors**
    - Ensure database exists and is accessible
    - Check database credentials in `.env`

## Future Enhancements

-   [ ] Email notifications for orders
-   [ ] SMS notifications via Twilio
-   [ ] Product reviews and ratings
-   [ ] Wishlist functionality
-   [ ] Multiple payment gateways
-   [ ] Advanced reporting with charts
-   [ ] Inventory alerts
-   [ ] Coupon/discount system

## Support

For issues or questions about:

-   **Bkash Integration**: Check [Bkash Developer Documentation](https://developer.bka.sh/)
-   **Laravel**: Visit [Laravel Documentation](https://laravel.com/docs)

## License

This project is proprietary software.

---

**Created by:** Your Name
**Last Updated:** November 8, 2025
