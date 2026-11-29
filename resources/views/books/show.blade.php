@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="max-w-xl bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">{{ $book->title }}</h1>

    {{-- UBAH: tampilkan cover buku --}}
    @if ($book->cover_url)
        <img src="{{ $book->cover_url }}" alt="Cover {{ $book->title }}"
             class="w-40 h-56 object-cover rounded border mb-4">
    @else
        <div class="w-40 h-56 bg-gray-100 border rounded flex items-center justify-center text-sm text-gray-400 mb-4">
            No cover
        </div>
    @endif

    <p><strong>Penulis:</strong> {{ $book->author }}</p>
    <p><strong>Penerbit:</strong> {{ $book->publisher ?? '-' }} ({{ $book->published_year ?? '-' }})</p>
    <p><strong>Kategori:</strong> {{ $book->category->name }}</p>
    <p><strong>Stok:</strong> {{ $book->stock }}</p>
    <a href="{{ route('books.index') }}" class="inline-block mt-4 text-blue-600">← Kembali</a>
</div>
@endsection