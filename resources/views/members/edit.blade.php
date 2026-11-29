@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
<div class="max-w-lg bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Edit Anggota</h1>
    @include('members._form')
</div>
@endsection