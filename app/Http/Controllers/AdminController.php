<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $today = now()->startOfDay();

        return view('admin.dashboard', [
            'pageTitle' => 'Admin Dashboard',
            'stats' => [
                'total_products' => Product::count(),
                'today_orders' => Order::where('created_at', '>=', $today)->count(),
                'estimated_revenue' => (int) Order::sum('total'),
            ],
            'recentOrders' => Order::latest()->take(5)->get(),
            'lowStockProducts' => Product::query()
                ->where('stock', '<=', 5)
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function products(): View
    {
        return view('admin.products', [
            'pageTitle' => 'Kelola Produk',
            'products' => Product::latest()->get(),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        Product::create([
            'name' => $validated['name'],
            'slug' => $this->buildUniqueSlug($validated['name']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_po' => $validated['status'] === 'pre_order' || $validated['stock'] < 1,
            'image' => $this->storeImage($request),
        ]);

        return back()->with('admin_success', 'Produk baru berhasil ditambahkan.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $newImage = $this->storeImage($request);

        if ($newImage) {
            $this->deleteManagedImage($product->image);
            $product->image = $newImage;
        }

        $product->fill([
            'name' => $validated['name'],
            'slug' => $this->buildUniqueSlug($validated['name'], $product),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'is_po' => $validated['status'] === 'pre_order' || $validated['stock'] < 1,
        ])->save();

        return back()->with('admin_success', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $this->deleteManagedImage($product->image);
        $product->delete();

        return back()->with('admin_success', 'Produk berhasil dihapus.');
    }

    public function updateStatus(Product $product, Request $request): JsonResponse|RedirectResponse
    {
        $message = null;

        if ($product->stock < 1) {
            $product->is_po = true;
            $message = 'Stok habis, status otomatis tetap Pre-Order.';
        } else {
            $product->is_po = !$product->is_po;
            $message = $product->is_po
                ? 'Status produk diubah ke Pre-Order.'
                : 'Status produk diubah ke Ready.';
        }

        $product->save();

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $product->status_key,
                'label' => $product->status_label,
                'message' => $message,
                'stock' => $product->stock,
            ]);
        }

        return back()->with('admin_success', $message);
    }

    public function orders(): View
    {
        return view('admin.orders', [
            'pageTitle' => 'Pesanan Masuk',
            'orders' => Order::with('items')->latest()->get(),
        ]);
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:ready,pre_order'],
            'foto' => [$product ? 'nullable' : 'required', 'image', 'max:4096'],
        ]);
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('foto')) {
            return null;
        }

        $file = $request->file('foto');
        $filename = 'admin-product-' . now()->format('YmdHis') . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('img'), $filename);

        return $filename;
    }

    private function deleteManagedImage(?string $image): void
    {
        if (!$image || !str_starts_with($image, 'admin-product-')) {
            return;
        }

        $imagePath = public_path('img/' . $image);

        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
    }

    private function buildUniqueSlug(string $name, ?Product $product = null): string
    {
        $baseSlug = Str::slug($name) ?: 'produk-karomah';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::query()
                ->when($product, fn($query) => $query->whereKeyNot($product->getKey()))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
