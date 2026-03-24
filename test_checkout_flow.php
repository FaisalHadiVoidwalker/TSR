<?php
// Test checkout process with sample data
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

echo "=== Simulating Checkout Process ===\n\n";

// Create test cart data
$cartItems = [
  [
    'id' => 1,
    'nama' => 'Teng-Teng Original',
    'harga' => 25000,
    'qty' => 2,
  ],
  [
    'id' => 2,
    'nama' => 'Jagung Manis',
    'harga' => 30000,
    'qty' => 1,
  ]
];

// Simulate OrderController::process logic
$subtotal = array_sum(array_map(fn($item) => $item['qty'] * $item['harga'], $cartItems));
$ongkir = 5000; // regular shipping
$total = $subtotal + $ongkir;

echo "Cart Items: " . count($cartItems) . "\n";
echo "Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n";
echo "Ongkir: Rp " . number_format($ongkir, 0, ',', '.') . "\n";
echo "Total: Rp " . number_format($total, 0, ',', '.') . "\n\n";

try {
  // Create order (simulating DB transaction)
  $order = Order::create([
    'nama' => 'Test Pelanggan ' . now()->timestamp,
    'wa' => '6282320303346',
    'alamat' => 'Jl. Test No. 123, Desa Test',
    'metode_kirim' => 'Reguler',
    'subtotal' => $subtotal,
    'ongkir' => $ongkir,
    'total' => $total,
    'status' => 'Menunggu Konfirmasi',
    'catatan' => 'Test dari script',
  ]);

  // Create order items
  foreach ($cartItems as $item) {
    $order->items()->create([
      'product_id' => $item['id'],
      'nama_produk' => $item['nama'],
      'qty' => $item['qty'],
      'harga' => $item['harga'],
    ]);
  }

  $order->load('items');

  echo "✅ Order Created!\n";
  echo "   ID: {$order->id}\n";
  echo "   Nama: {$order->nama}\n";
  echo "   Total: Rp " . number_format($order->total, 0, ',', '.') . "\n";
  echo "   Items: {$order->items->count()}\n\n";

  // Test orderPayload format (what gets passed to view)
  $orderPayload = [
    'id' => $order->id,
    'nama' => $order->nama,
    'wa' => $order->wa,
    'alamat' => $order->alamat,
    'total' => (int) $order->total,
    'catatan' => $order->catatan,
    'items' => $order->items->map(fn($item) => [
      'qty' => (int) $item->qty,
      'nama' => $item->nama_produk,
    ])->values()->all(),
  ];

  echo "✅ Order Payload for View:\n";
  echo json_encode($orderPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

  // Verify WhatsApp button data
  $whatsappText = "Halo Admin Teng-Teng Karomah,\n\n";
  $whatsappText .= "Saya ingin konfirmasi pesanan:\n\n";
  $whatsappText .= "ID: {$orderPayload['id']}\n";
  $whatsappText .= "Nama: {$orderPayload['nama']}\n";
  $whatsappText .= "No WA: {$orderPayload['wa']}\n\n";
  $whatsappText .= "Alamat:\n{$orderPayload['alamat']}\n\n";
  $whatsappText .= "Pesanan:\n";
  foreach ($orderPayload['items'] as $item) {
    $whatsappText .= "- {$item['qty']}x {$item['nama']}\n";
  }
  $whatsappText .= "\nTotal: Rp " . number_format($orderPayload['total'], 0, ',', '.') . "\n";

  echo "✅ WhatsApp Message Preview:\n";
  echo $whatsappText . "\n";
  echo "WhatsApp Link:\n";
  echo "https://wa.me/6282320303346?text=" . urlencode($whatsappText) . "\n";
} catch (Exception $e) {
  echo "❌ Error: " . $e->getMessage() . "\n";
  echo $e->getTraceAsString();
}
