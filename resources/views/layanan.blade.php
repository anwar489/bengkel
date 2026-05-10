@extends('layouts.main')

@section('title', 'Layanan - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-14">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Layanan kami</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">Layanan gergaji dan bor baja</h1>
            <p class="mt-4 text-zinc-600">Bengkel Las Graji Astra Waja melayani pembuatan, service, perbaikan, dan pasah mata gergaji untuk kebutuhan kerja harian maupun produksi.</p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['01', 'Pembuatan gergaji piringan (custom)', 'Pembuatan gergaji piringan sesuai ukuran, kebutuhan potong, dan karakter material yang digunakan.'],
                ['02', 'Service mata gergaji piringan', 'Perawatan dan perbaikan mata gergaji piringan agar kembali tajam, stabil, dan siap dipakai.'],
                ['03', 'Pembuatan gergaji cekrek (custom)', 'Pembuatan gergaji cekrek custom untuk kebutuhan bengkel, produksi, dan pekerjaan lapangan.'],
                ['04', 'Perbaikan mata gergaji cekrek', 'Perbaikan mata gergaji cekrek yang aus, tumpul, atau tidak rata supaya performanya pulih.'],
                ['05', 'Pasah berbagai mata gergaji', 'Pasah dan penajaman berbagai jenis mata gergaji dengan hasil rapi dan presisi.'],
                ['06', 'Bor Baja', 'Layanan bor baja untuk kebutuhan pengerjaan logam dengan hasil lubang yang kuat dan akurat.'],
            ] as [$icon, $title, $description])
                <article class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-zinc-950 text-sm font-bold text-white">
                        {{ $icon }}
                    </div>
                    <h2 class="mt-5 text-lg font-semibold text-zinc-950">{{ $title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
