<aside id="sidebar" class="fixed left-0 top-16 bottom-0 w-64 bg-white dark:bg-slate-800 shadow-lg transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-40 overflow-y-auto">
    <nav class="p-4">
        <ul class="space-y-2">

            {{-- Dashboard Home --}}
            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition {{ request()->routeIs('dashboard') ? 'bg-blue-100 dark:bg-slate-700 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            {{-- Divider --}}
            <li class="border-t border-gray-200 dark:border-gray-700 my-3"></li>

            {{-- Sales --}}
            <li>
                <a href="{{ route('sales.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition {{ request()->routeIs('sales.*') ? 'bg-blue-100 dark:bg-slate-700 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span class="font-medium">Sales</span>
                </a>
            </li>

            {{-- Expense --}}
            <li>
                <a href="{{ route('expense.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition {{ request()->routeIs('expense.*') ? 'bg-blue-100 dark:bg-slate-700 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium">Expense</span>
                </a>
            </li>

            {{-- Production + Submenu Machine Detail --}}
            <li>
                <div class="space-y-1">
                    <div class="flex items-center justify-between rounded-lg {{ request()->routeIs('production.*') ? 'bg-blue-50 dark:bg-slate-700/70 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-slate-700' }}">
                        <a href="{{ route('production.index') }}"
                           class="flex-1 flex items-center gap-3 px-4 py-3 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                            <span>Production</span>
                        </a>
                        <button type="button" onclick="toggleSubmenu('productionSubmenu', 'productionChevron')"
                                class="px-3 py-3 text-gray-500 hover:text-blue-600 dark:hover:text-blue-400">
                            <svg id="productionChevron" class="w-4 h-4 transition-transform {{ request()->routeIs('production.*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                    <ul id="productionSubmenu" class="pl-11 pr-2 space-y-1 {{ request()->routeIs('production.*') ? '' : 'hidden' }}">
                        <li>
                            <a href="{{ route('production.machine-detail') }}"
                               class="block px-3 py-2 rounded-lg text-sm transition {{ request()->routeIs('production.machine-detail') ? 'bg-blue-100 dark:bg-slate-700 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-slate-700' }}">
                                Machine Detail
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- Inventory --}}
            <li>
                <a href="{{ route('inventory.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition {{ request()->routeIs('inventory.*') ? 'bg-blue-100 dark:bg-slate-700 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="font-medium">Inventory</span>
                </a>
            </li>

            {{-- Daily --}}
            <li>
                <a href="{{ route('daily.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-50 dark:hover:bg-slate-700 transition {{ request()->routeIs('daily.*') ? 'bg-blue-100 dark:bg-slate-700 text-blue-600 dark:text-blue-400 font-semibold' : 'text-gray-700 dark:text-gray-300' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-medium">Daily</span>
                </a>
            </li>

        </ul>
    </nav>
</aside>

<script>
function toggleSubmenu(menuId, chevronId) {
    const el = document.getElementById(menuId);
    const chev = document.getElementById(chevronId);
    if (el) el.classList.toggle('hidden');
    if (chev) chev.classList.toggle('rotate-180');
}
</script>