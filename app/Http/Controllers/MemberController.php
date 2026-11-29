<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('member_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members'));
    }

    public function show(Member $member)
    {
        $member->load(['borrowings' => fn ($q) => $q->latest()]);

        return view('members.show', compact('member'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:members,email',
            'phone' => 'nullable|max:20',
            'address' => 'nullable|string',
        ]);

        $next = (int) Member::max('id') + 1;
        do {
            $number = 'MBR-' . str_pad($next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while (Member::where('member_number', $number)->exists());

        $validated['member_number'] = $number;

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Anggota ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:members,email,' . $member->id,
            'phone' => 'nullable|max:20',
            'address' => 'nullable|string',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Anggota diubah.');
    }

    public function destroy(Member $member)
    {
        if ($member->borrowings()->exists()) {
            return back()->with('error', 'Anggota punya riwayat peminjaman, tidak bisa dihapus.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Anggota dihapus.');
    }
}