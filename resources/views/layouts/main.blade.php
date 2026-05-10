<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel Las Graji Astra Waja')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased">
    <header class="border-b border-zinc-200 bg-white">
        <nav class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-5 sm:flex-row sm:items-center sm:justify-between">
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
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm text-zinc-600 md:grid-cols-3">
            <div>
                <p class="font-semibold text-zinc-950">Bengkel Las Graji Astra Waja</p>
                <p class="mt-2">Solusi las, fabrikasi, dan perbaikan konstruksi besi untuk kebutuhan rumah, usaha, dan proyek.</p>
            </div>
            <div>
                <p class="font-semibold text-zinc-950">Jam Operasional</p>
                <p class="mt-2">Senin - Sabtu, 08.00 - 17.00 WIB</p>
            </div>
            <div>
                <p class="font-semibold text-zinc-950">Kontak Cepat</p>
                <p class="mt-2">Telepon/WhatsApp: 08xx-xxxx-xxxx</p>
            </div>
        </div>
    </footer>
</body>
</html>
