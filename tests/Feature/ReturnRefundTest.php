<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\User;
use App\Services\ReturnService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Fakes\FakeBkashService;
use Tests\TestCase;

class ReturnRefundTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::factory()->create();
    }

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Cat',
            'slug' => 'cat',
            'description' => 'd',
            'is_active' => true,
        ]);
    }

    private function createProduct(Category $cat): Product
    {
        return Product::create([
            'name' => 'Prod',
            'slug' => 'prod-'.Str::random(6),
            'price' => 500,
            'cost_price' => 300,
            'stock_quantity' => 10,
            'sku' => 'SKU-'.Str::random(6),
            'category_id' => $cat->id,
            'is_active' => true,
        ]);
    }

    private function createOrder(User $user, $total = 1000, $method = 'bkash', $status = 'completed', $paymentStatus = 'paid'): Order
    {
        return Order::create([
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'user_id' => $user->id,
            'subtotal' => $total,
            'tax' => 0,
            'shipping_cost' => 0,
            'discount' => 0,
            'affiliate_commission' => 0,
            'total' => $total,
            'status' => $status,
            'payment_status' => $paymentStatus,
            'payment_method' => $method,
            'shipping_name' => $user->name,
            'shipping_email' => $user->email,
            'shipping_phone' => '0123456789',
            'shipping_address' => 'addr',
            'shipping_city' => 'city',
            'shipping_state' => 'state',
            'shipping_zip' => '1234',
            'shipping_country' => 'Bangladesh',
        ]);
    }

    private function createOrderItem(Order $order, Product $product, $qty = 2, $price = 500): OrderItem
    {
        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'quantity' => $qty,
            'price' => $price,
            'cost_price' => 300,
            'subtotal' => $qty * $price,
        ]);
    }

    public function test_bkash_approval_refunds_and_completes()
    {
        $user = $this->createUser();
        $category = $this->createCategory();
        $product = $this->createProduct($category);
        $order = $this->createOrder($user, 1000, 'bkash', 'completed', 'paid');
        $item = $this->createOrderItem($order, $product, 2, 500);

        Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'BKASH-123',
            'payment_method' => 'bkash',
            'amount' => 1000,
            'status' => 'success',
            'payment_details' => json_encode(['ok' => true]),
            'bkash_payment_id' => 'PID-123',
            'bkash_transaction_id' => 'TRX-123',
            'paid_at' => now(),
        ]);

        $return = ProductReturn::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => $user->id,
            'reason' => 'Damaged',
            'status' => 'pending',
            'quantity' => 1,
            'refund_amount' => 500,
        ]);

        // Bind fake bkash
        $this->app->instance(\App\Services\BkashService::class, new FakeBkashService());

        $service = $this->app->make(ReturnService::class);
        $service->updateReturnStatus($return->id, 'approved', 'ok');

        $return->refresh();
        $product->refresh();

        $this->assertEquals('completed', $return->status);
        $this->assertNotNull($return->approved_at);
        $this->assertNotNull($return->completed_at);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status' => 'refunded',
            'amount' => 500.00,
            'payment_method' => 'bkash',
        ]);
        $this->assertEquals(11, $product->stock_quantity);
    }

    public function test_cod_completion_creates_refund_payment_and_updates_order_when_fully_refunded()
    {
        $user = $this->createUser();
        $category = $this->createCategory();
        $product = $this->createProduct($category);
        $order = $this->createOrder($user, 300, 'cod', 'completed', 'paid');
        $item = $this->createOrderItem($order, $product, 1, 300);

        $return = ProductReturn::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'user_id' => $user->id,
            'reason' => 'Wrong item',
            'status' => 'pending',
            'quantity' => 1,
            'refund_amount' => 300,
        ]);

        $service = $this->app->make(ReturnService::class);
        $service->updateReturnStatus($return->id, 'completed', 'cod refund');

        $return->refresh();
        $order->refresh();

        $this->assertEquals('completed', $return->status);
        $this->assertNotNull($return->completed_at);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'status' => 'refunded',
            'amount' => 300.00,
        ]);
        $this->assertEquals('refunded', $order->payment_status);
        $this->assertEquals('refunded', $order->status);
    }
}
