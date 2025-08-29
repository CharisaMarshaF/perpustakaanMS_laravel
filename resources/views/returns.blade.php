@extends('layouts.master')
@section('title', 'Kembalian')

@section('content')
@if(session('success'))
<div class="alert alert-secondary alert-dismissible show flex items-center mb-2" role="alert">
    <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-tw-dismiss="alert">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

<h2 class="intro-y text-lg font-medium mt-10">Pengembalian Buku</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
            <form method="GET" action="{{ route('returns.index') }}" class="flex space-x-2">
                <input type="text" name="q" class="form-control" placeholder="Cari anggota..." value="{{ $search }}">
                <input type="date" name="from" class="form-control" value="{{ $from }}">
                <input type="date" name="to" class="form-control" value="{{ $to }}">
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>
        </div>
    </div>

    <div class="intro-y col-span-12 overflow-auto">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                    <th class="text-center">Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returns as $loan)
                <tr class="intro-x">
                    <td>{{ $loan->member->name }}</td>
                    <td>{{ $loan->staff->name ?? '-' }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->return_date }}</td>
                    <td>Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <a href="javascript:;" class="text-blue-600 btn-view" data-id="{{ $loan->id }}" data-tw-toggle="modal" data-tw-target="#return-detail-modal">
                            <i data-lucide="eye" class="w-4 h-4 mr-1"></i> 
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Belum ada pengembalian.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $returns->links() }}
        </div>
    </div>
</div>

{{-- ================== MODAL DETAIL RETURN ================== --}}
<div id="return-detail-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="font-medium text-base mr-auto">Detail Pengembalian</h2>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr><th>Anggota</th><td id="detail-member"></td></tr>
                        <tr><th>Petugas</th><td id="detail-staff"></td></tr>
                        <tr><th>Tgl Pinjam</th><td id="detail-loan-date"></td></tr>
                        <tr><th>Jatuh Tempo</th><td id="detail-due-date"></td></tr>
                        <tr><th>Tgl Kembali</th><td id="detail-return-date"></td></tr>
                        <tr><th>Denda</th><td id="detail-fine"></td></tr>
                    </tbody>
                </table>
                <h4 class="mt-4 font-bold">Daftar Buku</h4>
                <ul id="detail-books" class="list-disc ml-5"></ul>
            </div>
            <div class="modal-footer text-right">
                <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-view').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.dataset.id;
        fetch(`/returns/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('detail-member').innerText = data.member.name;
                document.getElementById('detail-staff').innerText = data.staff ? data.staff.name : '-';
                document.getElementById('detail-loan-date').innerText = data.loan_date;
                document.getElementById('detail-due-date').innerText = data.due_date;
                document.getElementById('detail-return-date').innerText = data.return_date ?? '-';
                document.getElementById('detail-fine').innerText = "Rp " + new Intl.NumberFormat().format(data.fine_amount);

                let list = document.getElementById('detail-books');
                list.innerHTML = "";
                data.details.forEach(item => {
                    let li = document.createElement('li');
                    li.textContent = `${item.book.title} (x${item.quantity})`;
                    list.appendChild(li);
                });
            });
    });
});
</script>
@endsection
