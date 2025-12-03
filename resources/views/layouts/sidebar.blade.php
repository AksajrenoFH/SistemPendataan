<!-- Mobile Toggle Button -->
<button id="sidebarToggle" class="md:hidden fixed top-4 left-4 z-[60] bg-indigo-600 text-white p-2 rounded shadow-lg
    {{ Str::contains(Route::currentRouteName(), ['create', 'edit', 'show']) ? 'hidden' : '' }}">
    <i class=" ri-menu-line text-xl"></i>
</button>

<!-- OVERLAY (mobile) -->
<div id="sidebarOverlay" class="hidden fixed inset-0 bg-black/40 z-40 md:hidden
    {{ Str::contains(Route::currentRouteName(), ['create', 'edit', 'show']) ? 'hidden' : '' }}">
</div>

<aside id="sidebar" class="w-64 bg-indigo-500 text-white flex flex-col min-h-screen shadow-lg fixed z-[100] transform
    -translate-x-full md:translate-x-0 transition-transform duration-300
    {{ Str::contains(Route::currentRouteName(), ['create', 'edit', 'show']) ? 'hidden' : '' }}">

    <!-- Logo -->
    <div class="p-6 text-center border-b border-indigo-200 flex flex-col">
        <div class="flex">
            <x-application-logo class="mx-auto" />
            <h1 class="font-bold text-md text-[#0B014B] ml-2 mt-2">
                SMK Kesatuan Mandiri
            </h1>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">

        <a href="{{ route('dashboard.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-indigo-400 transition
           {{ request()->routeIs('dashboard.index') ? 'bg-indigo-600 font-semibold' : '' }}">
            <i class="ri-home-5-line mr-3 text-xl"></i>
            Dashboard
        </a>

        <a href="{{ route('tahunAjar.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-indigo-400 transition
           {{ request()->routeIs('tahunAjar.index') ? 'bg-indigo-600 font-semibold' : '' }}">
            <i class="ri-calendar-line mr-3 text-xl"></i>
            Tahun Ajar
        </a>

        <a href="{{ route('jurusan.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-indigo-400 transition
           {{ request()->routeIs('jurusan.index') ? 'bg-indigo-600 font-semibold' : '' }}">
            <i class="ri-booklet-line mr-3 text-xl"></i>
            Jurusan
        </a>

        <a href="{{ route('kelas.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-indigo-400 transition
           {{ request()->routeIs('kelas.index') ? 'bg-indigo-600 font-semibold' : '' }}">
            <i class="ri-building-4-line mr-3 text-xl"></i>
            Kelas
        </a>

        <a href="{{ route('siswa.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-indigo-400 transition
           {{ request()->routeIs('siswa.index') ? 'bg-indigo-600 font-semibold' : '' }}">
            <i class="ri-user-line mr-3 text-xl"></i>
            Siswa
        </a>

        <a href="{{ route('user.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-indigo-400 transition
           {{ request()->routeIs('user.index') ? 'bg-indigo-600 font-semibold' : '' }}">
            <i class="ri-group-line mr-3 text-xl"></i>
            User Management
        </a>
    </nav>

    <!-- Logout -->
    <div class="px-4 py-6 border-t border-indigo-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex items-center w-full text-left px-4 py-2 rounded bg-red-500 hover:bg-red-600 transition">
                <i class="ri-logout-box-r-line mr-3 text-xl"></i>
                Keluar
            </button>
        </form>
    </div>

    </aside>

    <!-- Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>