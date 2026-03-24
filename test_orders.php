<?php
// Quick test to check orders in database
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();

use App\Models\Order;

echo "=== Orders Database Check ===\n";
$totalOrders = Order::count();
echo "Total Orders: " . $totalOrders . "\n\n";

if ($totalOrders > 0) {
  $recentOrders = Order::with('items')->latest()->limit(3)->get();
  echo "Recent Orders:\n";
  foreach ($recentOrders as $order) {
    echo "ID: {$order->id}, Nama: {$order->nama}, Total: Rp " . number_format($order->total, 0, ',', '.') . ", Items: {$order->items->count()}\n";
  }
} else {
  echo "No orders found in database.\n";
}
