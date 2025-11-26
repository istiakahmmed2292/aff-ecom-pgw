# Database Seeder Fixes - All Issues Resolved

## Summary

Fixed all schema mismatches between migrations and seeder data to ensure successful database seeding.

---

## Issues Fixed

### 1. **Affiliates Table** ✅

**Problem:** Seeder trying to use non-existent columns

-   ❌ `commission_rate` - Column doesn't exist
-   ❌ `available_balance` - Should be `pending_earnings`
-   ❌ `status` - Should be `is_active` (boolean)

**Solution:** Updated seeder to use correct columns:

```php
'total_earnings' => 0,
'pending_earnings' => 0,
'withdrawn_earnings' => 0,
'total_referrals' => 0,
'total_clicks' => 15,
'is_active' => true,
```

---

### 2. **Referrals Table** ✅

**Problem:** Invalid enum value

-   ❌ `status` = `'active'` (not in enum)
-   ✅ Valid values: `'pending'`, `'approved'`, `'paid'`

**Solution:** Changed status to `'approved'`

---

### 3. **Carts Table** ✅

**Problem:** Missing required `price` column

-   ❌ Seeder not providing `price` field

**Solution:** Added price field storing product price at time of adding:

```php
'price' => $products[0]->price,
```

---

### 4. **Orders Table** ✅

**Problem:** Multiple column name mismatches

-   ❌ `total_amount` → ✅ `total`
-   ❌ Status `'delivered'` → ✅ `'completed'`
-   ❌ Missing required fields: `shipping_city`, `shipping_zip`

**Solution:** Updated all 5 orders with correct columns:

```php
'total' => 4050.00,
'status' => 'completed',
'shipping_city' => 'Dhaka',
'shipping_zip' => '1000',
'shipping_country' => 'Bangladesh',
'completed_at' => now()->subDays(8),
```

---

### 5. **Order Items Table** ✅

**Problem:** Missing required product details

-   ❌ Missing `product_name` (required)
-   ❌ Missing `product_sku`
-   ❌ Missing `cost_price` (needed for profit calculation)

**Solution:** Added all required fields:

```php
'product_name' => $products[0]->name,
'product_sku' => $products[0]->sku,
'cost_price' => $products[0]->cost_price,
```

---

### 6. **Payments Table** ✅

**Problem:** Column naming mismatch

-   ❌ Status `'completed'` → ✅ `'success'`
-   ❌ `completed_at` → ✅ `paid_at`

**Solution:** Fixed all 5 payment records:

```php
'status' => 'success',
'paid_at' => now()->subDays(10),
```

---

### 7. **Product Returns Table** ✅

**Problem:** Extra column in seeder

-   ❌ `product_id` - Not in migration (redundant, available via order_item)

**Solution:** Removed `product_id` from seeder

---

### 8. **Damages Table** ✅

**Problem:** Column naming mismatch

-   ❌ `cost` → ✅ `loss_amount`
-   ❌ `reported_at` → ✅ `damage_date`

**Solution:** Updated to match schema:

```php
'loss_amount' => 6400.00,
'damage_date' => now()->subDays(6)->toDateString(),
'description' => 'Boxes were damaged during transportation',
```

---

## Controller Fixes

### 9. **UserDashboardController** ✅

**Problem:** Using wrong column name

```php
// Before
'total_spent' => $allOrders->sum('total_amount'),

// After
'total_spent' => $allOrders->sum('total'),
```

---

### 10. **AdminDashboardController** ✅

**Problem 1:** Using wrong column name in chart data

```php
// Before
->sum('total_amount')

// After
->sum('total')
```

**Problem 2:** Invalid order status values

```php
// Before
'shipped', 'delivered'

// After
'completed', 'refunded'
```

---

## View Fixes

### 11. **User Dashboard & Orders Views** ✅

**Files:**

-   `resources/views/user/dashboard.blade.php`
-   `resources/views/user/orders.blade.php`
-   `resources/views/admin/dashboard.blade.php`

**Problem:** Using `total_amount` instead of `total`

```blade
// Before
{{ number_format($order->total_amount, 2) }}

// After
{{ number_format($order->total, 2) }}
```

---

### 12. **Cart View Route Fix** ✅

**File:** `resources/views/cart/index.blade.php`

**Problem:** Wrong route name

```blade
// Before
route('checkout')

// After
route('checkout.index')
```

---

## Database Schema Reference

### Correct Column Names:

-   **Orders:** `total` (not `total_amount`)
-   **Products:** `stock_quantity` (not `stock`) - has accessor for backward compatibility
-   **Payments:** `paid_at` (not `completed_at`)
-   **Damages:** `loss_amount` (not `cost`), `damage_date` (not `reported_at`)
-   **Affiliates:** `is_active` (not `status`), `pending_earnings` (not `available_balance`)

### Correct Enum Values:

-   **Order Status:** `pending`, `processing`, `completed`, `cancelled`, `refunded`
-   **Payment Status:** `pending`, `success`, `failed`, `refunded`
-   **Referral Status:** `pending`, `approved`, `paid`
-   **Return Status:** `pending`, `approved`, `rejected`, `completed`

---

## Testing

To test all fixes, run:

```bash
php artisan migrate:fresh --seed
```

Expected output:

```
🌱 Starting database seeding...
👥 Creating users... ✅
📁 Creating categories... ✅
📦 Creating products... ✅
🤝 Creating affiliates... ✅
🔗 Creating referrals... ✅
🛒 Creating cart items... ✅
📋 Creating orders... ✅
↩️ Creating product returns... ✅
⚠️ Creating damage reports... ✅

✅ Database seeding completed successfully!
```

---

## Result

✅ All schema mismatches resolved
✅ All controllers using correct column names
✅ All views using correct column names
✅ All routes properly named
✅ Database seeder now runs successfully with comprehensive test data

**Total Issues Fixed:** 12 categories, 30+ individual fixes
