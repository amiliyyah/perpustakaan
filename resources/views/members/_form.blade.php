<form method="POST"
      action="{{ isset($member) ? route('members.update', $member) : route('members.store') }}">
    @csrf
    @if (isset($member)) @method('PUT') @endif

    @if ($errors->any())
        <ul class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    @endif

    @if (isset($member))
        <p class="text-sm text-gray-500 mb-3">No. Anggota: <strong>{{ $member->member_number }}</strong></p>
    @endif

    <label class="block text-sm mb-1">Nama</label>
    <input name="name" value="{{ old('name', $member->name ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $member->email ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Telepon</label>
    <input name="phone" value="{{ old('phone', $member->phone ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Alamat</label>
    <textarea name="address" rows="3"
              class="w-full border rounded p-2 mb-4">{{ old('address', $member->address ?? '') }}</textarea>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('members.index') }}" class="ml-2 text-gray-600">Batal</a>
</form>