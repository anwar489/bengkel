<div class="space-y-5">
    <div>
        <label for="image_url" class="text-sm font-medium text-zinc-800">Link Gambar</label>
        <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $gallery?->image_url) }}" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950" placeholder="https://via.placeholder.com/300">
        @error('image_url') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image_file" class="text-sm font-medium text-zinc-800">Upload Gambar</label>
        <input id="image_file" name="image_file" type="file" accept="image/*" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">
        <p class="mt-2 text-xs text-zinc-500">Isi link gambar atau upload file. Jika keduanya diisi, file upload akan dipakai.</p>
        @error('image_file') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="text-sm font-medium text-zinc-800">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded-md border border-zinc-300 px-4 py-3 text-sm outline-none focus:border-zinc-950">{{ old('description', $gallery?->description) }}</textarea>
        @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @if ($gallery?->image_url)
        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->description }}" class="h-40 w-40 rounded-md object-cover">
    @endif

    <div class="flex gap-3">
        <button type="submit" class="rounded-md bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">Simpan</button>
        <a href="{{ route('galleries.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 text-sm font-semibold hover:bg-zinc-100">Batal</a>
    </div>
</div>
