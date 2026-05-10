@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid gap-5 md:grid-cols-3">
        <a href="{{ route('services.index') }}" class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm hover:shadow-md">
            <p class="text-sm text-zinc-500">Kelola</p>
            <h2 class="mt-2 text-xl font-bold text-zinc-950">Layanan</h2>
        </a>
        <a href="{{ route('galleries.index') }}" class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm hover:shadow-md">
            <p class="text-sm text-zinc-500">Kelola</p>
            <h2 class="mt-2 text-xl font-bold text-zinc-950">Galeri</h2>
        </a>
        <a href="{{ route('orders.index') }}" class="rounded-lg border border-zinc-200 bg-white p-6 shadow-sm hover:shadow-md">
            <p class="text-sm text-zinc-500">Kelola</p>
            <h2 class="mt-2 text-xl font-bold text-zinc-950">Pesanan</h2>
        </a>
    </div>
@endsection
