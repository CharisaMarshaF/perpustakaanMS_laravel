@extends('layouts.master')
@section('title', 'Member')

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

<h2 class="intro-y text-lg font-medium mt-10">Member List</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#member-modal" class="btn btn-primary btn-add">Tambah Member</a>
    </div>

    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Alamat</th>
                    <th class="text-center">Gender</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Phone</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr class="intro-x">
                    <td class="!py-3.5">
                        <div class="flex items-center">
                            <div class="w-9 h-9 image-fit zoom-in">
                                <img alt="{{ $member->name }}" class="rounded-lg border-white shadow-md tooltip"
                                     src="{{ $member->photo ? asset('storage/'.$member->photo) : asset('dist/images/profile-11.jpg') }}"
                                     title="Joined at {{ $member->join_date }}">
                            </div>
                            <div class="ml-4">
                                <a href="javascript:;" class="font-medium whitespace-nowrap">{{ $member->name }}</a>
                                <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5">{{ $member->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text">{{ $member->address }}</td>
                    <td class="text-center capitalize">{{ $member->gender === 'M' ? 'Male' : 'Female' }}</td>
                    <td class="w-40">
                        <div class="flex items-center justify-center {{ $member->status === 'Active' ? 'text-success' : 'text-danger' }}">
                            <i data-lucide="{{ $member->status === 'Active' ? 'check-square' : 'x-square' }}" class="w-4 h-4 mr-2"></i> {{ $member->status }}
                        </div>
                    </td>
                    <td class="text-center">{{ $member->phone }}</td>
                    <td class="table-report__action w-56">
                        <div class="flex justify-center items-center">
                            <button type="button" class="flex items-center mr-3 btn-edit"
                                data-tw-toggle="modal" data-tw-target="#member-modal"
                                data-id="{{ $member->id }}"
                                data-name="{{ $member->name }}"
                                data-gender="{{ $member->gender }}"
                                data-dob="{{ $member->dob }}"
                                data-address="{{ $member->address }}"
                                data-phone="{{ $member->phone }}"
                                data-email="{{ $member->email }}"
                                data-status="{{ $member->status }}"
                                data-photo="{{ $member->photo ? asset('storage/'.$member->photo) : asset('dist/images/profile-11.jpg') }}">
                                <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> Edit
                            </button>

                            <button type="button" class="flex items-center text-danger btn-delete"
                                data-action="{{ route('members.destroy', $member->id) }}"
                                data-tw-toggle="modal" data-tw-target="#delete-confirmation-modal">
                                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data member.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit Member -->
<div id="member-modal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="member-form" method="POST" enctype="multipart/form-data"
              data-store-url="{{ route('members.store') }}"
              data-update-base="{{ url('members') }}">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="id" id="member-id">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto" id="modal-title">Tambah Member</h2>
                </div>
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                    <div class="col-span-12">
                        <label for="member-name" class="form-label">Name</label>
                        <input id="member-name" name="name" type="text" class="form-control" required>
                    </div>
                    <div class="col-span-12">
                        <label for="member-gender" class="form-label">Gender</label>
                        <select id="member-gender" name="gender" class="form-control" required>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                        </select>
                    </div>
                    <div class="col-span-12">
                        <label for="member-dob" class="form-label">Date of Birth</label>
                        <input id="member-dob" name="dob" type="date" class="form-control">
                    </div>
                    <div class="col-span-12">
                        <label for="member-address" class="form-label">Address</label>
                        <textarea id="member-address" name="address" class="form-control"></textarea>
                    </div>
                    <div class="col-span-12">
                        <label for="member-phone" class="form-label">Phone</label>
                        <input id="member-phone" name="phone" type="text" class="form-control">
                    </div>
                    <div class="col-span-12">
                        <label for="member-email" class="form-label">Email</label>
                        <input id="member-email" name="email" type="email" class="form-control">
                    </div>

                    {{-- join_date & card_number otomatis di server, jadi tidak dimunculkan --}}

                    <div class="col-span-12">
                        <label for="member-status" class="form-label">Status</label>
                        <select id="member-status" name="status" class="form-control" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-span-12">
                        <label class="form-label">Photo</label>
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 image-fit">
                                <img id="photo-preview" class="rounded-lg border shadow" src="" alt="preview">
                            </div>
                            <input id="member-photo" name="photo" type="file" class="form-control">
                        </div>
                        <small class="text-slate-500">Optional. JPG/PNG maks 2MB.</small>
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

<!-- Modal Konfirmasi Delete (global) -->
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

<!-- Form Delete tersembunyi (re-usable) -->
<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ------ DELETE ------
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

    // ------ ADD / EDIT ------
    const memberForm = document.getElementById('member-form');
    const modalTitle = document.getElementById('modal-title');
    const methodInput = document.getElementById('form-method');

    const memberId = document.getElementById('member-id');
    const nameInput = document.getElementById('member-name');
    const genderInput = document.getElementById('member-gender');
    const dobInput = document.getElementById('member-dob');
    const addressInput = document.getElementById('member-address');
    const phoneInput = document.getElementById('member-phone');
    const emailInput = document.getElementById('member-email');
    const statusInput = document.getElementById('member-status');
    const photoPreview = document.getElementById('photo-preview');
    const photoInput = document.getElementById('member-photo');

    // Reset preview when choose new file
    photoInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const url = URL.createObjectURL(file);
            photoPreview.src = url;
        }
    });

    // Tambah
    document.querySelector('.btn-add').addEventListener('click', function () {
        memberForm.action = memberForm.dataset.storeUrl;
        methodInput.value = 'POST';
        modalTitle.textContent = 'Tambah Member';

        memberId.value = '';
        nameInput.value = '';
        genderInput.value = 'M';
        dobInput.value = '';
        addressInput.value = '';
        phoneInput.value = '';
        emailInput.value = '';
        statusInput.value = 'Active';
        photoPreview.src = '';
        photoInput.value = '';
    });

    // Edit
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            memberForm.action = memberForm.dataset.updateBase + '/' + id;
            methodInput.value = 'PUT';
            modalTitle.textContent = 'Edit Member';

            memberId.value = id;
            nameInput.value = this.dataset.name || '';
            genderInput.value = this.dataset.gender || 'M';
            dobInput.value = this.dataset.dob || '';
            addressInput.value = this.dataset.address || '';
            phoneInput.value = this.dataset.phone || '';
            emailInput.value = this.dataset.email || '';
            statusInput.value = this.dataset.status || 'Active';
            photoPreview.src = this.dataset.photo || '';
            photoInput.value = ''; // agar tidak mengirim file lama
        });
    });
});
</script>
@endsection
