<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;

class HomeController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'totalTitles' => Book::count(),
            'totalStock' => Book::sum('stock'),
            'totalMembers' => Member::count(),
            'totalBorrowed' => Borrowing::where('status', 'borrowed')->count(),
        ]);
    }
}