<div class="top-bar -mx-4 px-4 md:mx-0 md:px-0">
    {{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="#">Application</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            {{-- Jika ada section breadcrumb pakai itu, kalau tidak pakai title --}}
            @hasSection('breadcrumb')
                @yield('breadcrumb')
            @else
                @yield('title', 'Dashboard')
            @endif
        </li>
    </ol>
</nav>



    {{-- Account Menu --}}
    <div class="intro-x dropdown w-8 h-8">
        <div class="dropdown-toggle w-8 h-8 rounded-full overflow-hidden shadow-lg image-fit zoom-in"
             role="button" aria-expanded="false" data-tw-toggle="dropdown">
            <img alt="Midone" src="{{ asset('template/dist/images/profile-5.jpg') }}">
        </div>
        <div class="dropdown-menu w-56">
    <ul class="dropdown-content bg-primary text-white">
        <li class="p-2">
            {{-- Menampilkan nama dan role user yang login --}}
            <div class="font-medium">{{ Auth::guard('staff')->user()->name }}</div>
            <div class="text-xs text-white/70 mt-0.5 dark:text-slate-500">
                {{ Auth::guard('staff')->user()->role }}
            </div>
        </li>
        <li><hr class="dropdown-divider border-white/[0.08]"></li>
        
        {{-- Logout --}}
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item hover:bg-white/5 w-full text-left">
                    <i data-lucide="toggle-right" class="w-4 h-4 mr-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>

    </div>
</div>
