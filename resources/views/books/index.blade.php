@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data Buku</h1>
    <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Buku</a>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input name="search" value="{{ request('search') }}" placeholder="Cari judul/penulis..."
           class="border rounded p-2 flex-1">
    <select name="category_id" class="border rounded p-2">
        <option value="">Semua kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <button class="bg-gray-700 text-white px-4 rounded">Cari</button>
</form>

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-50 text-left">
        <tr>
            <th class="p-3">Judul</th>
            <th class="p-3">Penulis</th>
            <th class="p-3">Kategori</th>
            <th class="p-3">Stok</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($books as $book)
            <tr class="border-t">
                <td class="p-3">{{ $book->title }}</td>
                <td class="p-3">{{ $book->author }}</td>
                <td class="p-3">{{ $book->category->name }}</td>
                <td class="p-3">{{ $book->stock }}</td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('books.show', $book) }}" class="text-gray-600">Detail</a>
                    <a href="{{ route('books.edit', $book) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus buku ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-3 text-gray-500">Buku tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $books->links() }}</div>
@endsection