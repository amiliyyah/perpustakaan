@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Kategori Buku</h1>
    @can('admin-only')
        <form method="POST" action="{{ route('categories.store') }}" class="flex gap-2">
            @csrf
            <input name="name" value="{{ old('name') }}" placeholder="Nama kategori baru"
                   class="border rounded p-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</button>
        </form>
    @endcan
</div>

@if ($errors->any())
    <ul class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
@endif

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-50 text-left">
        <tr>
            <th class="p-3">Nama</th>
            <th class="p-3">Jumlah Buku</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($categories as $category)
            <tr class="border-t">
                <td class="p-3">{{ $category->name }}</td>
                <td class="p-3">{{ $category->books_count }}</td>
                <td class="p-3 space-x-2">
                    @can('admin-only')
                        <a href="{{ route('categories.edit', $category) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="p-3 text-gray-500">Belum ada kategori.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection