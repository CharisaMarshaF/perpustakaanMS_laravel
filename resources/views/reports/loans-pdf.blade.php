<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h3 style="text-align:center;">Laporan Peminjaman Buku</h3>
    @if ($from && $to)
        <p>Periode: {{ $from }} s/d {{ $to }}</p>
    @elseif ($from)
        <p>Mulai: {{ $from }}</p>
    @elseif ($to)
        <p>Sampai: {{ $to }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Jumlah Buku</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($loans as $loan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $loan->member->name }}</td>
                <td>{{ $loan->staff->name ?? '-' }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>{{ $loan->due_date }}</td>
                <td>{{ $loan->status }}</td>
                <td>{{ $loan->details->sum('quantity') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
