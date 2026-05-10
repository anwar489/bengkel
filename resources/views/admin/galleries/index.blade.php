@extends('layouts.admin')

@section('title', 'Daftar Galeri')
@section('page_title', 'Daftar Galeri')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('galleries.create') }}" class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Tambah Foto</a>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($galleries as $gallery)
            <article class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->description }}" class="aspect-square w-full object-cover">
                <div class="p-4">
                    <p class="text-sm text-zinc-600">{{ $gallery->description ?: 'Tanpa deskripsi' }}</p>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('galleries.edit', $gallery) }}" class="rounded-md border border-zinc-300 px-3 py-2 text-sm hover:bg-zinc-100">Edit</a>
                        <form method="POST" action="{{ route('galleries.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-zinc-200 bg-white p-8 text-center text-zinc-500 sm:col-span-2 lg:col-span-3 xl:col-span-4">
                Belum ada foto galeri.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $galleries->links() }}</div>
@endsection
