<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($pageTitle ?? 'Admin Dashboard') . ' | Teng-Teng Karomah' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://unpkg.com/lucide@0.542.0/dist/umd/lucide.min.js"></script>
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-900">
        <div class="min-h-screen lg:flex">
            @include('admin.partials.sidebar')

            <div class="flex min-h-screen flex-1 flex-col lg:pl-72">
                @include('admin.partials.header')

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    @if (session('admin_success'))
                        <div data-admin-flash class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700 shadow-sm">
                            {{ session('admin_success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 shadow-sm">
                            <p class="font-semibold">Ada data yang perlu diperbaiki:</p>
                            <ul class="mt-2 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>- {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <script>
            (() => {
                const body = document.body;
                const sidebar = document.querySelector('[data-admin-sidebar]');
                const overlay = document.querySelector('[data-admin-overlay]');
                const openButton = document.querySelector('[data-admin-sidebar-open]');
                const closeButton = document.querySelector('[data-admin-sidebar-close]');
                const clockElement = document.querySelector('[data-admin-clock]');
                const flashElement = document.querySelector('[data-admin-flash]');

                const openSidebar = () => {
                    if (!sidebar || !overlay) {
                        return;
                    }

                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('pointer-events-none', 'opacity-0');
                    body.classList.add('overflow-hidden');
                };

                const closeSidebar = () => {
                    if (!sidebar || !overlay) {
                        return;
                    }

                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('pointer-events-none', 'opacity-0');
                    body.classList.remove('overflow-hidden');
                };

                const renderClock = () => {
                    if (!clockElement) {
                        return;
                    }

                    const now = new Date();
                    clockElement.textContent = now.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                    });
                };

                openButton?.addEventListener('click', openSidebar);
                closeButton?.addEventListener('click', closeSidebar);
                overlay?.addEventListener('click', closeSidebar);
                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 1024) {
                        closeSidebar();
                    }
                });

                renderClock();
                window.setInterval(renderClock, 1000);

                if (flashElement) {
                    window.setTimeout(() => {
                        flashElement.classList.add('opacity-0', 'transition-opacity', 'duration-500');
                    }, 4000);
                }

                window.lucide?.createIcons();
            })();
        </script>
        @stack('scripts')
    </body>
</html>
