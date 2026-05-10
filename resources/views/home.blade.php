@extends('layouts.main')

@section('title', 'Home - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:py-20">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Bengkel Las Graji Astra Waja</p>
                <h1 class="mt-4 text-5xl font-bold tracking-tight text-zinc-950 sm:text-6xl">
                    Pelayanan
                </h1>
                <p class="mt-6 text-lg leading-8 text-zinc-600">
                    Pembuatan gergaji (piringan, cekrek), service gigi gergaji (piringan, cekrek), pasah mata gigi gergaji dan bor baja.
                </p>
                <a
                    href="https://wa.me/6280000000000"
                    class="mt-8 inline-flex rounded-md bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700"
                >
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <section class="border-y border-zinc-200 bg-zinc-50">
        <div class="mx-auto max-w-6xl px-4 py-14">
            <h2 class="text-2xl font-bold tracking-tight text-zinc-950">Layanan Singkat</h2>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <article class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-zinc-950">Pembuatan Gergaji</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Melayani pembuatan gergaji piringan dan cekrek sesuai kebutuhan kerja.</p>
                </article>
                <article class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-zinc-950">Service Gigi Gergaji</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Perbaikan dan perawatan gigi gergaji agar kembali tajam dan siap digunakan.</p>
                </article>
                <article class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-zinc-950">Pasah Mata Gigi & Bor Baja</h3>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">Pengerjaan pasah mata gigi gergaji serta layanan bor baja dengan hasil presisi.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-6xl px-4 py-14">
            <h2 class="text-2xl font-bold tracking-tight text-zinc-950">Keunggulan Bengkel</h2>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <div class="rounded-lg bg-zinc-950 p-6 text-white">
                    <p class="text-lg font-semibold">Pengerjaan Teliti</p>
                    <p class="mt-3 text-sm leading-6 text-zinc-300">Setiap mata gigi dan bagian baja dikerjakan dengan perhatian pada ketajaman dan fungsi.</p>
                </div>
                <div class="rounded-lg bg-zinc-950 p-6 text-white">
                    <p class="text-lg font-semibold">Berpengalaman</p>
                    <p class="mt-3 text-sm leading-6 text-zinc-300">Melayani kebutuhan gergaji dan bor baja untuk pekerjaan harian maupun produksi.</p>
                </div>
                <div class="rounded-lg bg-zinc-950 p-6 text-white">
                    <p class="text-lg font-semibold">Hasil Siap Pakai</p>
                    <p class="mt-3 text-sm leading-6 text-zinc-300">Fokus pada hasil yang kuat, tajam, dan siap digunakan kembali di lapangan.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
