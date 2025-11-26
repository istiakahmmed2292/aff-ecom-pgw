<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Affiliate;
use App\Models\Referral;
use App\Models\ProductReturn;
use App\Models\Damage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '01700000000',
            'address' => 'Dhaka, Bangladesh',
            'email_verified_at' => now(),
        ]);
        $users = [];
        $users[] = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '01711111111',
            'address' => '123 Main Street, Dhaka',
            'email_verified_at' => now(),
        ]);

        $users[] = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '01722222222',
            'address' => '456 Park Avenue, Chittagong',
            'email_verified_at' => now(),
        ]);

        $users[] = User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '01733333333',
            'address' => '789 Lake Road, Sylhet',
            'email_verified_at' => now(),
        ]);

        $users[] = User::create([
            'name' => 'Alice Brown',
            'email' => 'alice@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '01744444444',
            'address' => '321 Hill View, Rajshahi',
            'email_verified_at' => now(),
        ]);

        $categories = [];
        $categoriesData = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Electronic devices and gadgets', 'is_active' => true, 'order' => 1],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Men and women clothing', 'is_active' => true, 'order' => 2],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Books and magazines', 'is_active' => true, 'order' => 3],
            ['name' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'description' => 'Home appliances and kitchen items', 'is_active' => true, 'order' => 4],
            ['name' => 'Sports & Outdoor', 'slug' => 'sports-outdoor', 'description' => 'Sports equipment and outdoor gear', 'is_active' => true, 'order' => 5],
            ['name' => 'Beauty & Health', 'slug' => 'beauty-health', 'description' => 'Beauty products and health items', 'is_active' => true, 'order' => 6],
        ];

        foreach ($categoriesData as $categoryData) {
            $categories[] = Category::create($categoryData);
        }
        $products = [];
        $productsData = [
            // Electronics
            [
                'name' => 'Wireless Bluetooth Headphones',
                'slug' => 'wireless-bluetooth-headphones',
                'description' => 'High-quality wireless headphones with noise cancellation, 30-hour battery life, and premium sound quality. Perfect for music lovers and professionals.',
                'short_description' => 'Premium wireless headphones with noise cancellation',
                'price' => 3500.00,
                'cost_price' => 2000.00,
                'stock_quantity' => 50,
                'sku' => 'ELEC-001',
                'category_id' => 1,
                'is_active' => true,
                'is_featured' => true,
                'views' => 145,
            ],
            [
                'name' => 'Smart Watch Pro',
                'slug' => 'smart-watch-pro',
                'description' => 'Feature-rich smartwatch with fitness tracking, heart rate monitor, GPS, and 7-day battery life. Compatible with iOS and Android.',
                'short_description' => 'Advanced fitness smartwatch',
                'price' => 15000.00,
                'cost_price' => 10000.00,
                'sale_price' => 13500.00,
                'stock_quantity' => 30,
                'sku' => 'ELEC-002',
                'category_id' => 1,
                'is_active' => true,
                'is_featured' => true,
                'views' => 234,
            ],
            [
                'name' => 'USB-C Fast Charger',
                'slug' => 'usb-c-fast-charger',
                'description' => '65W USB-C fast charger with multiple ports. Supports fast charging for smartphones, tablets, and laptops.',
                'short_description' => '65W multi-port fast charger',
                'price' => 1200.00,
                'cost_price' => 700.00,
                'stock_quantity' => 100,
                'sku' => 'ELEC-003',
                'category_id' => 1,
                'is_active' => true,
                'is_featured' => false,
                'views' => 89,
            ],
            [
                'name' => 'Wireless Mouse',
                'slug' => 'wireless-mouse',
                'description' => 'Ergonomic wireless mouse with 2400 DPI, 6 buttons, and long battery life. Perfect for work and gaming.',
                'short_description' => 'Ergonomic wireless mouse',
                'price' => 800.00,
                'cost_price' => 450.00,
                'stock_quantity' => 75,
                'sku' => 'ELEC-004',
                'category_id' => 1,
                'is_active' => true,
                'is_featured' => false,
                'views' => 56,
            ],

            // Clothing
            [
                'name' => 'Cotton T-Shirt',
                'slug' => 'cotton-t-shirt',
                'description' => '100% pure cotton t-shirt with comfortable fit. Available in multiple colors and sizes.',
                'short_description' => 'Premium cotton t-shirt',
                'price' => 650.00,
                'cost_price' => 350.00,
                'sale_price' => 550.00,
                'stock_quantity' => 200,
                'sku' => 'CLTH-001',
                'category_id' => 2,
                'is_active' => true,
                'is_featured' => true,
                'views' => 178,
            ],
            [
                'name' => 'Denim Jeans',
                'slug' => 'denim-jeans',
                'description' => 'Classic fit denim jeans with premium quality fabric. Comfortable for daily wear.',
                'short_description' => 'Classic fit denim jeans',
                'price' => 2500.00,
                'cost_price' => 1500.00,
                'stock_quantity' => 120,
                'sku' => 'CLTH-002',
                'category_id' => 2,
                'is_active' => true,
                'is_featured' => false,
                'views' => 112,
            ],
            [
                'name' => 'Winter Jacket',
                'slug' => 'winter-jacket',
                'description' => 'Warm winter jacket with hood and multiple pockets. Water-resistant and windproof.',
                'short_description' => 'Warm winter jacket',
                'price' => 4500.00,
                'cost_price' => 2800.00,
                'stock_quantity' => 45,
                'sku' => 'CLTH-003',
                'category_id' => 2,
                'is_active' => true,
                'is_featured' => true,
                'views' => 203,
            ],

            // Books
            [
                'name' => 'The Complete Programming Guide',
                'slug' => 'complete-programming-guide',
                'description' => 'Comprehensive guide to programming covering multiple languages and best practices.',
                'short_description' => 'Programming guide book',
                'price' => 1200.00,
                'cost_price' => 600.00,
                'stock_quantity' => 80,
                'sku' => 'BOOK-001',
                'category_id' => 3,
                'is_active' => true,
                'is_featured' => false,
                'views' => 67,
            ],
            [
                'name' => 'Business Strategy Book',
                'slug' => 'business-strategy-book',
                'description' => 'Learn modern business strategies and management techniques from industry experts.',
                'short_description' => 'Business management book',
                'price' => 950.00,
                'cost_price' => 500.00,
                'stock_quantity' => 60,
                'sku' => 'BOOK-002',
                'category_id' => 3,
                'is_active' => true,
                'is_featured' => false,
                'views' => 43,
            ],

            // Home & Kitchen
            [
                'name' => 'Electric Kettle',
                'slug' => 'electric-kettle',
                'description' => '1.7L electric kettle with auto shut-off and boil-dry protection. Fast boiling.',
                'short_description' => '1.7L electric kettle',
                'price' => 1800.00,
                'cost_price' => 1100.00,
                'stock_quantity' => 55,
                'sku' => 'HOME-001',
                'category_id' => 4,
                'is_active' => true,
                'is_featured' => true,
                'views' => 98,
            ],
            [
                'name' => 'Non-Stick Cookware Set',
                'slug' => 'non-stick-cookware-set',
                'description' => '7-piece non-stick cookware set with glass lids. Includes pots and pans.',
                'short_description' => '7-piece cookware set',
                'price' => 5500.00,
                'cost_price' => 3500.00,
                'sale_price' => 4900.00,
                'stock_quantity' => 35,
                'sku' => 'HOME-002',
                'category_id' => 4,
                'is_active' => true,
                'is_featured' => true,
                'views' => 156,
            ],
            [
                'name' => 'Blender',
                'slug' => 'blender',
                'description' => '500W blender with multiple speed settings and stainless steel blades.',
                'short_description' => 'Powerful blender',
                'price' => 3200.00,
                'cost_price' => 2000.00,
                'stock_quantity' => 8,
                'sku' => 'HOME-003',
                'category_id' => 4,
                'is_active' => true,
                'is_featured' => false,
                'views' => 71,
            ],

            // Sports & Outdoor
            [
                'name' => 'Yoga Mat',
                'slug' => 'yoga-mat',
                'description' => 'Non-slip yoga mat with carrying strap. Perfect for yoga and exercise.',
                'short_description' => 'Non-slip yoga mat',
                'price' => 1500.00,
                'cost_price' => 800.00,
                'stock_quantity' => 90,
                'sku' => 'SPRT-001',
                'category_id' => 5,
                'is_active' => true,
                'is_featured' => false,
                'views' => 82,
            ],
            [
                'name' => 'Running Shoes',
                'slug' => 'running-shoes',
                'description' => 'Lightweight running shoes with cushioned sole and breathable mesh.',
                'short_description' => 'Lightweight running shoes',
                'price' => 3800.00,
                'cost_price' => 2200.00,
                'stock_quantity' => 65,
                'sku' => 'SPRT-002',
                'category_id' => 5,
                'is_active' => true,
                'is_featured' => true,
                'views' => 134,
            ],

            // Beauty & Health
            [
                'name' => 'Facial Cleanser',
                'slug' => 'facial-cleanser',
                'description' => 'Gentle facial cleanser for all skin types. Removes dirt and oil.',
                'short_description' => 'Gentle facial cleanser',
                'price' => 850.00,
                'cost_price' => 450.00,
                'stock_quantity' => 120,
                'sku' => 'BEAU-001',
                'category_id' => 6,
                'is_active' => true,
                'is_featured' => false,
                'views' => 93,
            ],
            [
                'name' => 'Vitamin C Serum',
                'slug' => 'vitamin-c-serum',
                'description' => 'Anti-aging vitamin C serum for bright and healthy skin.',
                'short_description' => 'Anti-aging serum',
                'price' => 2200.00,
                'cost_price' => 1300.00,
                'sale_price' => 1900.00,
                'stock_quantity' => 75,
                'sku' => 'BEAU-002',
                'category_id' => 6,
                'is_active' => true,
                'is_featured' => true,
                'views' => 167,
            ],
        ];

        foreach ($productsData as $productData) {
            $products[] = Product::create($productData);
        }
        $affiliates = [];
        
        // Make first two users affiliates
        $affiliate1 = Affiliate::create([
            'user_id' => $users[0]->id,
            'referral_code' => 'JOHN2024',
            'total_earnings' => 0,
            'pending_earnings' => 0,
            'withdrawn_earnings' => 0,
            'total_referrals' => 0,
            'total_clicks' => 15,
            'is_active' => true,
        ]);
        $affiliates[] = $affiliate1;

        $affiliate2 = Affiliate::create([
            'user_id' => $users[1]->id,
            'referral_code' => 'JANE2024',
            'total_earnings' => 0,
            'pending_earnings' => 0,
            'withdrawn_earnings' => 0,
            'total_referrals' => 0,
            'total_clicks' => 8,
            'is_active' => true,
        ]);
        $affiliates[] = $affiliate2;

        $referrals = [];
        
        // User 3 was referred by Affiliate 1
        $referrals[] = Referral::create([
            'affiliate_id' => $affiliate1->id,
            'referred_user_id' => $users[2]->id,
            'commission_earned' => 0,
            'status' => 'approved',
        ]);

        // User 4 was referred by Affiliate 2
        $referrals[] = Referral::create([
            'affiliate_id' => $affiliate2->id,
            'referred_user_id' => $users[3]->id,
            'commission_earned' => 0,
            'status' => 'approved',
        ]);

        $carts = [];
        
        // User 4 has items in cart
        $carts[] = Cart::create([
            'user_id' => $users[3]->id,
            'product_id' => $products[0]->id,
            'quantity' => 1,
            'price' => $products[0]->price, // Wireless Headphones - 3500
        ]);

        $carts[] = Cart::create([
            'user_id' => $users[3]->id,
            'product_id' => $products[4]->id,
            'quantity' => 2,
            'price' => $products[4]->sale_price ?? $products[4]->price, // Cotton T-Shirt - 550 (sale price)
        ]);

        // Guest cart (no user_id, has session_id)
        $carts[] = Cart::create([
            'session_id' => 'guest_' . Str::random(32),
            'product_id' => $products[9]->id,
            'quantity' => 1,
            'price' => $products[9]->price, // Electric Kettle - 1800
        ]);

        $orders = [];
        
        // Order 1 - Completed order by User 1 (no affiliate)
        $order1 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0001',
            'user_id' => $users[0]->id,
            'subtotal' => 4050.00,
            'discount' => 0,
            'shipping_cost' => 0,
            'tax' => 0,
            'total' => 4050.00,
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'bkash',
            'shipping_name' => $users[0]->name,
            'shipping_email' => $users[0]->email,
            'shipping_phone' => $users[0]->phone,
            'shipping_address' => '123 Main Street',
            'shipping_city' => 'Dhaka',
            'shipping_zip' => '1000',
            'shipping_country' => 'Bangladesh',
            'notes' => 'Please deliver before 5 PM',
            'completed_at' => now()->subDays(8),
            'created_at' => now()->subDays(10),
            'updated_at' => now()->subDays(8),
        ]);
        $orders[] = $order1;

        // Order items for Order 1
        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $products[0]->id,
            'product_name' => $products[0]->name,
            'product_sku' => $products[0]->sku,
            'quantity' => 1,
            'price' => 3500.00,
            'cost_price' => $products[0]->cost_price,
            'subtotal' => 3500.00,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $products[4]->id,
            'product_name' => $products[4]->name,
            'product_sku' => $products[4]->sku,
            'quantity' => 1,
            'price' => 550.00, // Sale price
            'cost_price' => $products[4]->cost_price,
            'subtotal' => 550.00,
        ]);

        // Payment for Order 1
        Payment::create([
            'order_id' => $order1->id,
            'transaction_id' => 'TRX' . strtoupper(Str::random(16)),
            'payment_method' => 'bkash',
            'amount' => 4050.00,
            'status' => 'success',
            'bkash_transaction_id' => 'BKH' . time() . rand(1000, 9999),
            'paid_at' => now()->subDays(10),
        ]);

        // Order 2 - Order by User 3 (referred by Affiliate 1)
        $order2 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0002',
            'user_id' => $users[2]->id,
            'affiliate_id' => $affiliate1->id,
            'subtotal' => 13500.00,
            'discount' => 0,
            'shipping_cost' => 0,
            'tax' => 0,
            'total' => 13500.00,
            'affiliate_commission' => 675.00, // 5% of 13500
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'bkash',
            'shipping_name' => $users[2]->name,
            'shipping_email' => $users[2]->email,
            'shipping_phone' => $users[2]->phone,
            'shipping_address' => '789 Lake Road',
            'shipping_city' => 'Sylhet',
            'shipping_zip' => '3100',
            'shipping_country' => 'Bangladesh',
            'completed_at' => now()->subDays(5),
            'created_at' => now()->subDays(7),
            'updated_at' => now()->subDays(5),
        ]);
        $orders[] = $order2;

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $products[1]->id,
            'product_name' => $products[1]->name,
            'product_sku' => $products[1]->sku,
            'quantity' => 1,
            'price' => 13500.00, // Sale price
            'cost_price' => $products[1]->cost_price,
            'subtotal' => 13500.00,
        ]);

        Payment::create([
            'order_id' => $order2->id,
            'transaction_id' => 'TRX' . strtoupper(Str::random(16)),
            'payment_method' => 'bkash',
            'amount' => 13500.00,
            'status' => 'success',
            'bkash_transaction_id' => 'BKH' . time() . rand(1000, 9999),
            'paid_at' => now()->subDays(7),
        ]);

        // Update affiliate earnings
        $affiliate1->update([
            'total_earnings' => 675.00,
            'pending_earnings' => 0,
            'withdrawn_earnings' => 0,
            'total_referrals' => 1,
        ]);

        // Order 3 - Processing order by User 2
        $order3 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0003',
            'user_id' => $users[1]->id,
            'subtotal' => 7700.00,
            'discount' => 0,
            'shipping_cost' => 50,
            'tax' => 0,
            'total' => 7750.00,
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'bkash',
            'shipping_name' => $users[1]->name,
            'shipping_email' => $users[1]->email,
            'shipping_phone' => $users[1]->phone,
            'shipping_address' => '456 Park Avenue',
            'shipping_city' => 'Chittagong',
            'shipping_zip' => '4000',
            'shipping_country' => 'Bangladesh',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(2),
        ]);
        $orders[] = $order3;

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $products[6]->id,
            'product_name' => $products[6]->name,
            'product_sku' => $products[6]->sku,
            'quantity' => 1,
            'price' => 4500.00,
            'cost_price' => $products[6]->cost_price,
            'subtotal' => 4500.00,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $products[2]->id,
            'product_name' => $products[2]->name,
            'product_sku' => $products[2]->sku,
            'quantity' => 1,
            'price' => 1200.00,
            'cost_price' => $products[2]->cost_price,
            'subtotal' => 1200.00,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $products[15]->id,
            'product_name' => $products[15]->name,
            'product_sku' => $products[15]->sku,
            'quantity' => 1,
            'price' => 2000.00,
            'cost_price' => $products[15]->cost_price,
            'subtotal' => 2000.00,
        ]);

        Payment::create([
            'order_id' => $order3->id,
            'transaction_id' => 'TRX' . strtoupper(Str::random(16)),
            'payment_method' => 'bkash',
            'amount' => 7750.00,
            'status' => 'success',
            'bkash_transaction_id' => 'BKH' . time() . rand(1000, 9999),
            'paid_at' => now()->subDays(3),
        ]);

        // Order 4 - Pending order by User 4 (referred by Affiliate 2)
        $order4 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0004',
            'user_id' => $users[3]->id,
            'affiliate_id' => $affiliate2->id,
            'subtotal' => 3800.00,
            'discount' => 0,
            'shipping_cost' => 50,
            'tax' => 0,
            'total' => 3850.00,
            'affiliate_commission' => 190.00, // 5% of 3800
            'status' => 'pending',
            'payment_status' => 'paid',
            'payment_method' => 'bkash',
            'shipping_name' => $users[3]->name,
            'shipping_email' => $users[3]->email,
            'shipping_phone' => $users[3]->phone,
            'shipping_address' => '321 Hill View',
            'shipping_city' => 'Rajshahi',
            'shipping_zip' => '6000',
            'shipping_country' => 'Bangladesh',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);
        $orders[] = $order4;

        OrderItem::create([
            'order_id' => $order4->id,
            'product_id' => $products[13]->id,
            'product_name' => $products[13]->name,
            'product_sku' => $products[13]->sku,
            'quantity' => 1,
            'price' => 3800.00,
            'cost_price' => $products[13]->cost_price,
            'subtotal' => 3800.00,
        ]);

        Payment::create([
            'order_id' => $order4->id,
            'transaction_id' => 'TRX' . strtoupper(Str::random(16)),
            'payment_method' => 'bkash',
            'amount' => 3850.00,
            'status' => 'success',
            'bkash_transaction_id' => 'BKH' . time() . rand(1000, 9999),
            'paid_at' => now()->subDays(1),
        ]);

        // Order 5 - Cancelled order
        $order5 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0005',
            'user_id' => $users[0]->id,
            'subtotal' => 1500.00,
            'discount' => 0,
            'shipping_cost' => 50,
            'tax' => 0,
            'total' => 1550.00,
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'payment_method' => 'bkash',
            'shipping_name' => $users[0]->name,
            'shipping_email' => $users[0]->email,
            'shipping_phone' => $users[0]->phone,
            'shipping_address' => '123 Main Street',
            'shipping_city' => 'Dhaka',
            'shipping_zip' => '1000',
            'shipping_country' => 'Bangladesh',
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(4),
        ]);
        $orders[] = $order5;

        OrderItem::create([
            'order_id' => $order5->id,
            'product_id' => $products[12]->id,
            'product_name' => $products[12]->name,
            'product_sku' => $products[12]->sku,
            'quantity' => 1,
            'price' => 1500.00,
            'cost_price' => $products[12]->cost_price,
            'subtotal' => 1500.00,
        ]);

        Payment::create([
            'order_id' => $order5->id,
            'transaction_id' => 'TRX' . strtoupper(Str::random(16)),
            'payment_method' => 'bkash',
            'amount' => 1550.00,
            'status' => 'refunded',
            'bkash_transaction_id' => 'BKH' . time() . rand(1000, 9999),
            'paid_at' => now()->subDays(5),
        ]);

        $returns = [];
        
        // Return for Order 1
        $orderItem1 = OrderItem::where('order_id', $order1->id)->first();
        $returns[] = ProductReturn::create([
            'order_id' => $order1->id,
            'order_item_id' => $orderItem1->id,
            'user_id' => $users[0]->id,
            'quantity' => 1,
            'reason' => 'Product not as described',
            'status' => 'approved',
            'refund_amount' => 3500.00,
            'admin_notes' => 'Refund processed',
            'approved_at' => now()->subDays(7),
            'created_at' => now()->subDays(8),
        ]);

        // Pending return for Order 2
        $orderItem2 = OrderItem::where('order_id', $order2->id)->first();
        $returns[] = ProductReturn::create([
            'order_id' => $order2->id,
            'order_item_id' => $orderItem2->id,
            'user_id' => $users[2]->id,
            'quantity' => 1,
            'reason' => 'Defective product',
            'status' => 'pending',
            'refund_amount' => 13500.00,
            'created_at' => now()->subDays(2),
        ]);

        $damages = [];
        
        $damages[] = Damage::create([
            'product_id' => $products[11]->id,
            'quantity' => 2,
            'reason' => 'Shipping damage',
            'description' => 'Boxes were damaged during transportation',
            'loss_amount' => 6400.00, // 2 x 3200
            'damage_date' => now()->subDays(6)->toDateString(),
            'reported_by' => $admin->id,
        ]);

        $damages[] = Damage::create([
            'product_id' => $products[5]->id,
            'quantity' => 1,
            'reason' => 'Manufacturing defect',
            'description' => 'Faulty zipper found during quality check',
            'loss_amount' => 2500.00,
            'damage_date' => now()->subDays(3)->toDateString(),
            'reported_by' => $admin->id,
        ]);

        echo "🔐 LOGIN CREDENTIALS:\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "   Admin:\n";
        echo "   • Email: admin@example.com\n";
        echo "   • Password: password\n\n";
        echo "   Test Users:\n";
        echo "   • john@example.com / password (Affiliate)\n";
        echo "   • jane@example.com / password (Affiliate)\n";
        echo "   • bob@example.com / password (Referred by John)\n";
        echo "   • alice@example.com / password (Referred by Jane)\n\n";

        echo "📈 ORDER STATUSES:\n";
        echo "   • Completed: 2 orders\n";
        echo "   • Processing: 1 order\n";
        echo "   • Pending: 1 order\n";
        echo "   • Cancelled: 1 order\n\n";

        echo "💰 AFFILIATE EARNINGS:\n";
        echo "   • John: ৳675.00 total earnings (1 completed order)\n";
        echo "   • Jane: ৳0.00 (1 pending order - commission not yet earned)\n\n";
        
        echo "🔗 REFERRAL INFO:\n";
        echo "   • John's code: JOHN2024 (15 clicks, 1 referral)\n";
        echo "   • Jane's code: JANE2024 (8 clicks, 1 referral)\n\n";

        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "🚀 You can now start testing the application!\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}
