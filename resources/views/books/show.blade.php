@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="max-w-xl bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">{{ $book->title }}</h1>
    <p><strong>Penulis:</strong> {{ $book->author }}</p>
    <p><strong>Penerbit:</strong> {{ $book->publisher ?? '-' }} ({{ $book->published_year ?? '-' }})</p>
    <p><strong>Kategori:</strong> {{ $book->category->name }}</p>
    <p><strong>Stok:</strong> {{ $book->stock }}</p>
    <a href="{{ route('books.index') }}" class="inline-block mt-4 text-blue-600">← Kembali</a>
</div>
@endsection