<div class="space-y-5">
    <div>
        <label for="name" class="text-sm font-medium text-zinc-800">Nama Layanan</label>
        <input id="name" name="name" type="text" value="{{ old('name', $service?->name) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">
        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="text-sm font-medium text-zinc-800">Deskripsi</label>
        <textarea id="description" name="description" rows="5" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">{{ old('description', $service?->description) }}</textarea>
        @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">Simpan</button>
        <a href="{{ route('services.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 text-sm font-semibold hover:bg-zinc-100">Batal</a>
    </div>
</div>
