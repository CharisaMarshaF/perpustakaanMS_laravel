@extends('layouts.master')
@section('title', 'Staff')

@section('content')
@if(session('success'))
<div class="alert alert-secondary alert-dismissible show flex items-center mb-2" role="alert">
    <i data-lucide="check-circle" class="w-6 h-6 mr-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-tw-dismiss="alert" aria-label="Close">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible show flex items-start mb-2" role="alert">
    <i data-lucide="alert-triangle" class="w-6 h-6 mr-2 mt-0.5"></i>
    <div>
        <div class="font-medium">Periksa kembali input Anda:</div>
        <ul class="mt-2 list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <button type="button" class="btn-close ml-auto" data-tw-dismiss="alert" aria-label="Close">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
@endif

<h2 class="intro-y text-lg font-medium mt-10">Staff List</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#staff-modal" class="btn btn-primary btn-add">Tambah Staff</a>
    </div>

    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Staff</th>
                    <th class="text-center">Username</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Phone</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Join Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                <tr class="intro-x">
                    <td>{{ $staff->name }}</td>
                    <td class="text-center">{{ $staff->username }}</td>
                    <td class="text-center">{{ $staff->role }}</td>
                    <td class="text-center">{{ $staff->phone }}</td>
                    <td class="text-center">{{ $staff->email }}</td>
                    <td class="text-center">{{ $staff->join_date }}</td>
                    <td class="table-report__action w-56">
                        <div class="flex justify-center items-center">
                            <button type="button" class="flex items-center mr-3 btn-edit"
                                data-tw-toggle="modal" data-tw-target="#staff-modal"
                                data-id="{{ $staff->id }}"
                                data-name="{{ $staff->name }}"
                                data-username="{{ $staff->username }}"
                                data-role="{{ $staff->role }}"
                                data-phone="{{ $staff->phone }}"
                                data-email="{{ $staff->email }}">
                                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> Edit
                            </button>

                            <button type="button" class="flex items-center text-danger btn-delete"
                                data-action="{{ route('staff.destroy', $staff->id) }}"
                                data-tw-toggle="modal" data-tw-target="#delete-confirmation-modal">
                                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data staff.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit Staff -->
<div id="staff-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="staff-form" method="POST"
              data-store-url="{{ route('staff.store') }}"
              data-update-base="{{ url('staff') }}">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="id" id="staff-id">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto" id="modal-title">Tambah Staff</h2>
                </div>
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                    <div class="col-span-12">
                        <label class="form-label">Name</label>
                        <input id="staff-name" name="name" type="text" class="form-control" required>
                    </div>
                    <div class="col-span-12">
                        <label class="form-label">Username</label>
                        <input id="staff-username" name="username" type="text" class="form-control" required>
                    </div>
                    <div class="col-span-12">
                        <label class="form-label">Password <small class="text-slate-500">(kosongkan jika tidak diubah)</small></label>
                        <input id="staff-password" name="password" type="password" class="form-control">
                    </div>
                    <div class="col-span-12">
                        <label class="form-label">Role</label>
                        <select id="staff-role" name="role" class="form-control">
                            <option value="Admin">Admin</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-span-12">
                        <label class="form-label">Phone</label>
                        <input id="staff-phone" name="phone" type="text" class="form-control">
                    </div>
                    <div class="col-span-12">
                        <label class="form-label">Email</label>
                        <input id="staff-email" name="email" type="email" class="form-control">
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-20 mr-1">Cancel</button>
                    <button type="submit" class="btn btn-primary w-20">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Delete -->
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

<form id="delete-form" method="POST" class="hidden">@csrf @method('DELETE')</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let deleteAction = '';
    const deleteForm = document.getElementById('delete-form');

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function () {
            deleteAction = this.dataset.action;
        });
    });

    document.querySelector('.btn-confirm-delete').addEventListener('click', function () {
        deleteForm.action = deleteAction;
        deleteForm.submit();
    });

    const staffForm = document.getElementById('staff-form');
    const modalTitle = document.getElementById('modal-title');
    const methodInput = document.getElementById('form-method');

    const idInput = document.getElementById('staff-id');
    const nameInput = document.getElementById('staff-name');
    const usernameInput = document.getElementById('staff-username');
    const passwordInput = document.getElementById('staff-password');
    const roleInput = document.getElementById('staff-role');
    const phoneInput = document.getElementById('staff-phone');
    const emailInput = document.getElementById('staff-email');

    document.querySelector('.btn-add').addEventListener('click', function () {
        staffForm.action = staffForm.dataset.storeUrl;
        methodInput.value = 'POST';
        modalTitle.textContent = 'Tambah Staff';
        idInput.value = '';
        nameInput.value = '';
        usernameInput.value = '';
        passwordInput.value = '';
        roleInput.value = 'Staff';
        phoneInput.value = '';
        emailInput.value = '';
    });

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            staffForm.action = staffForm.dataset.updateBase + '/' + id;
            methodInput.value = 'PUT';
            modalTitle.textContent = 'Edit Staff';
            idInput.value = id;
            nameInput.value = this.dataset.name || '';
            usernameInput.value = this.dataset.username || '';
            passwordInput.value = '';
            roleInput.value = this.dataset.role || 'Staff';
            phoneInput.value = this.dataset.phone || '';
            emailInput.value = this.dataset.email || '';
        });
    });
});
</script>
@endsection
