<?php
// Test manual order creation
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

echo "=== Manual Order Test ===\n\n";

// Test 1: Database Connection
try {
  DB::connection()->getPdo();
  echo "✅ Database Connected!\n";
} catch (Exception $e) {
  echo "❌ Database Connection Failed: " . $e->getMessage() . "\n";
  exit(1);
}

// Test 2: Create test order
try {
  $testOrder = Order::create([
    'nama' => 'Test User ' . now()->timestamp,
    'wa' => '08123456789',
    'alamat' => 'Jl. Test No. 123, Desa Test',
    'metode_kirim' => 'Reguler',
    'subtotal' => 50000,
    'ongkir' => 5000,
    'total' => 55000,
    'status' => 'Menunggu Konfirmasi',
    'catatan' => 'Test order dari script',
  ]);

  // Add test item
  $testOrder->items()->create([
    'product_id' => 1,
    'nama_produk' => 'Teng-Teng Test',
    'qty' => 2,
    'harga' => 25000,
  ]);

  echo "✅ Order Created Successfully!\n";
  echo "   - Order ID: {$testOrder->id}\n";
  echo "   - Total: Rp " . number_format($testOrder->total, 0, ',', '.') . "\n";
  echo "   - Items: {$testOrder->items->count()}\n\n";
} catch (Exception $e) {
  echo "❌ Order Creation Failed: " . $e->getMessage() . "\n";
  exit(1);
}

// Test 3: Verify order in database
$allOrders = Order::count();
echo "✅ Total Orders in Database: {$allOrders}\n";

echo "\n=== If you see this, system is working! ===\n";
