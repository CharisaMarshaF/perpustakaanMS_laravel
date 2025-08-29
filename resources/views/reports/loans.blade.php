@extends('layouts.master')
@section('title', 'Rekap Peminjaman Buku')

@section('content')
<h2 class="intro-y text-lg font-medium mt-10">Laporan Peminjaman Buku</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <form method="GET" action="{{ route('reports.loans') }}" class="flex space-x-2">
            {{-- Cari anggota --}}
            <input type="text" name="q" class="form-control" placeholder="Cari anggota..."
                   value="{{ request('q') }}">

            {{-- Status --}}
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="OnLoan" {{ request('status') == 'OnLoan' ? 'selected' : '' }}>On Loan</option>
                <option value="Late" {{ request('status') == 'Late' ? 'selected' : '' }}>Late</option>
                <option value="Returned" {{ request('status') == 'Returned' ? 'selected' : '' }}>Returned</option>
            </select>

            {{-- Rentang tanggal --}}
            <input type="date" name="from" class="form-control" value="{{ $from }}">
            <input type="date" name="to" class="form-control" value="{{ $to }}">

            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>

        <div class="ml-auto">
            <a href="{{ route('reports.loans.pdf', request()->all()) }}" class="btn btn-primary ml-3">Cetak PDF</a>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="intro-y col-span-12 overflow-auto mt-5">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Buku</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr class="intro-x">
                    <td>{{ $loan->member->name }}</td>
                    <td>{{ $loan->staff->name ?? '-' }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->return_date ?? '-' }}</td>
                    <td>
                        <span class="px-2 py-1 rounded 
                            {{ $loan->status == 'On Loan' ? 'bg-yellow-200 text-yellow-800' : 
                               ($loan->status == 'Late' ? 'bg-red-200 text-red-800' : 'bg-green-200 text-green-800') }}">
                            {{ $loan->status }}
                        </span>
                    </td>
                    <td>
                        <ul class="list-disc ml-5">
                            @foreach($loan->details as $item)
                                <li>{{ $item->book->title }} (x{{ $item->quantity }})</li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Tidak ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection
