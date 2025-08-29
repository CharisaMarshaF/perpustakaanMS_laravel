<div class="mobile-menu md:hidden">
    <div class="mobile-menu-bar flex items-center justify-between p-2 bg-primary">
        <a href="{{ route('dashboard') }}" class="flex items-center">
            <img alt="Logo" class="w-6" src="{{ asset('template/dist/images/logo.svg') }}">
        </a>
        <a href="javascript:;" class="mobile-menu-toggler">
            <i data-lucide="bar-chart-2" class="w-8 h-8 text-white transform -rotate-90"></i>
        </a>
    </div>

    <div class="scrollable bg-primary">
        <a href="javascript:;" class="mobile-menu-toggler flex justify-end p-2">
            <i data-lucide="x-circle" class="w-8 h-8 text-white transform -rotate-90"></i>
        </a>

        @php
            $role = Auth::guard('staff')->user()->role;
        @endphp

        <ul class="scrollable__content py-2 text-white">
            <li>
                <a href="{{ route('dashboard') }}" class="menu flex items-center">
                    <div class="menu__icon"><i data-lucide="layout-dashboard"></i></div>
                    <div class="menu__title ml-2">Dashboard</div>
                </a>
            </li>

            <li class="side-nav__devider my-6 border-white/[0.08]"></li>

            @if($role === 'Admin')
                <li>
                    <a href="{{ route('authors.index') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="pen-tool"></i></div>
                        <div class="menu__title ml-2">Author</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('publishers.index') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="building"></i></div>
                        <div class="menu__title ml-2">Publisher</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="grid"></i></div>
                        <div class="menu__title ml-2">Kategori</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('books.index') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="book-open"></i></div>
                        <div class="menu__title ml-2">Buku</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('members.index') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="users"></i></div>
                        <div class="menu__title ml-2">Member</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('staff.index') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="settings"></i></div>
                        <div class="menu__title ml-2">Staff</div>
                    </a>
                </li>

                <li class="side-nav__devider my-6 border-white/[0.08]"></li>
            @endif

            {{-- Pinjam & Kembali untuk semua --}}
            <li>
                <a href="{{ route('loans.index') }}" class="menu flex items-center">
                    <div class="menu__icon"><i data-lucide="bookmark"></i></div>
                    <div class="menu__title ml-2">Pinjam</div>
                </a>
            </li>
            <li>
                <a href="{{ route('returns.index') }}" class="menu flex items-center">
                    <div class="menu__icon"><i data-lucide="corner-up-left"></i></div>
                    <div class="menu__title ml-2">Kembali</div>
                </a>
            </li>

            <li class="side-nav__devider my-6 border-white/[0.08]"></li>

            @if($role === 'Admin')
                <li>
                    <a href="{{ route('reports.fines') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="file-text"></i></div>
                        <div class="menu__title ml-2">Rekap Denda</div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reports.loans') }}" class="menu flex items-center">
                        <div class="menu__icon"><i data-lucide="clipboard-list"></i></div>
                        <div class="menu__title ml-2">Rekap Peminjaman</div>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</div>
