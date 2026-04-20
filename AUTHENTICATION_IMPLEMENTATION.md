# 🔐 Sistem Autentikasi & Otorisasi - Implementasi Lengkap

**Project**: Teng - Teng Karomah  
**Date**: April 20, 2026  
**Status**: ✅ FULLY IMPLEMENTED

---

## 📋 RINGKASAN IMPLEMENTASI

### ✅ Yang Sudah Diimplementasikan

#### **BACKEND (Laravel)**

1. ✅ **JWT Authentication Service** (`JwtService`)
    - Issue tokens dengan 1 jam expiration
    - Generate refresh tokens (7 hari validity) di database
    - Token refresh mechanism dengan secure rotation
2. ✅ **AuthController** - Full endpoints:
    - `POST /api/auth/register` - Register user dengan bcrypt password
    - `POST /api/auth/login` - Login dengan email/password
    - `POST /api/auth/refresh` - Refresh access token
    - `GET /api/auth/google/redirect` - Redirect ke Google OAuth
    - `POST /api/auth/google/callback` - Handle Google OAuth callback
    - `GET /api/profile` - Get authenticated user data

3. ✅ **Middleware**:
    - `AuthMiddleware` - JWT validation & user resolution
    - `RoleMiddleware` - Role-based access control (admin, agen, customer)

4. ✅ **Database**:
    - `users` table extended dengan `role` (enum) dan `google_id` fields
    - `refresh_tokens` table untuk secure token storage

5. ✅ **Security**:
    - Password hashing dengan bcrypt (config `BCRYPT_ROUNDS=12`)
    - Rate limiting di login endpoints (5 attempts per minute)
    - CORS configured untuk React app
    - No plaintext passwords di database

6. ✅ **Configuration**:
    - JWT_TTL = 3600 (1 jam)
    - JWT secret uses APP_KEY dengan base64 decoding
    - Google OAuth credentials di .env (setup needed)

#### **FRONTEND (React)**

1. ✅ **AuthContext** - Global auth state:
    - `useAuth()` hook untuk akses user, login, register, logout
    - Token management (localStorage)
    - Error handling

2. ✅ **Pages**:
    - `Login.jsx` - Form login dengan email/password & Google OAuth button
    - `Register.jsx` - Form register dengan role selection (customer/agen)
    - `Dashboard.jsx` - Role-based dashboard dengan quick access links

3. ✅ **Components**:
    - `ProtectedRoute.jsx` - Route protection dengan role checking
    - Automatic redirect jika unauthenticated

4. ✅ **API Service**:
    - `api.js` - Axios instance dengan:
        - JWT interceptor (automatic token di header)
        - Auto token refresh saat expired (401)
        - Error handling & auto logout jika refresh gagal
        - Dynamic API base URL support

#### **ROUTING**

- ✅ Web routes untuk public pages (katalog, checkout)
- ✅ API routes dengan protection & rate limiting
- ✅ React SPA routes di `/login`, `/register`, `/dashboard`

---

## 🚀 SETUP & RUNNING

### 1. **Database Migration**

```bash
php artisan migrate
```

Ini akan create:

- `users` table dengan fields: id, name, email, password, google_id, role, email_verified_at
- `refresh_tokens` table untuk token storage
- `personal_access_tokens` table (dari Sanctum)

### 2. **Seed Admin User**

```bash
php artisan db:seed --class=AdminUserSeeder
```

Credentials:

- Email: `admin@karomah.test`
- Password: `Admin12345!`
- Role: `admin`

### 3. **Tambah Google OAuth Credentials**

Buka `.env` dan update:

```env
GOOGLE_CLIENT_ID=your_google_client_id_from_console
GOOGLE_CLIENT_SECRET=your_google_client_secret
```

Untuk setup Google OAuth:

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create OAuth 2.0 Client ID (Web application)
3. Add Authorized JavaScript origins: `http://127.0.0.1:8000`
4. Add Authorized redirect URIs: `http://127.0.0.1:8000/api/auth/google/callback`

### 4. **Run Development Servers**

**Terminal 1 - Backend (Laravel)**:

```bash
php artisan serve
# Berjalan di http://localhost:8000
```

**Terminal 2 - Frontend (React/Vite)**:

```bash
npm run dev
# Berjalan di http://localhost:5173
```

Atau, jalankan keduanya sekaligus:

```bash
composer run dev
```

---

## 🧪 TESTING SCENARIOS

### **Test 1: Register New User (Customer)**

```
1. Go to http://localhost:5173/register
2. Fill form:
   - Name: "John Doe"
   - Email: "john@example.com"
   - Password: "Password123"
   - Confirm: "Password123"
   - Role: "Customer (Pembeli)"
3. Click "Daftar"
4. Should redirect to /dashboard
5. Verify localStorage:
   - access_token (JWT)
   - refresh_token (string)
   - user (JSON)
```

### **Test 2: Login with Email/Password**

```
1. Go to http://localhost:5173/login
2. Use admin credentials:
   - Email: "admin@karomah.test"
   - Password: "Admin12345!"
3. Click "Login"
4. Should show dashboard dengan admin options
```

### **Test 3: Verify Token in Network**

```
1. Open browser Dev Tools (F12)
2. Go to Network tab
3. Make any API request (e.g., go to protected page)
4. Check request headers:
   - Authorization: Bearer <your_jwt_token>
5. Verify token format (3 parts separated by dots: header.payload.signature)
```

### **Test 4: Test Role-Based Access**

```
Scenario A - Admin Access:
1. Login as admin@karomah.test
2. Should see "Admin" options in dashboard
3. Try access /api/admin → should return 200

Scenario B - Customer Access:
1. Create/login as customer
2. Should see "Belanja" option
3. Try access /api/admin → should return 403 Forbidden

Scenario C - Agen Access:
1. Register with role "Agen Penjual"
2. Should see "Pesanan Saya" option
3. Try access /api/admin → should return 403 Forbidden
```

### **Test 5: Token Expiration & Refresh**

```
1. Get access token from login
2. Decode it: https://jwt.io
3. Check exp claim (current time + 3600 seconds = 1 hour)
4. Wait 1 second then make API request
5. Backend should:
   - Detect expired token (exp claim in past)
   - React interceptor detects 401
   - Call /api/auth/refresh dengan refresh_token
   - Get new access_token
   - Retry original request
```

### **Test 6: Rate Limiting (Anti Brute Force)**

```
1. Try login 6 times dalam 60 detik dengan wrong password
2. 6th request should return 429 Too Many Requests
3. Wait 60 seconds, should work again
```

### **Test 7: Logout & Token Removal**

```
1. Login successfully
2. Click "Logout" di dashboard
3. Verify localStorage cleared:
   - access_token removed
   - refresh_token removed
   - user removed
4. Try access protected route → should redirect to /login
```

### **Test 8: Unauthorized Access (No Token)**

```
1. Try curl to protected endpoint:
   curl http://localhost:8000/api/profile
2. Should return:
   {
       "message": "Token tidak ditemukan..."
   }
   Status: 401
```

### **Test 9: Invalid Token**

```
1. Manually modify access_token di localStorage
2. Try refresh page atau access protected route
3. Should show error + redirect to /login
```

### **Test 10: Google OAuth Flow (Setup Required)**

```
Requires GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET configured

1. Go to /login
2. Click "Login dengan Google"
3. Should redirect ke Google consent screen
4. After approval, should:
   - Create user di database (jika baru)
   - Issue JWT tokens
   - Redirect ke /dashboard
5. Verify user.google_id populated di database
```

---

## 🔐 SECURITY CHECKLIST

- ✅ Password di-hash dengan bcrypt (tidak plaintext)
- ✅ JWT token punya expiration (1 jam)
- ✅ Refresh token punya expiration (7 hari)
- ✅ Rate limiting di login (5/minute)
- ✅ CORS restricted ke trusted origins
- ✅ JWT payload includes role untuk authorization
- ✅ Authorization header required untuk protected endpoints
- ✅ Auto logout jika refresh token expired
- ✅ Refresh token rotation (old token deleted saat refresh)
- ✅ HttpOnly cookie NOT digunakan (localStorage aman untuk SPA dengan secure server)

---

## 📁 FILE STRUCTURE

```
Backend:
- app/Services/JwtService.php                 (JWT generation & refresh)
- app/Http/Controllers/AuthController.php     (Auth endpoints)
- app/Http/Middleware/AuthMiddleware.php      (JWT validation)
- app/Http/Middleware/RoleMiddleware.php      (Role authorization)
- app/Models/User.php                         (User model + hasAnyRole)
- app/Models/RefreshToken.php                 (Refresh token storage)
- database/migrations/...                     (users, refresh_tokens)
- routes/api.php                              (API endpoints)
- config/cors.php                             (CORS configuration)

Frontend:
- resources/js/src/context/AuthContext.jsx    (Auth global state)
- resources/js/src/services/api.js            (Axios interceptor)
- resources/js/src/pages/Login.jsx            (Login page)
- resources/js/src/pages/Register.jsx         (Register page)
- resources/js/src/pages/Dashboard.jsx        (Protected dashboard)
- resources/js/src/components/ProtectedRoute.jsx
- resources/js/app.jsx                        (React router setup)
```

---

## 🐛 TROUBLESHOOTING

### **CORS Error**

```
Access to XMLHttpRequest blocked by CORS policy

Solution:
1. Verify CORS_ALLOWED_ORIGINS di .env mencakup React URL
2. Ensure HandleCors middleware registered di bootstrap/app.php
3. Test dengan curl:
   curl -H "Origin: http://localhost:5173" http://localhost:8000/api/profile
```

### **401 Unauthorized Saat Login**

```
Possible causes:
1. User tidak ada di database
2. Password wrong
3. User status inactive

Verify:
- Check database users table
- Test manual query:
  SELECT * FROM users WHERE email = 'test@test.com';
```

### **Token Refresh Tidak Jalan**

```
Check:
1. Refresh token ada di localStorage
2. Refresh token belum expired (check DB: expires_at > now())
3. API endpoint /api/auth/refresh accessible
4. Test manual:
   curl -X POST http://localhost:8000/api/refresh -d '{"refresh_token":"xxx"}'
```

### **Google OAuth Error**

```
"google_id" field doesn't exist:
- Run: php artisan migrate

Missing credentials:
- Set GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET di .env

Redirect URL mismatch:
- Verify Google Cloud Console settings match .env GOOGLE_REDIRECT_URI
```

---

## 📞 API ENDPOINTS SUMMARY

| Method | Endpoint                    | Auth   | Role       | Purpose               |
| ------ | --------------------------- | ------ | ---------- | --------------------- |
| POST   | `/api/auth/register`        | ❌     | -          | Register user         |
| POST   | `/api/auth/login`           | ❌     | -          | Login user            |
| POST   | `/api/auth/refresh`         | ❌     | -          | Refresh token         |
| GET    | `/api/auth/google/redirect` | ❌     | -          | Redirect ke Google    |
| POST   | `/api/auth/google/callback` | ❌     | -          | Handle OAuth callback |
| GET    | `/api/profile`              | ✅ JWT | Any        | Get user profile      |
| GET    | `/api/admin`                | ✅ JWT | admin      | Admin area            |
| GET    | `/api/orders`               | ✅ JWT | admin,agen | Orders area           |
| GET    | `/api/checkout`             | ✅ JWT | customer   | Customer checkout     |

---

## ✨ NEXT STEPS (OPTIONAL ENHANCEMENTS)

1. **Email Verification**
    - Send verification link saat register
    - Set email_verified_at hanya setelah verified

2. **Password Reset**
    - Forgot password endpoint
    - Email reset link dengan secure token

3. **Two-Factor Authentication (2FA)**
    - TOTP (Time-based One-Time Password)
    - SMS verification

4. **API Rate Limiting Per User**
    - Limit requests per user ID (bukan hanya IP)

5. **Audit Logging**
    - Log login attempts, role changes, etc.

6. **Token Blacklist**
    - Invalidate tokens immediately on logout
    - Prevent token reuse after logout

7. **Mobile App Support**
    - Secure token storage (not localStorage)
    - Use refresh token rotation pattern

---

## 📚 REFERENCES

- [Laravel JWT Guide](https://laravel.com/docs/authentication)
- [Firebase JWT Library](https://github.com/firebase/php-jwt)
- [OAuth 2.0 Spec](https://tools.ietf.org/html/rfc6749)
- [JWT Best Practices](https://tools.ietf.org/html/rfc8725)

---

**Implementation by**: GitHub Copilot  
**Complete**: ✅ April 20, 2026
