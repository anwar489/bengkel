@extends('layouts.admin')

@section('title', 'Edit Foto')
@section('page_title', 'Edit Foto')

@section('content')
    <form method="POST" action="{{ route('galleries.update', $gallery) }}" enctype="multipart/form-data" class="max-w-2xl rounded-lg border border-zinc-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.galleries.partials.form', ['gallery' => $gallery])
    </form>
@endsection
