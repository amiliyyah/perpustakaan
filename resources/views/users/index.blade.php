@extends('layouts.app')

@section('title', 'Data User')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data User</h1>
    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah User</a>
</div>

<table class="w-full bg-white rounded shadow text-sm">
    <thead class="bg-gray-50 text-left">
        <tr>
            <th class="p-3">Nama</th>
            <th class="p-3">Email</th>
            <th class="p-3">Role</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($users as $user)
            <tr class="border-t">
                <td class="p-3">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3">{{ ucfirst($user->role) }}</td>
                <td class="p-3 space-x-2">
                    <a href="{{ route('users.edit', $user) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-3 text-gray-500">Belum ada user.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $users->links() }}</div>
@endsection