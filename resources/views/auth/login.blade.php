@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow p-8 mt-10">
    <h1 class="text-2xl font-bold mb-6">Login Perpustakaan</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ $errors->first('email') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label class="block mb-2 text-sm font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               class="w-full border rounded p-2 mb-4" required>

        <label class="block mb-2 text-sm font-medium">Password</label>
        <input type="password" name="password"
               class="w-full border rounded p-2 mb-6" required>

        <button class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
            Login
        </button>
    </form>
</div>
@endsection