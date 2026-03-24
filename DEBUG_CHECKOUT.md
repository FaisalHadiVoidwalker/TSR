# Debug Checklist: Checkout to Success Redirect

## Langkah 1: Test di Browser Console

1. Buka halaman checkout
2. **F12** untuk buka DevTools
3. Buka tab **Console**
4. Buka tab **Network**

## Langkah 2: Submit Form

1. Isi semua field checkout:
    - Nama: "Test User"
    - WA: "6282320303346"
    - Alamat: "Jl. Test 123"
    - Desa: "Test Desa"
    - Pilih metode kirim (Reguler)
2. Klik **"Konfirmasi Pesanan"**
3. **PERHATIKAN console - cek log messages**

## Langkah 3: Cek Console Output

Harusnya muncul log messages:

- ✅ "Order data built: {...}"
- ✅ "Form fields populated: {...}"
- ✅ "Form ready to submit, submitting now..."

**JIKA TIDAK MUNCUL**: Ada error di JavaScript - cek red error messages di console.

## Langkah 4: Cek Network Tab

1. Buka tab **Network**
2. Cari request ke `/checkout/process` (POST request)
3. Klik request tersebut
4. Lihat **Response** tab:
    - ✅ Status 302 (Redirect) atau 200 OK
    - Lihat response body

## Langkah 5: Cek Redirect

Setelah submit, harusnya:

- URL berubah dari `/checkout` → `/success`
- Halaman sukses tampil dengan:
    - ✅ Pesan "Pesanan Berhasil Dicatat!"
    - ✅ Tombol "Kirim Ke WhatsApp"
    - ✅ Detail pesanan ditampilkan

## Langkah 6: Report Back

Beri tahu:

1. Apa status redirect (muncul ke success page atau tidak)?
2. Apa error messages di console?
3. Apa response dari /checkout/process request?
4. Apakah order tersimpan di DB (cek admin dashboard)?

## Quick Diagnostic Commands (Run di Terminal):

```bash
# Check if orders were created
php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make('Illuminate\\Contracts\\Http\\Kernel')->bootstrap(); echo 'Total Orders: ' . \App\Models\Order::count();"

# Check recent orders
php test_checkout_flow.php
```

## Kemungkinan Masalah:

1. **Form tidak submit** → Check JavaScript console untuk error
2. **Redirect tidak terjadi** → Check Network tab response status
3. **Redirect terjadi tapi page kosong** → Check session data di success view
4. **Success page muncul tapi data kosong** → Check browser sessionStorage atau Blade payload
