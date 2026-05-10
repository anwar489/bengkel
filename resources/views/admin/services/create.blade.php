@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page_title', 'Tambah Layanan')

@section('content')
    <form method="POST" action="{{ route('services.store') }}" class="max-w-2xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.services.partials.form', ['service' => null])
    </form>
@endsection
