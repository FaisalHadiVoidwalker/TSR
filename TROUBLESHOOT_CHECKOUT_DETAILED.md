# 🐛 Troubleshooting Checkout Loading & Return to Checkout

**Gejala**: Form loading terus → dikembalikan ke checkout dengan form kosong

**Root Cause**: Ada validation error di server saat processing form

---

## 📋 STEP-BY-STEP DEBUG

### **LANGKAH 1: Buka Browser DevTools**

```
F12 → Console tab tetap terbuka
```

### **LANGKAH 2: Clear Browser Cache**

```
F12 → Application → Local Storage → Delete all
F12 → Application → Session Storage → Delete all
```

### **LANGKAH 3: Buka Katalog & Tambah Cart**

1. Buka http://localhost:8000/
2. Klik salah satu produk (Teng-Teng atau lainnya)
3. Klik "Tambah ke Keranjang"
4. Cek di Console apakah ada messages
5. Buka Aplikasi bagian Local Storage - cek ada data `cart` atau `karomah-cart`

### **LANGKAH 4: Buka Checkout**

1. Buka http://localhost:8000/checkout
2. Lihat apakah cart items tampil di summary

**Jika Not Tampil:**

```
❌ Ada problem di cart read dari localStorage
   → Lihat Console error messages
   → Lanjut ke LANGKAH 5
```

**Jika Tampil:**

```
✅ Cart OK, lanjut ke LANGKAH 6
```

### **LANGKAH 5: Isi Form Lengkap**

- Nama: "Test Checkouts"
- WA: "6282320303346"
- Alamat: "Jl. Test 123"
- Desa: "Test Desa"
- Metode: Pilih "Reguler" atau "Kolektif"

### **LANGKAH 6: Buka Network Tab**

```
F12 → Network tab → Clear network log
```

### **LANGKAH 7: Klik "Konfirmasi Pesanan"**

**PERHATIKAN CONSOLE OUTPUT:**

Harus ada messages:

```
✅ Order data built: {...}
✅ Cart items to send: [...]
✅ Form fields populated: {...}
✅ All validations passed. Submitting form to /checkout/process...
```

**JIKA ADA RED ERROR**:

- Copy error message
- Laporkan ke developer

---

### **LANGKAH 8: Cek Network Request**

1. Buka tab **Network**
2. Cari request ke `/checkout/process` (POST)
3. Klik request tersebut
4. Lihat tab **Request**:

    ```
    nama_lengkap: "Test Checkouts"
    nomor_whatsapp: "6282320303346"
    alamat_lengkap: "Jl. Test 123"
    desa_kecamatan: "Test Desa"
    shipping_method: "regular"
    cart_payload: "[{"id":...}]"  ← IMPORTANT: harus ada & bukan empty
    ```

5. Lihat tab **Response**:
    - Status 302 atau 200 = OK
    - Status 422 = Validation Error → baca error messages di response body
    - Status 500 = Server Error → check `/storage/logs/laravel.log`

---

## 🔴 JIKA ADA ERROR RESPONSE

### **Error Type: 422 (Validation Failed)**

Response body akan show error seperti:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "cart_payload": ["Format cart tidak valid atau kosong..."],
        "nama_lengkap": ["The nama_lengkap field is required."]
    }
}
```

**Solusi**:

1. Cek Console di langkah 7 - ada error message?
2. Cek Network Request di langkah 8 - `cart_payload` value apa?
3. Jika `cart_payload` kosong atau "[]" → localStorage cart tidak terbaca

---

### **Error Type: 500 (Server Error)**

Berarti ada exception di SQL atau PHP code.

**Cek ini**:

1. Terminal → buka `/storage/logs/laravel.log`
2. Cari recent ERROR entries
3. Copy error message & stacktrace
4. Laporkan ke developer

---

## 📊 QUICK TEST COMMAND

Jalankan ini di terminal:

```bash
cd "d:\Document\Praktikum Web\UTS\TSR-Karomah"
php test_checkout_flow.php
```

Output harusnya:

```
✅ Order Created!
```

Jika berhasil, berarti server PHP & database OK.

---

## 📝 CHECKLIST FINAL

Sebelum report, verify:

- [ ] MySQL running (XAMPP green)
- [ ] Cart items tampil di /checkout summary
- [ ] Form fields semua terisi dengan benar
- [ ] Console tidak ada red errors saat klik konfirmasi
- [ ] Lihat Network POST request ke /checkout/process
- [ ] Copy response body (terutama jika 422 error)
- [ ] Check `/storage/logs/laravel.log` jika 500 error

---

## 🎯 FINAL REPORT

Berikan info ini kepada developer:

1. **Gejala**: (loading terus / halaman error / dll)
2. **Console Error**: (copy-paste exact message)
3. **Network Response Status**: (302 / 422 / 500 / dll)
4. **Response Body**: (jika ada error)
5. **laravel.log ERROR**: (jika ada)
6. **Screenshots**: (browser console, network tab response)
