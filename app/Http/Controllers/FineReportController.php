<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF; // ← pakai alias dari DomPDF

class FineReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['member','details.book'])
            ->where('status', 'Returned')
            ->where('fine_amount', '>', 0);

        if ($request->filled('q')) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->from)->startOfDay();
            $to   = Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('return_date', [$from, $to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('return_date', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('return_date', '<=', $request->to);
        }

        $fines = $query->latest()->paginate(10);
        $totalFine = $query->sum('fine_amount');

        return view('reports.fines', [
            'fines'     => $fines,
            'totalFine' => $totalFine,
            'search'    => $request->q,
            'from'      => $request->from,
            'to'        => $request->to,
        ]);
    }

public function exportPdf(Request $request)
{
    $query = Loan::with(['member','details.book'])
        ->where('status', 'Returned')
        ->where('fine_amount', '>', 0);

    if ($request->filled('q')) {
        $query->whereHas('member', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->q . '%');
        });
    }

    // ✅ Samakan logika filter tanggal dengan index()
    if ($request->filled('from') && $request->filled('to')) {
        $from = Carbon::parse($request->from)->startOfDay();
        $to   = Carbon::parse($request->to)->endOfDay();
        $query->whereBetween('return_date', [$from, $to]);
    } elseif ($request->filled('from')) {
        $query->whereDate('return_date', '>=', $request->from);
    } elseif ($request->filled('to')) {
        $query->whereDate('return_date', '<=', $request->to);
    }

    $fines = $query->latest()->get();
    $totalFine = $query->sum('fine_amount');

    $pdf = PDF::loadView('reports.fines-pdf', [
        'fines'     => $fines,
        'totalFine' => $totalFine,
        'from'      => $request->from,
        'to'        => $request->to,
    ])->setPaper('A4', 'portrait');

    return $pdf->download('laporan_denda.pdf');
}

}
