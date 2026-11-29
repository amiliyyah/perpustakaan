@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="max-w-lg bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Tambah Anggota</h1>
    @include('members._form')
</div>
@endsection