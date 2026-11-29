<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
@if (auth()->check())
<nav class="bg-blue-700 text-white px-6 py-3 flex items-center gap-6">
    <span class="font-bold">Perpustakaan</span>
    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
    <a href="{{ route('books.index') }}" class="hover:underline">Buku</a>
    <a href="{{ route('categories.index') }}" class="hover:underline">Kategori</a>
    <a href="{{ route('members.index') }}" class="hover:underline">Anggota</a>
    <a href="{{ route('borrowings.index') }}" class="hover:underline">Peminjaman</a>
    @can('admin-only')
        <a href="{{ route('users.index') }}" class="hover:underline">User</a>
    @endcan
    <form action="{{ route('logout') }}" method="POST" class="ml-auto">
        @csrf
        <button class="bg-white text-blue-700 px-3 py-1 rounded text-sm">
            Logout ({{ auth()->user()->name }})
        </button>
    </form>
</nav>
@endif
<main class="p-6">
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>