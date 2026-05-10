@extends('layouts.main')

@section('title', 'Galeri - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="bg-zinc-50">
        <div class="mx-auto max-w-6xl px-4 py-14">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Galeri pekerjaan</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">Hasil pengerjaan bengkel las</h1>
                <p class="mt-4 text-zinc-600">Dokumentasi pekerjaan Bengkel Las Graji Astra Waja untuk pembuatan, service, perbaikan, dan pasah mata gergaji.</p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($galleries as $gallery)
                    <article class="group overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="overflow-hidden bg-zinc-200">
                            <img
                                src="{{ $gallery->image_url }}"
                                alt="{{ $gallery->description ?: 'Foto galeri bengkel' }}"
                                class="aspect-square w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                        </div>
                        <div class="p-4">
                            <h2 class="text-sm font-semibold text-zinc-950">Hasil Pengerjaan</h2>
                            <p class="mt-2 text-xs leading-5 text-zinc-600">{{ $gallery->description ?: 'Dokumentasi pekerjaan Bengkel Las Graji Astra Waja.' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-zinc-200 bg-white p-6 text-zinc-600 shadow-sm lg:col-span-4">
                        Foto galeri belum tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
