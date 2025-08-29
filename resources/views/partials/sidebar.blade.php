<nav class="side-nav">
    <a href="" class="intro-x flex items-center pl-5 pt-4 mt-3">
        <img alt="Midone - HTML Admin Template" class="w-6" src="{{ asset('template/dist/images/logo.svg') }}">
        <span class="hidden xl:block text-white text-lg ml-3"> Perpustakan </span>
    </a>
    <div class="side-nav__devider my-6"></div>
<ul>
    <li>
        <a href="{{ route('dashboard') }}" class="side-menu">
            <div class="side-menu__icon"><i data-lucide="layout-dashboard"></i></div>
            <div class="side-menu__title"> Dashboard </div>
        </a>
    </li>

    <li class="side-nav__devider my-6"></li>

    @php
        $role = Auth::guard('staff')->user()->role;
    @endphp

    @if($role === 'Admin')
        <li>
            <a href="{{ route('authors.index') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="pen-tool"></i></div>
                <div class="side-menu__title"> Author </div>
            </a>
        </li>
        <li>
            <a href="{{ route('publishers.index') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="building"></i></div>
                <div class="side-menu__title"> Publisher </div>
            </a>
        </li>
        <li>
            <a href="{{ route('categories.index') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="grid"></i></div>
                <div class="side-menu__title"> Kategori </div>
            </a>
        </li>
        <li>
            <a href="{{ route('books.index') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="book-open"></i></div>
                <div class="side-menu__title"> Buku </div>
            </a>
        </li>
        <li>
            <a href="{{ route('members.index') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="users"></i></div>
                <div class="side-menu__title"> Member </div>
            </a>
        </li>
        <li>
            <a href="{{ route('staff.index') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="settings"></i></div>
                <div class="side-menu__title"> Staff </div>
            </a>
        </li>

        <li class="side-nav__devider my-6"></li>
    @endif

    <li>
        <a href="{{ route('loans.index') }}" class="side-menu">
            <div class="side-menu__icon"><i data-lucide="bookmark"></i></div>
            <div class="side-menu__title"> Pinjam </div>
        </a>
    </li>
    <li>
        <a href="{{ route('returns.index') }}" class="side-menu">
            <div class="side-menu__icon"><i data-lucide="corner-up-left"></i></div>
            <div class="side-menu__title"> Kembali </div>
        </a>
    </li>

    <li class="side-nav__devider my-6"></li>

    @if($role === 'Admin')
        <li>
            <a href="{{ route('reports.fines') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="file-text"></i></div>
                <div class="side-menu__title"> Rekap Denda </div>
            </a>
        </li>
        <li>
            <a href="{{ route('reports.loans') }}" class="side-menu">
                <div class="side-menu__icon"><i data-lucide="clipboard-list"></i></div>
                <div class="side-menu__title"> Rekap Peminjaman </div>
            </a>
        </li>
    @endif
</ul>



</nav>
