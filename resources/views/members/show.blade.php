@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="max-w-2xl bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">{{ $member->name }} ({{ $member->member_number }})</h1>
    <p><strong>Email:</strong> {{ $member->email ?? '-' }}</p>
    <p><strong>Telepon:</strong> {{ $member->phone ?? '-' }}</p>
    <p><strong>Alamat:</strong> {{ $member->address ?? '-' }}</p>

    <h2 class="font-semibold mt-6 mb-2">Riwayat Peminjaman</h2>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="p-2">Tgl Pinjam</th>
                <th class="p-2">Due Date</th>
                <th class="p-2">Tgl Kembali</th>
                <th class="p-2">Status</th>
                <th class="p-2"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($member->borrowings as $borrowing)
                <tr class="border-t">
                    <td class="p-2">{{ $borrowing->borrowed_at->format('d-m-Y') }}</td>
                    <td class="p-2">{{ $borrowing->due_date->format('d-m-Y') }}</td>
                    <td class="p-2">{{ $borrowing->returned_at?->format('d-m-Y') ?? '-' }}</td>
                    <td class="p-2">{{ $borrowing->status }}</td>
                    <td class="p-2">
                        <a href="{{ route('borrowings.show', $borrowing) }}" class="text-blue-600">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-2 text-gray-500">Belum ada peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('members.index') }}" class="inline-block mt-4 text-blue-600">← Kembali</a>
</div>
@endsection