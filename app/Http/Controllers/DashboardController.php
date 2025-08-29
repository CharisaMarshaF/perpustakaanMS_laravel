<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total anggota
        $totalMembers = Member::count();

        // Total pinjaman
        $totalLoans = Loan::count();
$totalBooks = Book::count();

        // Total pengembalian terlambat / denda
        $totalFines = Loan::where('fine_amount', '>', 0)->sum('fine_amount');

        // Pinjaman bulan ini (chart)
        $loansPerMonth = [];
        for ($m = 1; $m <= 12; $m++) {
            $loansPerMonth[] = Loan::whereMonth('loan_date', $m)->count();
        }

        // Pinjaman terbaru
        $latestLoans = Loan::with(['member', 'details.book'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalMembers' => $totalMembers,
            'totalLoans'   => $totalLoans,
            'totalFines'   => $totalFines,
            'totalBooks'   => $totalBooks, // <- tambah ini

            'loansPerMonth'=> $loansPerMonth,
            'latestLoans'  => $latestLoans,
        ]);
    }
}
