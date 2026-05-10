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

            <form class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold tracking-tight text-zinc-950">Form Pemesanan</h2>
                <p class="mt-2 text-sm text-zinc-600">Isi detail singkat, lalu tim bengkel dapat menindaklanjuti pesanan Anda.</p>

                <div class="mt-6 grid gap-5">
                    <div>
                        <label for="nama" class="text-sm font-medium text-zinc-800">Nama</label>
                        <input id="nama" name="nama" type="text" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="Nama lengkap">
                    </div>
                    <div>
                        <label for="nomor_hp" class="text-sm font-medium text-zinc-800">Nomor HP</label>
                        <input id="nomor_hp" name="nomor_hp" type="text" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="08xx-xxxx-xxxx">
                    </div>
                    <div>
                        <label for="jenis_layanan" class="text-sm font-medium text-zinc-800">Jenis Layanan</label>
                        <select id="jenis_layanan" name="jenis_layanan" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-4 py-3 text-sm outline-none focus:border-zinc-950">
                            <option value="">Pilih layanan</option>
                            <option>Pembuatan gergaji piringan (custom)</option>
                            <option>Service mata gergaji piringan</option>
                            <option>Pembuatan gergaji cekrek (custom)</option>
                            <option>Perbaikan mata gergaji cekrek</option>
                            <option>Pasah berbagai mata gergaji</option>
                            <option>Bor Baja</option>
                        </select>
                    </div>
                    <div>
                        <label for="pesan" class="text-sm font-medium text-zinc-800">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="Tulis detail ukuran, kondisi barang, atau kebutuhan pengerjaan."></textarea>
                    </div>
                    <button type="button" class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-semibold text-white hover:bg-zinc-800">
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
