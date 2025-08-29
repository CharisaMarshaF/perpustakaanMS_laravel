@extends('layouts.master')
@section('title', 'Denda Pengembalian Buku')

@section('content')
<h2 class="intro-y text-lg font-medium mt-10">Laporan Denda Pengembalian Buku</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <form method="GET" action="{{ route('reports.fines') }}" class="flex space-x-2">
            <input type="text" name="q" class="form-control" placeholder="Cari anggota..." value="{{ $search }}">
            <input type="date" name="from" class="form-control" value="{{ $from }}">
            <input type="date" name="to" class="form-control" value="{{ $to }}">
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
        <div class="justify-end">
        <a href="{{ route('reports.fines.pdf', request()->all()) }}" class="btn btn-primary ml-3">Cetak PDF</a>

        </div>

    </div>

    <div class="intro-y col-span-12 overflow-auto">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Buku</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fines as $loan)
                <tr class="intro-x">
                    <td>{{ $loan->member->name }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->return_date }}</td>
                    <td>
                        <ul class="list-disc ml-5">
                            @foreach($loan->details as $item)
                                <li>{{ $item->book->title }} (x{{ $item->quantity }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">Tidak ada data denda.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $fines->links() }}
        </div>
    </div>
</div>

{{-- Total Denda --}}
<div class="intro-y box mt-5 p-5">
    <h3 class="font-medium text-lg">Total Denda</h3>
    <p class="mt-2 text-xl font-bold text-red-600">Rp {{ number_format($totalFine, 0, ',', '.') }}</p>
</div>
@endsection
