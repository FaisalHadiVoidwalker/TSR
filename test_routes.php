<?php
// Test success route access
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\Route;

// Get routes
$routes = Route::getRoutes();

echo "=== Checking Routes ===\n\n";

$requiredRoutes = ['success', 'order.process', 'katalog'];
foreach ($requiredRoutes as $routeName) {
  try {
    $route = $routes->getByName($routeName);
    echo "✅ Route '$routeName' exists\n";
    echo "   - Method: " . implode(', ', $route->methods) . "\n";
    echo "   - Path: {$route->uri}\n";
  } catch (Exception $e) {
    echo "❌ Route '$routeName' NOT FOUND\n";
  }
}

echo "\n=== Order Data Check ===\n";
$orders = Order::with('items')->latest()->limit(3)->get();
echo "Recent orders count: {$orders->count()}\n";
foreach ($orders as $order) {
  echo "  - ID: {$order->id}, Nama: {$order->nama}, Total: Rp " . number_format($order->total, 0, ',', '.') . "\n";
}
