@extends('layouts.master')
@section('title', 'Kategori')

@section('content')
@if(session('success'))
<div class="alert alert-secondary alert-dismissible show flex items-center mb-2" role="alert">
    <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-tw-dismiss="alert" aria-label="Close">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

<h2 class="intro-y text-lg font-medium mt-10">Category List</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <div class="text-center">
            <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#category-modal" class="btn btn-primary btn-add">
                Tambah Category
            </a>
        </div>
    </div>

    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th class="text-center">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td>{{ $category->category_name }}</td>
                    <td class="table-report__action w-56">
                        <div class="flex justify-center items-center">
                            <button type="button" class="flex items-center mr-3 btn-edit"
                                data-tw-toggle="modal" data-tw-target="#category-modal"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->category_name }}">
                                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> Edit
                            </button>
                            <button type="button" class="flex items-center text-danger btn-delete"
                                data-action="{{ route('categories.destroy', $category->id) }}"
                                data-tw-toggle="modal" data-tw-target="#delete-confirmation-modal">
                                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah/Edit --}}
<div id="category-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="category-form" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="id" id="category-id">
            <div class="modal-header">
                <h2 class="font-medium text-base mr-auto" id="modal-title">Tambah Category</h2>
            </div>
            <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                <div class="col-span-12">
                    <label for="category-name" class="form-label">Nama Kategori</label>
                    <input id="category-name" type="text" name="category_name" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-20 mr-1">Cancel</button>
                <button type="submit" class="btn btn-primary w-20">Simpan</button>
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

    // Delete
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            deleteAction = this.dataset.action;
        });
    });
    document.querySelector('.btn-confirm-delete').addEventListener('click', function () {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteAction;

        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = '{{ csrf_token() }}';

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        form.appendChild(token);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    });

    // Tambah/Edit
    const categoryForm = document.querySelector('#category-form');
    const modalTitle = document.querySelector('#modal-title');
    const formMethod = document.querySelector('#form-method');
    const categoryIdInput = document.querySelector('#category-id');
    const categoryNameInput = document.querySelector('#category-name');

    document.querySelector('.btn-add').addEventListener('click', function () {
        categoryForm.action = "{{ route('categories.store') }}";
        formMethod.value = 'POST';
        modalTitle.textContent = 'Tambah Category';
        categoryIdInput.value = '';
        categoryNameInput.value = '';
    });

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name;

            categoryForm.action = "{{ url('categories') }}/" + id;
            formMethod.value = 'PUT';
            modalTitle.textContent = 'Edit Category';
            categoryIdInput.value = id;
            categoryNameInput.value = name;
        });
    });
});
</script>
@endsection
