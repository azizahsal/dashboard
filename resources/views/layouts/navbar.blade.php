<header class="fixed top-0 left-0 right-0 bg-white dark:bg-slate-800 shadow h-16 flex justify-between items-center px-6 z-50">
    <div class="flex items-center gap-4">
        {{-- Logo --}}
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10">
        
        {{-- Sidebar Toggle (Mobile) --}}
        <button id="sidebarToggle" class="lg:hidden text-gray-600 dark:text-gray-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    {{-- Filter & Actions --}}
    <div class="flex items-center gap-4">
        {{-- Year Filter --}}
        <select id="yearSelect" class="px-3 py-2 rounded bg-white dark:bg-slate-700 border dark:border-slate-600 text-sm">
            @php
                $currentYear = date('Y');
                $startYear = 2020;
            @endphp
            @for ($y = $currentYear; $y >= $startYear; $y--)
                <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>

        {{-- Month Select --}}
        <select id="monthSelect" class="px-3 py-2 rounded bg-white dark:bg-slate-700 border dark:border-slate-600 text-sm">
            @php
                $currentMonth = date('n');
                $months = ['All Months', 'January', 'February', 'March', 'April', 'May', 'June', 
                        'July', 'August', 'September', 'October', 'November', 'December'];
            @endphp
            @foreach ($months as $index => $name)
                <option value="{{ $index }}" {{ $index == $currentMonth ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>

        {{-- ✅ Role Access Button (Hanya Admin) --}}
        @if(auth()->user()->canManageAccess())
        <a href="{{ route('admin.role-access') }}" class="px-4 py-2 rounded bg-purple-600 hover:bg-purple-700 text-white text-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span class="hidden md:inline">Role Access</span>
        </a>
        @endif

        <!-- {{-- Upload Button (Hanya Admin & Uploader) --}}
        @if(auth()->user()->canUpload())
        <button onclick="openUploadModal()" class="px-4 py-2 rounded bg-green-600 hover:bg-green-700 text-white text-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <span class="hidden md:inline">Upload</span>
        </button>
        @endif -->

        {{-- Dark Mode Toggle --}}
        <button id="darkToggle" class="px-3 py-2 rounded bg-slate-900 hover:bg-slate-700 text-white text-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <span class="hidden md:inline">Dark</span>
        </button>

        {{-- ✅ LOGOUT BUTTON --}}
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white text-sm transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="hidden md:inline">Logout</span>
            </button>
        </form>
    </div>
</header>

<script>
// Dark Mode Toggle
document.getElementById('darkToggle').onclick = function () {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
}

// Load dark mode preference
if (localStorage.getItem('darkMode') === 'true') {
    document.documentElement.classList.add('dark');
}

// Sidebar Toggle (Mobile)
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar')?.classList.toggle('translate-x-0');
    document.getElementById('sidebar')?.classList.toggle('-translate-x-full');
});
</script>

