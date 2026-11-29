<form method="POST"
      action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">
    @csrf
    @if (isset($user)) @method('PUT') @endif

    @if ($errors->any())
        <ul class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    @endif

    <label class="block text-sm mb-1">Nama</label>
    <input name="name" value="{{ old('name', $user->name ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">
        Password {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}
    </label>
    <input type="password" name="password" class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Role</label>
    <select name="role" class="w-full border rounded p-2 mb-4">
        @foreach (['admin' => 'Admin', 'petugas' => 'Petugas'] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user->role ?? '') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('users.index') }}" class="ml-2 text-gray-600">Batal</a>
</form>