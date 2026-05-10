@extends('layouts.admin')

@section('title', 'Detail Layanan')
@section('page_title', 'Detail Layanan')

@section('content')
    <div class="max-w-3xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium text-zinc-500">Nama Layanan</p>
        <h2 class="mt-2 text-2xl font-bold text-zinc-950">{{ $service->name }}</h2>

        <p class="mt-6 text-sm font-medium text-zinc-500">Deskripsi</p>
        <p class="mt-2 whitespace-pre-line leading-7 text-zinc-700">{{ $service->description }}</p>

        <div class="mt-6 flex gap-3">
            <a href="{{ route('services.edit', $service) }}" class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-semibold text-white hover:bg-zinc-800">Edit</a>
            <a href="{{ route('services.index') }}" class="rounded-md border border-zinc-300 px-5 py-3 text-sm font-semibold hover:bg-zinc-100">Kembali</a>
        </div>
    </div>
@endsection
