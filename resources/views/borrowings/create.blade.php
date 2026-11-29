@extends('layouts.app')

@section('title', 'Peminjaman Baru')

@section('content')
<div class="max-w-xl bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Peminjaman Baru</h1>

    @if ($errors->any())
        <ul class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('borrowings.store') }}">
        @csrf

        <label class="block text-sm mb-1">Anggota</label>
        <select name="member_id" class="w-full border rounded p-2 mb-3" required>
            <option value="">-- pilih anggota --</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                    {{ $member->member_number }} - {{ $member->name }}
                </option>
            @endforeach
        </select>

        <label class="block text-sm mb-1">Jumlah per buku (isi 0 jika tidak dipinjam)</label>
        <div class="border rounded p-3 mb-4 max-h-64 overflow-y-auto">
            @forelse ($books as $book)
                <div class="flex items-center justify-between py-1 gap-3">
                    <span>{{ $book->title }} <span class="text-gray-500">(stok: {{ $book->stock }})</span></span>
                    <input type="number" name="qty[{{ $book->id }}]" min="0"
                           value="{{ old('qty.' . $book->id, 0) }}"
                           class="w-20 border rounded p-1 text-right">
                </div>
            @empty
                <p class="text-gray-500 text-sm">Belum ada buku dengan stok tersedia. Tambah buku dulu.</p>
            @endforelse
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Peminjaman</button>
        <a href="{{ route('borrowings.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection