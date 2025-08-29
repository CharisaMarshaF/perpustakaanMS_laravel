<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;

class LoanReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['member', 'staff', 'details.book']);

        // filter status kalau ada
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // filter tanggal (harian/bulanan/tahunan)
        if ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->from)->startOfDay();
            $to   = Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('loan_date', [$from, $to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('loan_date', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('loan_date', '<=', $request->to);
        }

        $loans = $query->latest()->paginate(10);

        return view('reports.loans', [
            'loans'  => $loans,
            'status' => $request->status,
            'from'   => $request->from,
            'to'     => $request->to,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $query = Loan::with(['member', 'staff', 'details.book']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->from)->startOfDay();
            $to   = Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('loan_date', [$from, $to]);
        }

        $loans = $query->latest()->get();

        $pdf = PDF::loadView('reports.loans-pdf', [
            'loans'  => $loans,
            'status' => $request->status,
            'from'   => $request->from,
            'to'     => $request->to,
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan_peminjaman.pdf');
    }
}
