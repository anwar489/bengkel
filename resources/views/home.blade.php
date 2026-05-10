@extends('layouts.main')

@section('title', 'Home - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="bg-white">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:py-20">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Bengkel las profesional</p>
                <h1 class="mt-4 text-4xl font-bold tracking-tight text-zinc-950 sm:text-5xl">
                    Bengkel Las Graji Astra Waja
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-zinc-600">
                    Melayani pembuatan pagar, kanopi, railing, tralis, konstruksi besi, dan perbaikan las dengan hasil kuat, rapi, dan sesuai kebutuhan pelanggan.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('layanan') }}" class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-semibold text-white hover:bg-zinc-800">Lihat Layanan</a>
                    <a href="{{ route('kontak') }}" class="rounded-md border border-zinc-300 px-5 py-3 text-sm font-semibold text-zinc-900 hover:bg-zinc-100">Hubungi Kami</a>
                </div>
            </div>

            <div class="rounded-lg border border-zinc-200 bg-zinc-100 p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-md bg-white p-5 shadow-sm">
                        <p class="text-3xl font-bold text-zinc-950">Rapi</p>
                        <p class="mt-2 text-sm text-zinc-600">Finishing pekerjaan diperhatikan dari detail sambungan sampai tampilan akhir.</p>
                    </div>
                    <div class="rounded-md bg-white p-5 shadow-sm">
                        <p class="text-3xl font-bold text-zinc-950">Kuat</p>
                        <p class="mt-2 text-sm text-zinc-600">Material dan pengerjaan disesuaikan dengan fungsi serta beban penggunaan.</p>
                    </div>
                    <div class="rounded-md bg-white p-5 shadow-sm sm:col-span-2">
                        <p class="text-3xl font-bold text-zinc-950">Custom</p>
                        <p class="mt-2 text-sm text-zinc-600">Desain dapat menyesuaikan ukuran, kebutuhan lokasi, dan anggaran pelanggan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
