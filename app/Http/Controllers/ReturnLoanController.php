<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReturnLoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['member','staff','details.book'])
            ->where('status', 'Returned');

        // 🔍 Filter nama anggota
        if ($request->filled('q')) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%');
            });
        }

        // 🔍 Filter tanggal (rentang waktu return_date)
        if ($request->filled('from') && $request->filled('to')) {
            $from = Carbon::parse($request->from)->startOfDay();
            $to   = Carbon::parse($request->to)->endOfDay();
            $query->whereBetween('return_date', [$from, $to]);
        } elseif ($request->filled('from')) {
            $query->whereDate('return_date', '>=', $request->from);
        } elseif ($request->filled('to')) {
            $query->whereDate('return_date', '<=', $request->to);
        }

        $returns = $query->latest()->paginate(10);

        return view('returns', [
            'returns' => $returns,
            'search'  => $request->q,
            'from'    => $request->from,
            'to'      => $request->to,
        ]);
    }

    public function show($id)
    {
        $loan = Loan::with(['member','staff','details.book'])->findOrFail($id);
        return response()->json($loan);
    }
}
