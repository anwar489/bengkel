@extends('layouts.main')

@section('title', 'Galeri - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-14">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Galeri pekerjaan</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">Contoh hasil pengerjaan</h1>
            <p class="mt-4 text-zinc-600">Area ini dapat diisi foto proyek pagar, kanopi, railing, tralis, dan konstruksi besi yang sudah selesai.</p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (['Pagar Minimalis', 'Kanopi Rumah', 'Railing Tangga', 'Tralis Jendela', 'Rangka Usaha', 'Perbaikan Besi'] as $item)
                <article class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
                    <div class="flex aspect-[4/3] items-center justify-center bg-zinc-200 px-6 text-center text-sm font-semibold text-zinc-600">
                        Foto {{ $item }}
                    </div>
                    <div class="p-5">
                        <h2 class="font-semibold text-zinc-950">{{ $item }}</h2>
                        <p class="mt-2 text-sm text-zinc-600">Dokumentasi pekerjaan Bengkel Las Graji Astra Waja.</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
