<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bengkel Las Graji Astra Waja')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            background-color: #16a34a;
            padding: 0.75rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #ffffff;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            transition: background-color 150ms ease, transform 150ms ease, box-shadow 150ms ease;
        }

        .btn-primary:hover {
            background-color: #15803d;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            transform: translateY(-1px);
        }

        .soft-card {
            border-radius: 0.5rem;
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgb(24 24 27 / 0.06);
        }

        .header-title {
            font-size: 2.25rem;
            line-height: 2.5rem;
            font-weight: 800;
            letter-spacing: 0;
            color: #09090b;
        }

        .page-container {
            margin-left: auto;
            margin-right: auto;
            max-width: 72rem;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 640px) {
            .header-title {
                font-size: 3rem;
                line-height: 1;
            }
        }
    </style>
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

    <a
        href="https://wa.me/6285189638454"
        class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-green-600 text-white shadow-lg transition hover:scale-110 hover:bg-green-700 hover:shadow-xl"
        aria-label="Hubungi Bengkel Las Graji Astra Waja via WhatsApp"
        title="Hubungi Kami via WhatsApp"
    >
        <svg class="h-7 w-7" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
            <path d="M16.02 3.2A12.74 12.74 0 0 0 5.2 22.68L3.6 28.8l6.28-1.58A12.76 12.76 0 1 0 16.02 3.2Zm0 22.96a10.2 10.2 0 0 1-5.2-1.42l-.38-.22-3.72.94.98-3.62-.24-.38A10.18 10.18 0 1 1 16.02 26.16Zm5.62-7.62c-.3-.16-1.8-.9-2.08-1-.28-.1-.48-.16-.68.16-.2.3-.78 1-.96 1.2-.18.2-.36.22-.66.08-.3-.16-1.28-.48-2.44-1.52-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.48.14-.64.14-.14.3-.36.46-.54.16-.18.2-.3.3-.5.1-.2.06-.38-.02-.54-.08-.16-.68-1.64-.94-2.24-.24-.58-.5-.5-.68-.5h-.58c-.2 0-.52.08-.8.38-.28.3-1.06 1.04-1.06 2.54s1.1 2.94 1.26 3.14c.16.2 2.16 3.3 5.24 4.62.74.32 1.32.5 1.76.64.74.24 1.42.2 1.96.12.6-.08 1.8-.74 2.06-1.44.26-.7.26-1.3.18-1.44-.08-.14-.28-.22-.58-.38Z" />
        </svg>
    </a>
</body>
</html>
