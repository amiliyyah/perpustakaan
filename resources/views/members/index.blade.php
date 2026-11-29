@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data Anggota</h1>
    <a href="{{ route('members.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Anggota</a>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input name="search" value="{{ request('search') }}" placeholder="Cari nama/nomor anggota..."
           class="border rounded p-2 flex-1">
    <button class="bg-gray-700 text-white px-4 rounded">Cari</button>
</form>

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-50 text-left">
        <tr>
            <th class="p-3">No. Anggota</th>
            <th class="p-3">Nama</th>
            <th class="p-3">Email</th>
            <th class="p-3">Telepon</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($members as $member)
            <tr class="border-t">
                <td class="p-3">{{ $member->member_number }}</td>
                <td class="p-3">{{ $member->name }}</td>
                <td class="p-3">{{ $member->email ?? '-' }}</td>
                <td class="p-3">{{ $member->phone ?? '-' }}</td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('members.show', $member) }}" class="text-gray-600">Detail</a>
                    <a href="{{ route('members.edit', $member) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-3 text-gray-500">Anggota tidak ditemukan.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $members->links() }}</div>
@endsection