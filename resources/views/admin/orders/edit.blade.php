@extends('layouts.admin')

@section('title', 'Edit Pesanan')
@section('page_title', 'Edit Pesanan')

@section('content')
    <form method="POST" action="{{ route('orders.update', $order) }}" class="max-w-2xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.orders.partials.form', ['order' => $order, 'services' => $services])
    </form>
@endsection
