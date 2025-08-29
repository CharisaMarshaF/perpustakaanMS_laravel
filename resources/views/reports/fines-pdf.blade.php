<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Denda</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
        h2, h3 { margin: 0; padding: 0; }
    </style>
</head>
<body>
    <h2>Laporan Denda Pengembalian Buku</h2>
    @if($from || $to)
        <p>Periode:
            {{ $from ? $from : '...' }} s/d {{ $to ? $to : '...' }}
        </p>
    @endif

    <table>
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
            @foreach($fines as $loan)
            <tr>
                <td>{{ $loan->member->name }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>{{ $loan->due_date }}</td>
                <td>{{ $loan->return_date }}</td>
                <td>
                    <ul>
                        @foreach($loan->details as $item)
                            <li>{{ $item->book->title }} (x{{ $item->quantity }})</li>
                        @endforeach
                    </ul>
                </td>
                <td>Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Total Denda: Rp {{ number_format($totalFine, 0, ',', '.') }}</h3>
</body>
</html>
