@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page_title', 'Edit Layanan')

@section('content')
    <form method="POST" action="{{ route('services.update', $service) }}" class="max-w-2xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.services.partials.form', ['service' => $service])
    </form>
@endsection
