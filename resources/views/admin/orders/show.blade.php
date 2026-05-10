@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page_title', 'Detail Pesanan')

@section('content')
    <div class="max-w-3xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        <dl class="grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-zinc-500">Nama Pelanggan</dt>
                <dd class="mt-1 font-semibold text-zinc-950">{{ $order->customer_name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Nomor HP</dt>
                <dd class="mt-1 font-semibold text-zinc-950">{{ $order->phone }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Layanan</dt>
                <dd class="mt-1 font-semibold text-zinc-950">{{ $order->service->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Tanggal Masuk</dt>
                <dd class="mt-1 font-semibold text-zinc-950">{{ $order->created_at->format('d M Y H:i') }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-zinc-500">Catatan</dt>
                <dd class="mt-1 whitespace-pre-line text-zinc-700">{{ $order->note ?: '-' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('orders.edit', $order) }}" class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-semibold text-white hover:bg-zinc-800">Edit</a>
            <a href="{{ route('orders.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 text-sm font-semibold hover:bg-zinc-100">Kembali</a>
        </div>
    </div>
@endsection
