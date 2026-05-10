@extends('layouts.main')

@section('title', 'Layanan - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-14">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Layanan kami</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">Pekerjaan las untuk kebutuhan rumah dan usaha</h1>
            <p class="mt-4 text-zinc-600">Kami membantu dari pengukuran, diskusi model, pengerjaan, sampai pemasangan di lokasi.</p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Pagar Besi', 'Pembuatan pagar minimalis, klasik, dan custom sesuai ukuran lokasi.'],
                ['Kanopi', 'Rangka kanopi untuk rumah, toko, garasi, dan area usaha.'],
                ['Railing & Tangga', 'Railing balkon, tangga besi, dan pengaman area bertingkat.'],
                ['Tralis', 'Tralis jendela dan pintu dengan desain aman serta rapi.'],
                ['Konstruksi Besi', 'Rangka besi ringan sampai pekerjaan konstruksi custom.'],
                ['Perbaikan Las', 'Perbaikan pagar, engsel, rangka, dudukan, dan komponen besi lainnya.'],
            ] as [$title, $description])
                <article class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-zinc-950">{{ $title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-zinc-600">{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
