@extends('layouts.admin')

@section('title', 'Daftar Pesanan')
@section('page_title', 'Daftar Pesanan')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('orders.create') }}" class="rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Tambah Pesanan</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-zinc-200 text-sm">
            <thead class="bg-zinc-50 text-left text-zinc-600">
                <tr>
                    <th class="px-5 py-3 font-semibold">Pelanggan</th>
                    <th class="px-5 py-3 font-semibold">No. HP</th>
                    <th class="px-5 py-3 font-semibold">Layanan</th>
                    <th class="px-5 py-3 font-semibold">Tanggal</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-zinc-950">{{ $order->customer_name }}</td>
                        <td class="px-5 py-4 text-zinc-600">{{ $order->phone }}</td>
                        <td class="px-5 py-4 text-zinc-600">{{ $order->service->name }}</td>
                        <td class="px-5 py-4 text-zinc-600">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('orders.show', $order) }}" class="rounded-md border border-zinc-300 px-3 py-2 hover:bg-zinc-100">Detail</a>
                                <a href="{{ route('orders.edit', $order) }}" class="rounded-md border border-zinc-300 px-3 py-2 hover:bg-zinc-100">Edit</a>
                                <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-zinc-500">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
