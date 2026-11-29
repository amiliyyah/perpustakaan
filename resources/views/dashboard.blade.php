@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Perpustakaan</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">Judul Buku</p>
        <p class="text-3xl font-bold">{{ $totalTitles }}</p>
    </div>
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">Total Stok Buku</p>
        <p class="text-3xl font-bold">{{ $totalStock }}</p>
    </div>
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">Anggota</p>
        <p class="text-3xl font-bold">{{ $totalMembers }}</p>
    </div>
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">Sedang Dipinjam</p>
        <p class="text-3xl font-bold">{{ $totalBorrowed }}</p>
    </div>
</div>
@endsection