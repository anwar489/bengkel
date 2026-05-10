@extends('layouts.admin')

@section('title', 'Tambah Pesanan')
@section('page_title', 'Tambah Pesanan')

@section('content')
    <form method="POST" action="{{ route('orders.store') }}" class="max-w-2xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.orders.partials.form', ['order' => null, 'services' => $services])
    </form>
@endsection
