<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }

    public function create()
    {
        return view('books.create', ['categories' => Category::all()]);
    }

    // ===== UBAH 1: store =====
    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Category::all(),
        ]);
    }

    // ===== UBAH 2: update =====
    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            // hapus cover lama kalau ada
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku diubah.');
    }

    // ===== UBAH 3: destroy =====
    public function destroy(Book $book)
    {
        if ($book->borrowingDetails()
            ->whereHas('borrowing', fn ($q) => $q->where('status', 'borrowed'))
            ->exists()) {
            return back()->with('error', 'Buku sedang dipinjam, tidak bisa dihapus.');
        }

        if ($book->borrowingDetails()->exists()) {
            return back()->with('error', 'Buku punya riwayat peminjaman, tidak bisa dihapus.');
        }

        // hapus file cover dari storage
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku dihapus.');
    }

    // ===== UBAH 4: validated =====
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'published_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'stock' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // file cover disimpan terpisah di store/update, jadi dibuang dari array ini
        unset($data['cover']);

        return $data;
    }
}