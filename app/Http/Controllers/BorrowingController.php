<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->search, function ($q, $search) {
                $q->whereHas('member', fn ($m) => $m->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'user', 'details.book']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function create()
    {
        return view('borrowings.create', [
            'members' => Member::orderBy('name')->get(),
            'books' => Book::where('stock', '>', 0)->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'qty' => 'required|array',
            'qty.*' => 'nullable|integer|min:0',
        ]);

        $items = collect($validated['qty'])
            ->map(fn ($q) => (int) $q)
            ->filter(fn ($q) => $q > 0);

        if ($items->isEmpty()) {
            return back()->withInput()
                ->withErrors(['qty' => 'Isi jumlah minimal 1 untuk setidaknya satu buku.']);
        }

        $books = Book::whereIn('id', $items->keys())->get();

        foreach ($books as $book) {
            if ($book->stock < $items[$book->id]) {
                return back()->withInput()->with(
                    'error',
                    "Stok buku {$book->title} tidak cukup (tersedia {$book->stock}, diminta {$items[$book->id]})."
                );
            }
        }

        DB::transaction(function () use ($validated, $books, $items) {
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'borrowed_at' => now()->toDateString(),
                'due_date' => now()->addWeek()->toDateString(),
                'status' => 'borrowed',
            ]);

            foreach ($books as $book) {
                $qty = $items[$book->id];
                $borrowing->details()->create([
                    'book_id' => $book->id,
                    'qty' => $qty,
                ]);
                $book->decrement('stock', $qty);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman tercatat. Due date 7 hari.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Peminjaman ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'status' => 'returned',
                'returned_at' => now()->toDateString(),
            ]);

            foreach ($borrowing->details as $detail) {
                $detail->book->increment('stock', $detail->qty);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Pengembalian tercatat.');
    }
}