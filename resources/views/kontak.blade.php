@extends('layouts.main')

@section('title', 'Kontak - Bengkel Las Graji Astra Waja')

@section('content')
    <section class="bg-zinc-50">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">Bengkel Las Graji Astra Waja</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">Kontak & Pemesanan</h1>
                <p class="mt-4 text-zinc-600">
                    Hubungi kami untuk pemesanan pembuatan gergaji, service mata gergaji, pasah mata gergaji, dan bor baja. Ceritakan kebutuhan Anda agar kami bisa membantu estimasi pengerjaan.
                </p>

                <a
                    href="https://wa.me/6285189638454"
                    class="mt-8 inline-flex rounded-md bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-700"
                >
                    Hubungi Kami
                </a>

                <div class="mt-8 space-y-4 text-sm text-zinc-700">
                    <div class="rounded-lg border border-zinc-200 bg-white p-5">
                        <p class="font-semibold text-zinc-950">WhatsApp</p>
                        <p class="mt-1">0851-8963-8454</p>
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

            <form method="POST" action="{{ route('orders.public.store') }}" class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                @csrf
                <h2 class="text-xl font-bold tracking-tight text-zinc-950">Form Pemesanan</h2>
                <p class="mt-2 text-sm text-zinc-600">Isi detail singkat, lalu tim bengkel dapat menindaklanjuti pesanan Anda.</p>

                @if (session('success'))
                    <div class="mt-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mt-6 grid gap-5">
                    <div>
                        <label for="customer_name" class="text-sm font-medium text-zinc-800">Nama</label>
                        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name') }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="Nama lengkap">
                        @error('customer_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="text-sm font-medium text-zinc-800">Nomor HP</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="08xx-xxxx-xxxx">
                        @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="service_id" class="text-sm font-medium text-zinc-800">Jenis Layanan</label>
                        <select id="service_id" name="service_id" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-4 py-3 text-sm outline-none focus:border-zinc-950">
                            <option value="">Pilih layanan</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((int) old('service_id') === $service->id)>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="note" class="text-sm font-medium text-zinc-800">Pesan</label>
                        <textarea id="note" name="note" rows="5" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="Tulis detail ukuran, kondisi barang, atau kebutuhan pengerjaan.">{{ old('note') }}</textarea>
                        @error('note') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-semibold text-white hover:bg-zinc-800">
                        Kirim Pemesanan
                    </button>
                </div>
            </form>
        </div>

        <div class="mx-auto max-w-6xl px-4 pb-14">
            <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
                <iframe
                    src="https://www.google.com/maps?q=Bengkel%20Las%20Graji%20Astra%20Waja%20Graji%20Jawa%20Tengah&output=embed"
                    class="h-80 w-full"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi Bengkel Las Graji Astra Waja"
                ></iframe>
            </div>
        </div>
    </section>
@endsection
