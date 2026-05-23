<header class="h-16 bg-card border-b border-border flex items-center justify-between px-6 flex-shrink-0">
    <div class="flex items-center flex-1">
        <h2 class="text-xl font-semibold text-text-primary">
            @yield('title', 'Tableau de Bord')
        </h2>
        
        <!-- Search -->
        <div class="ml-10 max-w-lg w-full relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" class="block w-full pl-10 pr-3 py-2 border border-border rounded-md leading-5 bg-background placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:border-accent focus:ring-1 focus:ring-accent sm:text-sm transition duration-150 ease-in-out" placeholder="Rechercher...">
        </div>
    </div>

    <div class="flex items-center space-x-4">
        <!-- Date -->
        <span class="text-sm text-text-secondary hidden md:block">
            {{ now()->translatedFormat('d M Y') }}
        </span>

        <!-- Notifications -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="p-2 text-gray-400 hover:text-text-primary transition-colors relative">
                <span class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full bg-danger ring-2 ring-card"></span>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </button>
            
            <!-- Dropdown -->
            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg border border-border z-50 hidden" :class="{'hidden': !open}">
                <div class="px-4 py-3 border-b border-border flex justify-between items-center">
                    <h3 class="text-sm font-semibold text-text-primary">Notifications</h3>
                    <span class="text-xs text-accent cursor-pointer">Tout marquer comme lu</span>
                </div>
                <div class="max-h-64 overflow-y-auto">
                    <!-- Notifications list would go here -->
                    <div class="p-4 border-b border-border hover:bg-background cursor-pointer">
                        <p class="text-sm font-medium text-text-primary">Nouveau distributeur inscrit</p>
                        <p class="text-xs text-text-secondary mt-1">Il y a 5 min</p>
                    </div>
                </div>
                <div class="px-4 py-2 border-t border-border text-center">
                    <a href="#" class="text-xs text-accent font-medium hover:underline">Voir toutes les notifications</a>
                </div>
            </div>
        </div>
    </div>
</header>
