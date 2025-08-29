@extends('layouts.master')
@section('title', 'Publisher')

@section('content')
@if(session('success'))
<div class="alert alert-secondary alert-dismissible show flex items-center mb-2" role="alert">
    <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-tw-dismiss="alert" aria-label="Close">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

<h2 class="intro-y text-lg font-medium mt-10">Publisher List</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <div class="text-center">
            <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#publisher-modal" class="btn btn-primary btn-add">
                Tambah Publisher
            </a>
        </div>
    </div>

    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th class="text-center">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($publishers as $publisher)
                <tr>
                    <td>{{ $publisher->name }}</td>
                    <td>{{ $publisher->address }}</td>
                    <td class="table-report__action w-56">
                        <div class="flex justify-center items-center">
                            <button type="button" class="flex items-center mr-3 btn-edit"
                                data-tw-toggle="modal" data-tw-target="#publisher-modal"
                                data-id="{{ $publisher->id }}"
                                data-name="{{ $publisher->name }}"
                                data-address="{{ $publisher->address }}">
                                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> Edit
                            </button>
                            <button type="button" class="flex items-center text-danger btn-delete"
                                data-action="{{ route('publishers.destroy', $publisher->id) }}"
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
<div id="publisher-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="publisher-form" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="id" id="publisher-id">
            <div class="modal-header">
                <h2 class="font-medium text-base mr-auto" id="modal-title">Tambah Publisher</h2>
            </div>
            <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                <div class="col-span-12">
                    <label for="publisher-name" class="form-label">Nama</label>
                    <input id="publisher-name" type="text" name="name" class="form-control" required>
                </div>
                <div class="col-span-12">
                    <label for="publisher-address" class="form-label">Alamat</label>
                    <textarea id="publisher-address" name="address" class="form-control"></textarea>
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
    const publisherForm = document.querySelector('#publisher-form');
    const modalTitle = document.querySelector('#modal-title');
    const formMethod = document.querySelector('#form-method');
    const publisherIdInput = document.querySelector('#publisher-id');
    const publisherNameInput = document.querySelector('#publisher-name');
    const publisherAddressInput = document.querySelector('#publisher-address');

    document.querySelector('.btn-add').addEventListener('click', function () {
        publisherForm.action = "{{ route('publishers.store') }}";
        formMethod.value = 'POST';
        modalTitle.textContent = 'Tambah Publisher';
        publisherIdInput.value = '';
        publisherNameInput.value = '';
        publisherAddressInput.value = '';
    });

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const address = this.dataset.address || '';

            publisherForm.action = "{{ url('publishers') }}/" + id;
            formMethod.value = 'PUT';
            modalTitle.textContent = 'Edit Publisher';
            publisherIdInput.value = id;
            publisherNameInput.value = name;
            publisherAddressInput.value = address;
        });
    });
});
</script>
@endsection
