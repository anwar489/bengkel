@extends('layouts.admin')

@section('title', 'Daftar Layanan')
@section('page_title', 'Daftar Layanan')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('services.create') }}" class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Tambah Layanan</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left text-zinc-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Nama</th>
                    <th class="px-5 py-3 font-semibold">Deskripsi</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($services as $service)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-zinc-950">{{ $service->name }}</td>
                        <td class="px-5 py-4 text-zinc-600">{{ \Illuminate\Support\Str::limit($service->description, 90) }}</td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('services.edit', $service) }}" class="rounded-md border border-zinc-300 px-3 py-2 hover:bg-zinc-100">Edit</a>
                                <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-zinc-500">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $services->links() }}</div>
@endsection
