<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Staff;
use App\Models\Member;
use App\Models\LoanDetail;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');
        $loans = Loan::with('member', 'staff', 'details.book')
        ->when($search, function ($query) use ($search) {
            $query->whereHas('member', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        })
        ->whereIn('status', ['OnLoan', 'Late']) // hanya tampilkan aktif
        ->orderBy('loan_date', 'desc')
        ->get();


        // update status jadi Late jika sudah lewat due_date tapi belum returned
        foreach ($loans as $loan) {
            $dueDate = Carbon::parse($loan->due_date);

            if ($loan->status === 'OnLoan' && Carbon::now()->gt($dueDate)) {
                $loan->update(['status' => 'Late']);
            }

            if ($loan->status === 'Late') {
                $today   = Carbon::now();
                $dueDate = Carbon::parse($loan->due_date);

               $lateDays = $today->gt($dueDate) 
                ? ceil($dueDate->diffInHours($today) / 24)   // bulatkan ke atas
                : 0;


                $fine = $lateDays * 1000;

                $loan->update(['fine_amount' => $fine]);
            }

        }


        $members = Member::all();
        $books   = Book::all();
        $staffs  = Staff::all();

        return view('loans', compact('loans', 'members', 'books','staffs', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'due_date'  => 'required|date', // ✅ jatuh tempo dari input
            'books'     => 'required|array',
            'books.*.book_id' => 'required|exists:books,id',
            'books.*.quantity' => 'required|integer|min:1',
        ]);

        $loan = Loan::create([
            'member_id'   => $validated['member_id'],
            'staff_id'    => Auth::id(),
            'loan_date'   => Carbon::now(),
            'due_date'    => $validated['due_date'], // ✅ pakai input user
            'status'      => 'OnLoan',
            'fine_amount' => 0,
        ]);

        foreach ($validated['books'] as $item) {
            $book = Book::find($item['book_id']);

            if ($book->available_copies < $item['quantity']) {
                return redirect()->back()->with('error', "Stok buku {$book->title} tidak mencukupi.");
            }

            LoanDetail::create([
                'loan_id'  => $loan->id,
                'book_id'  => $item['book_id'],
                'quantity' => $item['quantity'],
            ]);

            $book->decrement('available_copies', $item['quantity']);
        }

        return redirect()->route('loans.index')->with('success', 'Transaksi peminjaman berhasil ditambahkan.');
    }

    public function show($id)
    {
        $loan = Loan::with('member', 'staff', 'details.book')->findOrFail($id);
        return response()->json($loan);
    }

    public function destroy($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

public function returnLoan($id)
{
    $loan = Loan::with('details')->findOrFail($id);

    if ($loan->status === 'Returned') {
        return redirect()->back()->with('success', 'Buku sudah dikembalikan sebelumnya.');
    }

    $today   = Carbon::now();
    $dueDate = Carbon::parse($loan->due_date);

    // ✅ telat dihitung per hari (dibulatkan ke atas)
    $lateDays = $today->gt($dueDate) 
        ? ceil($dueDate->diffInHours($today) / 24)
        : 0;

    $fine = $lateDays * 1000;

    $loan->update([
        'status'      => 'Returned',
        'return_date' => $today,
        'fine_amount' => $fine,
    ]);

    foreach ($loan->details as $detail) {
        $book = Book::find($detail->book_id);
        $book->increment('available_copies', $detail->quantity);
    }

    $message = $lateDays > 0
        ? "Pengembalian terlambat {$lateDays} hari. Denda: Rp " . number_format($fine, 0, ',', '.')
        : "Pengembalian tepat waktu, tidak ada denda.";

    return redirect()->route('loans.index')->with('success', $message);
}


}
