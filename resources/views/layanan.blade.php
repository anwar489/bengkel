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
            @forelse ($services as $service)
                <article class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-zinc-950 text-sm font-bold text-white">
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h2 class="mt-5 text-lg font-semibold text-zinc-950">{{ $service->name }}</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">{{ $service->description }}</p>
                </article>
            @empty
                <div class="rounded-lg border border-zinc-200 bg-white p-6 text-zinc-600 shadow-sm lg:col-span-3">
                    Layanan belum tersedia.
                </div>
            @endforelse
        </div>
    </section>
@endsection
