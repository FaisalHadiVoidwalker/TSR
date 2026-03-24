<?php


namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    // Fungsi untuk Halaman Utama / Katalog (Frame 1)
    public function index()
    {
        return view('katalog');
    }

    public function process(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_lengkap' => ['required', 'string', 'max:255'],
                'nomor_whatsapp' => ['required', 'string', 'max:30'],
                'alamat_lengkap' => ['required', 'string', 'max:255'],
                'desa_kecamatan' => ['required', 'string', 'max:255'],
                'catatan_pesanan' => ['nullable', 'string', 'max:1000'],
                'shipping_method' => ['required', 'in:regular,kolektif'],
                'cart_payload' => ['required', 'string'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation errors for debugging
            Log::error('Checkout validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->except('_token'),
            ]);
            throw $e;
        }

        // Parse and validate cart payload
        $cartPayload = json_decode($validated['cart_payload'], true);
        if (!is_array($cartPayload)) {
            Log::error('Cart payload decode failed', [
                'payload' => $validated['cart_payload'],
                'json_error' => json_last_error_msg(),
            ]);
            return back()
                ->withErrors(['cart_payload' => 'Format cart tidak valid atau kosong. Pastikan ada produk di keranjang.'])
                ->withInput();
        }

        $items = collect($cartPayload)
            ->filter(fn($item) => is_array($item))
            ->map(function (array $item) {
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $harga = max(0, (int) ($item['harga'] ?? $item['price'] ?? 0));

                return [
                    'product_id' => isset($item['id']) && is_numeric($item['id']) ? (int) $item['id'] : null,
                    'nama_produk' => trim((string) ($item['nama'] ?? $item['name'] ?? 'Produk Karomah')),
                    'qty' => $qty,
                    'harga' => $harga,
                ];
            })
            ->filter(fn(array $item) => filled($item['nama_produk']) && $item['qty'] > 0)
            ->values();

        if ($items->isEmpty()) {
            Log::warning('Order items empty after filtering', [
                'raw_cart_count' => count($cartPayload),
            ]);
            return back()
                ->withErrors(['cart_payload' => 'Keranjang kosong atau tidak ada produk valid. Tambahkan produk terlebih dahulu.'])
                ->withInput();
        }

        $subtotal = $items->sum(fn(array $item) => $item['qty'] * $item['harga']);
        $ongkir = $validated['shipping_method'] === 'kolektif' ? 0 : 5000;
        $total = $subtotal + $ongkir;

        $order = DB::transaction(function () use ($validated, $items, $subtotal, $ongkir, $total) {
            $order = Order::create([
                'nama' => $validated['nama_lengkap'],
                'wa' => $validated['nomor_whatsapp'],
                'alamat' => $validated['alamat_lengkap'] . ', ' . $validated['desa_kecamatan'],
                'metode_kirim' => $validated['shipping_method'] === 'kolektif'
                    ? 'Kolektif Desa'
                    : 'Reguler',
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'total' => $total,
                'status' => 'Menunggu Konfirmasi',
                'catatan' => $validated['catatan_pesanan'] ?? null,
            ]);

            $order->items()->createMany($items->map(fn(array $item) => [
                'product_id' => $item['product_id'],
                'nama_produk' => $item['nama_produk'],
                'qty' => $item['qty'],
                'harga' => $item['harga'],
            ])->all());

            return $order->load('items');
        });

        $request->session()->put('success_order_id', $order->id);
        $request->session()->put('order', $this->orderPayload($order));

        return redirect()->route('success');
    }

    public function success(Request $request)
    {
        $orderId = $request->session()->get('success_order_id');
        $order = null;

        if ($orderId) {
            $savedOrder = Order::with('items')->find($orderId);
            $order = $savedOrder ? $this->orderPayload($savedOrder) : null;
        }

        if (!$order) {
            $order = $request->session()->get('order');
        }

        return view('success', [
            'order' => $order,
        ]);
    }

    // Halaman daftar katalog produk berbasis Blade.
    public function catalog(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = strtolower((string) $request->query('category', 'semua'));
        $categories = [
            'semua' => 'Semua',
            'teng-teng' => 'Teng-teng',
            'jagung' => 'Jagung',
            'paket-bal' => 'Paket Bal',
        ];

        if (!array_key_exists($selectedCategory, $categories)) {
            $selectedCategory = 'semua';
        }

        $filteredProducts = $this->catalogProducts()
            ->filter(function (array $product) use ($search, $selectedCategory) {
                $matchesSearch = $search === ''
                    || str_contains($product['search_text'], mb_strtolower($search));
                $matchesCategory = $selectedCategory === 'semua'
                    || $product['category'] === $selectedCategory;

                return $matchesSearch && $matchesCategory;
            })
            ->values();

        $products = $this->paginateProducts(
            $filteredProducts,
            8,
            $request->integer('page', 1),
            $request,
        );

        return view('products.index', [
            'pageTitle' => 'Katalog Produk Kami',
            'activePage' => 'katalog',
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    // Fungsi untuk Halaman Detail Produk (Frame 2)
    public function show($slug)
    {
        $products = $this->catalogProducts();
        $product = $products->firstWhere('slug', $slug);

        abort_if(!$product, 404);

        $relatedProducts = $products
            ->reject(fn(array $item) => $item['slug'] === $slug)
            ->sortByDesc(fn(array $item) => $item['category'] === $product['category'])
            ->take(4)
            ->values();

        return view('products.show', [
            'pageTitle' => $product['name'] . ' | Teng - Teng Karomah',
            'activePage' => 'katalog',
            'product' => $product,
            'galleryImages' => $this->galleryImages($product, $products),
            'relatedProducts' => $relatedProducts,
        ]);
    }

    private function catalogProducts(): Collection
    {
        $databaseProducts = Product::query()
            ->latest()
            ->get()
            ->map(fn(Product $product) => $this->normalizeProduct([
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => $product->price,
                'image' => $product->image,
                'stock' => $product->stock,
                'is_po' => $product->is_po,
            ]));

        $fallbackProducts = collect($this->fallbackProducts())
            ->map(fn(array $product) => $this->normalizeProduct($product));

        if ($databaseProducts->isEmpty()) {
            return $fallbackProducts;
        }

        $missingFallbackProducts = $fallbackProducts
            ->reject(fn(array $fallbackProduct) => $databaseProducts->contains(
                fn(array $databaseProduct) => $databaseProduct['slug'] === $fallbackProduct['slug']
            ));

        return $databaseProducts
            ->concat($missingFallbackProducts)
            ->values();
    }

    private function normalizeProduct(array $product): array
    {
        $category = $product['category'] ?? $this->detectCategory($product['name'] ?? '');
        $isPreOrder = (bool) ($product['is_po'] ?? false) || (int) ($product['stock'] ?? 0) < 1;
        $image = $product['image'] ?? 'hero-product.png';

        return [
            'id' => $product['id'] ?? $product['slug'],
            'name' => $product['name'],
            'slug' => $product['slug'],
            'description' => $product['description']
                ?? 'Camilan tradisional dengan rasa khas Karomah dan kemasan yang praktis.',
            'price' => (int) $product['price'],
            'image' => str_starts_with($image, '/') ? $image : '/img/' . $image,
            'category' => $category,
            'status' => $isPreOrder ? 'pre-order' : 'ready',
            'status_label' => $isPreOrder ? 'Pre-Order' : 'Ready',
            'search_text' => mb_strtolower(implode(' ', [
                $product['name'],
                $product['description'] ?? '',
                $category,
            ])),
        ];
    }

    private function galleryImages(array $product, Collection $products): array
    {
        $images = collect([
            $product['image'],
            ...$products
                ->where('category', $product['category'])
                ->pluck('image')
                ->all(),
            ...$products->pluck('image')->all(),
        ])
            ->filter()
            ->unique()
            ->take(3)
            ->values()
            ->all();

        return count($images) > 2 ? $images : array_pad($images, 3, $product['image']);
    }

    private function detectCategory(string $name): string
    {
        $normalizedName = mb_strtolower($name);

        if (str_contains($normalizedName, 'jagung')) {
            return 'jagung';
        }

        if (str_contains($normalizedName, 'bal')) {
            return 'paket-bal';
        }

        return 'teng-teng';
    }

    private function paginateProducts(
        Collection $products,
        int $perPage,
        int $page,
        Request $request,
    ): LengthAwarePaginator {
        $paginator = new LengthAwarePaginator(
            $products->forPage($page, $perPage)->values(),
            $products->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ],
        );

        return $paginator->appends($request->except('page'));
    }

    private function orderPayload(Order $order): array
    {
        return [
            'id' => $order->id,
            'nama' => $order->nama,
            'wa' => $order->wa,
            'alamat' => $order->alamat,
            'total' => $order->total,
            'catatan' => $order->catatan,
            'items' => $order->items->map(fn($item) => [
                'qty' => (int) $item->qty,
                'nama' => $item->nama_produk,
            ])->all(),
        ];
    }

    private function fallbackProducts(): array
    {
        return [
            [
                'name' => 'Teng-Teng Kacang Original PCS',
                'slug' => 'teng-teng-original-pcs',
                'description' => 'Ukuran praktis dengan tekstur renyah manis untuk camilan harian.',
                'price' => 1000,
                'image' => 'tengteng-ori-pcs.jpg',
                'stock' => 200,
                'is_po' => false,
                'category' => 'teng-teng',
            ],
            [
                'name' => 'Teng-Teng Kacang Original Bal 1kg 50 Pcs',
                'slug' => 'teng-teng-original-bal',
                'description' => 'Pilihan ekonomis untuk oleh-oleh, acara keluarga, dan stok toko.',
                'price' => 40000,
                'image' => 'Teng-Teng Bal (2).jpg',
                'stock' => 50,
                'is_po' => false,
                'category' => 'paket-bal',
            ],
            [
                'name' => 'Brondong Jagung Manis Setengah Bal 1kg',
                'slug' => 'brondong-jagung-manis-ori',
                'description' => 'Jagung manis gurih yang ringan dan cocok untuk teman santai.',
                'price' => 35000,
                'image' => 'Brondong(1).jpg',
                'stock' => 22,
                'is_po' => false,
                'category' => 'jagung',
            ],
            [
                'name' => 'Paket Favorit Karomah',
                'slug' => 'paket-bal-karomah-spesial',
                'description' => 'Paket campuran favorit untuk hampers dan kebutuhan acara.',
                'price' => 52000,
                'image' => 'hero-product.png',
                'stock' => 0,
                'is_po' => true,
                'category' => 'paket-bal',
            ],
            [
                'name' => 'Teng-Teng Wijen Karomah',
                'slug' => 'teng-teng-wijen-karomah',
                'description' => 'Varian wijen dengan aroma khas dan rasa manis yang seimbang.',
                'price' => 15000,
                'image' => 'tengteng-ori-pcs.jpg',
                'stock' => 74,
                'is_po' => false,
                'category' => 'teng-teng',
            ],
            [
                'name' => 'Brondong Jagung Karamel Mini',
                'slug' => 'brondong-jagung-karamel-mini',
                'description' => 'Kemasan mungil dengan rasa manis legit dan tekstur renyah.',
                'price' => 12000,
                'image' => 'Brondong.jpg',
                'stock' => 18,
                'is_po' => false,
                'category' => 'jagung',
            ],
            [
                'name' => 'Teng-Teng Kacang Premium',
                'slug' => 'teng-teng-kacang-premium',
                'description' => 'Menggunakan kacang pilihan dengan potongan lebih padat dan elegan.',
                'price' => 22000,
                'image' => 'tengteng-ori-bal.jpg',
                'stock' => 12,
                'is_po' => false,
                'category' => 'teng-teng',
            ],
            [
                'name' => 'Paket Bal Lebaran Karomah',
                'slug' => 'paket-bal-lebaran-karomah',
                'description' => 'Pilihan paket besar untuk momen spesial dan bingkisan keluarga.',
                'price' => 65000,
                'image' => 'hero-product.png',
                'stock' => 0,
                'is_po' => true,
                'category' => 'paket-bal',
            ],
            [
                'name' => 'Teng-Teng Original Family Pack',
                'slug' => 'teng-teng-original-family-pack',
                'description' => 'Kemasan keluarga untuk stok rumah dan teman minum teh sore.',
                'price' => 30000,
                'image' => 'tengteng-ori-bal.jpg',
                'stock' => 36,
                'is_po' => false,
                'category' => 'teng-teng',
            ],
            [
                'name' => 'Jagung Manis Karomah Box',
                'slug' => 'jagung-manis-karomah-box',
                'description' => 'Varian box praktis yang cocok untuk hampers dan hadiah kecil.',
                'price' => 27000,
                'image' => 'brondong-jagung-manis.jpg',
                'stock' => 9,
                'is_po' => false,
                'category' => 'jagung',
            ],
        ];
    }
}
