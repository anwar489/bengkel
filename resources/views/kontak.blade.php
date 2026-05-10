@extends('layouts.main')

@section('title', 'Kontak - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="mx-auto grid max-w-6xl gap-8 px-4 py-14 lg:grid-cols-[0.9fr_1.1fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Kontak</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">Diskusikan kebutuhan las Anda</h1>
            <p class="mt-4 text-zinc-600">Hubungi kami untuk konsultasi ukuran, model, estimasi biaya, dan jadwal pengerjaan.</p>

            <div class="mt-8 space-y-4 text-sm text-zinc-700">
                <div class="rounded-lg border border-zinc-200 bg-white p-5">
                    <p class="font-semibold text-zinc-950">Telepon/WhatsApp</p>
                    <p class="mt-1">08xx-xxxx-xxxx</p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-5">
                    <p class="font-semibold text-zinc-950">Alamat</p>
                    <p class="mt-1">Graji, Jawa Tengah</p>
                </div>
                <div class="rounded-lg border border-zinc-200 bg-white p-5">
                    <p class="font-semibold text-zinc-950">Jam Operasional</p>
                    <p class="mt-1">Senin - Sabtu, 08.00 - 17.00 WIB</p>
                </div>
            </div>
        </div>

        <form class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
            <div class="grid gap-5">
                <div>
                    <label for="nama" class="text-sm font-medium text-zinc-800">Nama</label>
                    <input id="nama" type="text" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="Nama Anda">
                </div>
                <div>
                    <label for="telepon" class="text-sm font-medium text-zinc-800">Nomor WhatsApp</label>
                    <input id="telepon" type="text" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="08xx-xxxx-xxxx">
                </div>
                <div>
                    <label for="pesan" class="text-sm font-medium text-zinc-800">Pesan</label>
                    <textarea id="pesan" rows="6" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="Ceritakan kebutuhan pagar, kanopi, tralis, atau pekerjaan las lainnya."></textarea>
                </div>
                <button type="button" class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-semibold text-white hover:bg-zinc-800">
                    Kirim Pesan
                </button>
            </div>
        </form>
    </section>
@endsection
