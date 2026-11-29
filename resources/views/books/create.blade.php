@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="max-w-lg bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Tambah Buku</h1>
    @include('books._form')
</div>
@endsection