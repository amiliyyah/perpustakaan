@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-lg bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Tambah User</h1>
    @include('users._form')
</div>
@endsection