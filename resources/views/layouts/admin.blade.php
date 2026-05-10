<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Bengkel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-100 text-zinc-900 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="bg-zinc-950 text-white lg:fixed lg:inset-y-0 lg:w-72">
            <div class="px-6 py-6">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">Admin Bengkel</a>
                <p class="mt-1 text-sm text-zinc-400">Graji Astra Waja</p>
            </div>

            <nav class="space-y-1 px-4 pb-6 text-sm font-medium">
                <a href="{{ route('services.index') }}" class="block rounded-md px-4 py-3 hover:bg-zinc-800">Layanan</a>
                <a href="{{ route('galleries.index') }}" class="block rounded-md px-4 py-3 hover:bg-zinc-800">Galeri</a>
                <a href="{{ route('orders.index') }}" class="block rounded-md px-4 py-3 hover:bg-zinc-800">Pesanan</a>
                <a href="{{ route('home') }}" class="block rounded-md px-4 py-3 hover:bg-zinc-800">Lihat Website</a>
            </nav>
        </aside>

        <div class="flex-1 lg:pl-72">
            <header class="sticky top-0 z-40 border-b border-zinc-200 bg-white shadow-sm">
                <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div>
                        <p class="text-sm text-zinc-500">Panel Admin</p>
                        <h1 class="text-xl font-bold tracking-tight text-zinc-950">@yield('page_title', 'Dashboard')</h1>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-zinc-950 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
