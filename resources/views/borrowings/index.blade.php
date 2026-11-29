@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Transaksi Peminjaman</h1>
    <a href="{{ route('borrowings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Peminjaman Baru</a>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input name="search" value="{{ request('search') }}" placeholder="Cari nama anggota..."
           class="border rounded p-2 flex-1">
    <select name="status" class="border rounded p-2">
        <option value="">Semua status</option>
        <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
        <option value="returned" @selected(request('status') === 'returned')>Returned</option>
    </select>
    <button class="bg-gray-700 text-white px-4 rounded">Filter</button>
</form>

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-50 text-left">
        <tr>
            <th class="p-3">Anggota</th>
            <th class="p-3">Dicatat oleh</th>
            <th class="p-3">Tgl Pinjam</th>
            <th class="p-3">Due Date</th>
            <th class="p-3">Tgl Kembali</th>
            <th class="p-3">Status</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $borrowing)
            <tr class="border-t">
                <td class="p-3">{{ $borrowing->member->name }} ({{ $borrowing->member->member_number }})</td>
                <td class="p-3">{{ $borrowing->user->name }}</td>
                <td class="p-3">{{ $borrowing->borrowed_at->format('d-m-Y') }}</td>
                <td class="p-3">{{ $borrowing->due_date->format('d-m-Y') }}</td>
                <td class="p-3">{{ $borrowing->returned_at?->format('d-m-Y') ?? '-' }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $borrowing->status === 'borrowed' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                        {{ $borrowing->status }}
                    </span>
                </td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('borrowings.show', $borrowing) }}" class="text-gray-600">Detail</a>
                    @if ($borrowing->status === 'borrowed')
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline"
                              onsubmit="return confirm('Catat pengembalian?')">
                            @csrf
                            <button class="text-green-600">Kembalikan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-3 text-gray-500">Belum ada transaksi.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $borrowings->links() }}</div>
@endsection