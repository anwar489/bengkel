<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel Las Graji Astra Waja')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased">
    <header class="sticky top-0 z-50 bg-white shadow">
        <nav class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-zinc-950">
                Bengkel Las Graji Astra Waja
            </a>

            <div class="flex flex-wrap gap-2 text-sm font-medium text-zinc-700">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950">Home</a>
                <a href="{{ route('layanan') }}" class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950">Layanan</a>
                <a href="{{ route('galeri') }}" class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950">Galeri</a>
                <a href="{{ route('kontak') }}" class="rounded-md px-3 py-2 hover:bg-zinc-100 hover:text-zinc-950">Kontak</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-zinc-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-sm text-zinc-600">
            &copy; 2026 Bengkel Las Graji Astra Waja. All Rights Reserved.
        </div>
    </footer>
</body>
</html>
