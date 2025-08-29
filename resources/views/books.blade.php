@extends('layouts.master')
@section('title', 'Buku')

@section('content')
@if(session('success'))
<div class="alert alert-secondary alert-dismissible show flex items-center mb-2" role="alert">
    <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-tw-dismiss="alert" aria-label="Close">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

<h2 class="intro-y text-lg font-medium mt-10">Book List</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <div class="text-center">
            <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#book-modal" class="btn btn-primary btn-add">
                Tambah Book
            </a>
        </div>
    </div>

    @foreach($books as $book)
    <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-3">
        <div class="box">
            <div class="p-5">
                <div class="h-40 2xl:h-56 image-fit rounded-md overflow-hidden before:block before:absolute before:w-full before:h-full before:top-0 before:left-0 before:z-10 before:bg-gradient-to-t before:from-black before:to-black/10">
                    <img alt="{{ $book->title }}" class="rounded-md" 
                        src="{{ $book->cover_image ? asset('storage/'.$book->cover_image) : asset('images/no-cover.jpg') }}">
                    <div class="absolute bottom-0 text-white px-5 pb-6 z-10">
                        <a href="javascript:;" class="block font-medium text-base">{{ $book->title }}</a>
                        <span class="text-white/90 text-xs mt-3">{{ $book->author->name }} - {{ $book->publisher->name }}</span>
                    </div>
                </div>
                <div class="text-slate-600 dark:text-slate-500 mt-5">
                    <div class="flex items-center">
                        <i data-lucide="link" class="w-4 h-4 mr-2"></i> ISBN: {{ $book->isbn ?? '-' }}
                    </div>
                    <div class="flex items-center mt-2">
                        <i data-lucide="layers" class="w-4 h-4 mr-2"></i> Stock: {{ $book->available_copies }}/{{ $book->total_copies }}
                    </div>
                    <div class="flex items-center mt-2">
                        <i data-lucide="check-square" class="w-4 h-4 mr-2"></i> Status: {{ $book->status }}
                    </div>
                </div>
            </div>
            <div class="flex justify-center lg:justify-end items-center p-5 border-t border-slate-200/60 dark:border-darkmode-400">
                <button class="flex items-center mr-3 btn-edit" 
                    data-tw-toggle="modal" 
                    data-tw-target="#book-modal"
                    data-id="{{ $book->id }}"
                    data-title="{{ $book->title }}"
                    data-isbn="{{ $book->isbn }}"
                    data-author="{{ $book->author_id }}"
                    data-publisher="{{ $book->publisher_id }}"
                    data-category="{{ $book->category_id }}"
                    data-year="{{ $book->year_published }}"
                    data-total="{{ $book->total_copies }}"
                    data-available="{{ $book->available_copies }}"
                    data-location="{{ $book->location }}"
                    data-status="{{ $book->status }}">
                    <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> Edit
                </button>
                <button class="flex items-center text-danger btn-delete"
                    data-action="{{ route('books.destroy', $book->id) }}"
                    data-tw-toggle="modal" data-tw-target="#delete-confirmation-modal">
                    <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Modal Tambah/Edit Book --}}
<div id="book-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="book-form" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="id" id="book-id">
            <div class="modal-header">
                <h2 class="font-medium text-base mr-auto" id="modal-title">Tambah Book</h2>
            </div>
            <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                <div class="col-span-12">
                    <label class="form-label">Title</label>
                    <input id="book-title" type="text" name="title" class="form-control" required>
                </div>
                <div class="col-span-6">
                    <label class="form-label">ISBN</label>
                    <input id="book-isbn" type="text" name="isbn" class="form-control">
                </div>
                <div class="col-span-6">
                    <label class="form-label">Year</label>
                    <input id="book-year" type="number" name="year_published" class="form-control">
                </div>
                <div class="col-span-6">
                    <label class="form-label">Author</label>
                    <select id="book-author" name="author_id" class="form-control">
                        @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-6">
                    <label class="form-label">Publisher</label>
                    <select id="book-publisher" name="publisher_id" class="form-control">
                        @foreach($publishers as $publisher)
                        <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-6">
                    <label class="form-label">Category</label>
                    <select id="book-category" name="category_id" class="form-control">
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-6">
                    <label class="form-label">Location</label>
                    <input id="book-location" type="text" name="location" class="form-control">
                </div>
                <div class="col-span-6">
                    <label class="form-label">Total Copies</label>
                    <input id="book-total" type="number" name="total_copies" class="form-control">
                </div>
                <div class="col-span-6">
                    <label class="form-label">Available Copies</label>
                    <input id="book-available" type="number" name="available_copies" class="form-control">
                </div>
                <div class="col-span-6">
                    <label class="form-label">Status</label>
                    <select id="book-status" name="status" class="form-control">
                        <option value="Available">Available</option>
                        <option value="NotAvailable">Not Available</option>
                    </select>
                </div>
                <div class="col-span-12">
                    <label class="form-label">Cover Image</label>
                    <input type="file" name="cover_image" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-20 mr-1">Cancel</button>
                <button type="submit" class="btn btn-primary w-20">Save</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Delete --}}
<div id="delete-confirmation-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="p-5 text-center">
                    <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
                    <div class="text-3xl mt-5">Are you sure?</div>
                    <div class="text-slate-500 mt-2">Data akan dihapus permanen.</div>
                </div>
                <div class="px-5 pb-8 text-center">
                    <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancel</button>
                    <button type="button" class="btn btn-danger w-24 btn-confirm-delete">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let deleteAction = '';

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            deleteAction = this.dataset.action;
        });
    });

    document.querySelector('.btn-confirm-delete').addEventListener('click', function () {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteAction;

        form.innerHTML = `
            @csrf
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    });

    const bookForm = document.querySelector('#book-form');
    const modalTitle = document.querySelector('#modal-title');
    const formMethod = document.querySelector('#form-method');

    // Tambah Book
    document.querySelector('.btn-add').addEventListener('click', function () {
        bookForm.action = "{{ route('books.store') }}";
        formMethod.value = 'POST';
        modalTitle.textContent = 'Tambah Book';
        bookForm.reset();
    });

    // Edit Book
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            const data = this.dataset;
            bookForm.action = "{{ url('books') }}/" + data.id;
            formMethod.value = 'PUT';
            modalTitle.textContent = 'Edit Book';
            document.querySelector('#book-id').value = data.id;
            document.querySelector('#book-title').value = data.title;
            document.querySelector('#book-isbn').value = data.isbn;
            document.querySelector('#book-year').value = data.year;
            document.querySelector('#book-author').value = data.author;
            document.querySelector('#book-publisher').value = data.publisher;
            document.querySelector('#book-category').value = data.category;
            document.querySelector('#book-location').value = data.location;
            document.querySelector('#book-total').value = data.total;
            document.querySelector('#book-available').value = data.available;
            document.querySelector('#book-status').value = data.status;
        });
    });
});
</script>
@endsection
