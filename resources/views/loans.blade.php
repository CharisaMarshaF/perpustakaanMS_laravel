@extends('layouts.master')
@section('title', 'Pinjam')

@section('content')
@if(session('success'))
<div class="alert alert-secondary alert-dismissible show flex items-center mb-2" role="alert">
    <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-tw-dismiss="alert">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

<h2 class="intro-y text-lg font-medium mt-10">Loan Transactions</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <div class="text-center">
            <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#loan-modal" class="btn btn-primary ml-2">Tambah Peminjaman</a>
        </div>
        <div class="hidden md:block mx-auto text-slate-500"></div>
        <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
            <div class="w-56 relative text-slate-500">
                <form method="GET" action="{{ route('loans.index') }}" class="flex space-x-2">
                    <input type="text" name="q" class="form-control" placeholder="Cari anggota..." value="{{ $search }}">
                    <button type="submit" class="btn btn-secondary">Cari</button>
                </form>
            </div>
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
                    <th>Status</th>
                    <th>Denda</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr class="intro-x">
                    <td>{{ $loan->member->name }}</td>
                    <td>{{ $loan->staff->name ?? '-' }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->status }}</td>
                    <td>Rp {{ number_format($loan->fine_amount, 0, ',', '.') }}</td>
                    <td class="text-center flex space-x-2 justify-center">
                        <a href="javascript:;" class="text-blue-600 text-success btn-view" data-id="{{ $loan->id }}" data-tw-toggle="modal" data-tw-target="#loan-detail-modal">
                            <i data-lucide="eye" class="w-4 h-4 mr-1"></i> 
                        </a>
                       @if($loan->status !== 'Returned')
                            <button type="button" class="text-green-600 btn-return-modal" 
                                data-id="{{ $loan->id }}" 
                                data-tw-toggle="modal" 
                                data-tw-target="#loan-return-modal">
                                <i data-lucide="rotate-ccw" class="w-4 h-4 mr-1"></i>
                            </button>
                        @endif

                        <button type="button" class="text-danger btn-delete-modal" data-id="{{ $loan->id }}" data-tw-toggle="modal" data-tw-target="#loan-delete-modal">
                            <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================== MODAL TAMBAH LOAN ================== --}}
<div id="loan-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('loans.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Tambah Peminjaman</h2>
                </div>
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Anggota</label>
                        <select name="member_id" class="form-control" required>
                            <option value="">-- pilih anggota --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-12 sm:col-span-6">
                        <label class="form-label">Jatuh Tempo</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                    <div class="col-span-12">
                        <label class="form-label">Buku</label>
                        <div id="book-list">
                            <div class="flex space-x-2 mb-2 book-item">
                                <select name="books[0][book_id]" class="form-control" required>
                                    <option value="">-- pilih buku --</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}">{{ $book->title }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="books[0][quantity]" class="form-control" placeholder="Jumlah" min="1" required>
                                <button type="button" class="btn btn-danger remove-book hidden">Hapus</button>
                            </div>
                        </div>
                        <button type="button" id="add-book" class="btn btn-outline-secondary mt-2">+ Tambah Buku</button>
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================== MODAL DETAIL LOAN ================== --}}
<div id="loan-detail-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="font-medium text-base mr-auto">Detail Peminjaman</h2>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr><th>Anggota</th><td id="detail-member"></td></tr>
                        <tr><th>Petugas</th><td id="detail-staff"></td></tr>
                        <tr><th>Tgl Pinjam</th><td id="detail-loan-date"></td></tr>
                        <tr><th>Jatuh Tempo</th><td id="detail-due-date"></td></tr>
                        <tr><th>Tgl Kembali</th><td id="detail-return-date"></td></tr>
                        <tr><th>Status</th><td id="detail-status"></td></tr>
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

{{-- ================== MODAL DELETE LOAN ================== --}}
<div id="loan-delete-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="delete-form" method="POST">
                @csrf @method('DELETE')
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Hapus Peminjaman</h2>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus transaksi ini?</p>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================== MODAL RETURN LOAN ================== --}}
<div id="loan-return-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="return-form" method="POST">
                @csrf
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Konfirmasi Pengembalian</h2>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin buku sudah dikembalikan?</p>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary">Batal</button>
                    <button type="submit" class="btn btn-success">Ya, Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script untuk tambah/hapus input buku + detail loan --}}
<script>
document.getElementById('add-book').addEventListener('click', function() {
    let index = document.querySelectorAll('#book-list .book-item').length;
    let div = document.createElement('div');
    div.classList.add('flex','space-x-2','mb-2','book-item');
    div.innerHTML = `
        <select name="books[${index}][book_id]" class="form-control" required>
            <option value="">-- pilih buku --</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}">{{ $book->title }}</option>
            @endforeach
        </select>
        <input type="number" name="books[${index}][quantity]" class="form-control" placeholder="Jumlah" min="1" required>
        <button type="button" class="btn btn-danger remove-book">Hapus</button>
    `;
    document.getElementById('book-list').appendChild(div);
});

// Event delegation untuk tombol hapus buku
document.getElementById('book-list').addEventListener('click', function(e) {
    if(e.target.classList.contains('remove-book')) {
        e.target.parentElement.remove();
    }
});

// Load detail ke modal
document.querySelectorAll('.btn-view').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.dataset.id;
        fetch(`/loans/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('detail-member').innerText = data.member.name;
                document.getElementById('detail-staff').innerText = data.staff ? data.staff.name : '-';
                document.getElementById('detail-loan-date').innerText = data.loan_date;
                document.getElementById('detail-due-date').innerText = data.due_date;
                document.getElementById('detail-return-date').innerText = data.return_date ?? '-';
                document.getElementById('detail-status').innerText = data.status;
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

// Modal delete isi form action
document.querySelectorAll('.btn-delete-modal').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.dataset.id;
        let form = document.getElementById('delete-form');
        form.action = `/loans/${id}`;
    });
});

// Modal return isi form action
document.querySelectorAll('.btn-return-modal').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.dataset.id;
        let form = document.getElementById('return-form');
        form.action = `/loans/${id}/return`;
    });
});

</script>
@endsection
