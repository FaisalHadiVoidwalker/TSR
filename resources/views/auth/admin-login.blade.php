<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Teng - Teng Karomah</title>
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <section class="w-full max-w-md">
            <div class="mb-6 text-center">
                <a href="/" class="text-sm font-semibold uppercase tracking-[0.28em] text-brand-gold">
                    Teng - Teng Karomah
                </a>
                <h1 class="mt-3 text-3xl font-bold text-brand-dark">Admin Login</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Jalur khusus session Laravel untuk panel produk dan pesanan.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30"
                            placeholder="admin@karomah.test"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm outline-none transition focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30"
                            placeholder="Masukkan password"
                        >
                    </div>

                    <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-600">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            class="rounded border-slate-300 text-brand-gold focus:ring-brand-gold"
                        >
                        Ingat saya
                    </label>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-brand-dark px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark/90 focus:outline-none focus:ring-2 focus:ring-brand-gold focus:ring-offset-2"
                    >
                        Masuk Admin
                    </button>
                </form>

                <div class="mt-6 grid gap-3 border-t border-slate-100 pt-5 text-center text-sm">
                    <a href="/login" class="font-medium text-brand-dark hover:text-brand-gold">
                        Login user dengan JWT
                    </a>
                    <a href="/" class="font-medium text-slate-600 hover:text-brand-dark">
                        Kembali ke beranda
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
