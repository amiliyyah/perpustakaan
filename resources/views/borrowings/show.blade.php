@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="max-w-xl bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Detail Peminjaman #{{ $borrowing->id }}</h1>
    <p><strong>Anggota:</strong> {{ $borrowing->member->name }}</p>
    <p><strong>Petugas:</strong> {{ $borrowing->user->name }}</p>
    <p><strong>Tanggal pinjam:</strong> {{ $borrowing->borrowed_at->format('d-m-Y') }}</p>
    <p><strong>Due date:</strong> {{ $borrowing->due_date->format('d-m-Y') }}</p>
    <p><strong>Tanggal kembali:</strong> {{ $borrowing->returned_at?->format('d-m-Y') ?? '-' }}</p>
    <p><strong>Status:</strong> {{ $borrowing->status }}</p>

    <h2 class="font-semibold mt-4 mb-2">Buku yang dipinjam</h2>
    <ul class="list-disc pl-5">
        @foreach ($borrowing->details as $detail)
            <li>{{ $detail->book->title }} (x{{ $detail->qty }})</li>
        @endforeach
    </ul>

    <a href="{{ route('borrowings.index') }}" class="inline-block mt-4 text-blue-600">← Kembali</a>
</div>
@endsection