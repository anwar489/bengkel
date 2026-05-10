<div class="space-y-5">
    <div>
        <label for="customer_name" class="text-sm font-medium text-zinc-800">Nama Pelanggan</label>
        <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $order?->customer_name) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">
        @error('customer_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="text-sm font-medium text-zinc-800">Nomor HP</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone', $order?->phone) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">
        @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="service_id" class="text-sm font-medium text-zinc-800">Jenis Layanan</label>
        <select id="service_id" name="service_id" class="mt-2 w-full rounded-md border border-zinc-300 bg-white px-4 py-3 text-sm outline-none focus:border-zinc-950">
            <option value="">Pilih layanan</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected((int) old('service_id', $order?->service_id) === $service->id)>
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
        @error('service_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="note" class="text-sm font-medium text-zinc-800">Catatan</label>
        <textarea id="note" name="note" rows="5" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">{{ old('note', $order?->note) }}</textarea>
        @error('note') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">Simpan</button>
        <a href="{{ route('orders.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 text-sm font-semibold hover:bg-zinc-100">Batal</a>
    </div>
</div>
