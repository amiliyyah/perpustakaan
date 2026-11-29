<form method="POST"
      enctype="multipart/form-data"
      action="{{ isset($book) ? route('books.update', $book) : route('books.store') }}">
    @csrf
    @if (isset($book)) @method('PUT') @endif

    @if ($errors->any())
        <ul class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    @endif

    <label class="block text-sm mb-1">Kategori</label>
    <select name="category_id" class="w-full border rounded p-2 mb-3">
        <option value="">-- pilih kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $book->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <label class="block text-sm mb-1">Judul</label>
    <input name="title" value="{{ old('title', $book->title ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Penulis</label>
    <input name="author" value="{{ old('author', $book->author ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Penerbit</label>
    <input name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Tahun Terbit</label>
    <input name="published_year" value="{{ old('published_year', $book->published_year ?? '') }}"
           class="w-full border rounded p-2 mb-3">

    <label class="block text-sm mb-1">Stok</label>
    <input type="number" name="stock" min="0" value="{{ old('stock', $book->stock ?? 0) }}"
           class="w-full border rounded p-2 mb-4">

    {{-- UBAH: input upload cover --}}
    <label class="block text-sm mb-1">Cover Buku</label>
    @if (isset($book) && $book->cover_url)
        <img src="{{ $book->cover_url }}" alt="Cover {{ $book->title }}"
             class="w-32 h-44 object-cover rounded border mb-2">
    @endif
    <input type="file" name="cover" accept="image/png,image/jpeg,image/webp"
           class="w-full border rounded p-2 mb-1">
    <p class="text-xs text-gray-500 mb-4">Format JPG/PNG/WEBP, maksimal 2 MB.
        @if (isset($book)) Kosongkan jika tidak ingin mengganti cover. @endif
    </p>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('books.index') }}" class="ml-2 text-gray-600">Batal</a>
</form>