@extends('layouts.admin')

@section('title', 'Tambah Foto')
@section('page_title', 'Tambah Foto')

@section('content')
    <form method="POST" action="{{ route('galleries.store') }}" enctype="multipart/form-data" class="max-w-2xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.galleries.partials.form', ['gallery' => null])
    </form>
@endsection
