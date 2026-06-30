    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? config('app.name') }}</title>
        
        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|dm-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body 
        x-data="{ 
            theme: localStorage.getItem('theme') || 'dark',
            sidebarOpen: true 
        }" 
        x-init="
            $watch('theme', val => {
                localStorage.setItem('theme', val);
                if (val === 'dark') document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            })
        "
        :class="{ 'dark': theme === 'dark' }"
        class="min-h-full bg-white text-zinc-900 transition-colors duration-300 dark:bg-zinc-950 dark:text-zinc-100 antialiased font-[family-name:var(--font-sans)]" 
        style="--font-sans: 'DM Sans', 'Instrument Sans', ui-sans-serif, system-ui, sans-serif">
        <div class="flex min-h-screen">
            <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="hidden shrink-0 flex-col border-r border-zinc-200 bg-zinc-50 p-4 transition-all duration-300 dark:border-zinc-800 dark:bg-zinc-900/80 md:flex print:hidden relative">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-2 py-1 text-lg font-semibold tracking-tight text-zinc-900 transition hover:bg-zinc-100 dark:text-white dark:hover:bg-zinc-800" :class="!sidebarOpen && 'justify-center px-0'">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-sm font-bold text-white shadow-sm dark:bg-emerald-800 dark:text-emerald-100">ID</span>
                        <span x-show="sidebarOpen" x-transition.opacity.duration.200ms class="whitespace-nowrap">Card Gen</span>
                    </a>
                    <button @click="sidebarOpen = !sidebarOpen" class="rounded-lg p-1.5 text-zinc-500 hover:bg-zinc-200 dark:hover:bg-zinc-800 transition md:block" :class="!sidebarOpen && 'hidden'">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
                    </button>
                </div>
                
                <nav class="flex flex-1 flex-col gap-1 overflow-y-auto overflow-x-hidden text-sm scrollbar-thin scrollbar-thumb-zinc-200 dark:scrollbar-thumb-zinc-800">
                    <p x-show="sidebarOpen" class="mb-1 mt-2 px-3 text-xs font-bold uppercase tracking-wider text-zinc-500">General</p>
                    
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('dashboard') ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Panel</span>
                    </a>
                    
                    <a href="{{ route('studio.designer') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('studio.*') ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Estudio</span>
                    </a>
                    
                    <a href="{{ route('contacts.index') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('contacts.index') ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Contactos</span>
                    </a>
                    
                    <a href="{{ route('contacts.import') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('contacts.import') ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Importar CSV</span>
                    </a>
                    
                    <a href="{{ route('organizations.index') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('organizations.*') ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Organizaciones</span>
                    </a>

                    <p x-show="sidebarOpen" class="mb-1 mt-4 px-3 text-xs font-bold uppercase tracking-wider text-zinc-500">Sistema militar</p>
                    
                    <a href="{{ route('military.personal') }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('military.personal') ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span x-show="sidebarOpen" class="whitespace-nowrap">Personal</span>
                    </a>
                    
                    @php
                        $militaryModules = [
                            ['slug' => 'ascensos', 'name' => 'Ascensos', 'icon' => 'M5 10l7-7m0 0l7 7m-7-7v18'],
                            ['slug' => 'funciones', 'name' => 'Funciones', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                            ['slug' => 'cursos', 'name' => 'Cursos', 'icon' => 'M12 14l9-5-9-5-9 5 9 5z'],
                            ['slug' => 'licencias', 'name' => 'Licencias', 'icon' => 'M9 12h6m-6 4h6M9 8h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z'],
                            ['slug' => 'meritos', 'name' => 'Méritos', 'icon' => 'M12 2l2.4 7.4h7.6l-6 4.6 2.3 7-6.3-4.6-6.3 4.6 2.3-7-6-4.6h7.6z', 'fill' => true],
                            ['slug' => 'castigos', 'name' => 'Castigos', 'icon' => 'M15 9a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['slug' => 'reintegros', 'name' => 'Reintegros', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                            ['slug' => 'familiares', 'name' => 'Familiares', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                            ['slug' => 'direcciones', 'name' => 'Dirección', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ];
                    @endphp

                    @foreach($militaryModules as $module)
                        <a href="{{ route('military.module', ['slug' => $module['slug']]) }}" wire:navigate class="flex items-center gap-3 rounded-lg px-3 py-2 transition {{ request()->routeIs('military.module') && request()->route('slug') === $module['slug'] ? 'bg-zinc-100 font-medium text-zinc-900 dark:bg-zinc-800 dark:text-white' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white' }}" :class="!sidebarOpen && 'justify-center px-0'">
                            <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-500" {{ isset($module['fill']) ? 'fill=currentColor' : 'fill=none stroke=currentColor' }} viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $module['icon'] }}"/></svg>
                            <span x-show="sidebarOpen" class="whitespace-nowrap">{{ $module['name'] }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="mt-auto border-t border-zinc-200 pt-4 dark:border-zinc-800">
                    <p x-show="sidebarOpen" class="text-center text-xs text-zinc-500 dark:text-zinc-500">Sistema Militar · v1.0</p>
                </div>
            </aside>
            
            <div class="flex min-w-0 flex-1 flex-col transition-all duration-300">
                <header class="sticky top-0 z-10 flex h-16 items-center justify-between border-b border-zinc-200 bg-white/80 px-4 py-3 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/80 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="rounded-lg p-2 text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800 transition">
                            <svg x-show="sidebarOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                            <svg x-show="!sidebarOpen" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                        </button>
                        <span class="md:hidden font-semibold text-zinc-900 dark:text-white">ID Card Gen</span>
                        
                        <div class="hidden md:block relative w-64 lg:w-96">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" placeholder="Buscar personal, contacto o ID..." class="w-full rounded-full border border-zinc-200 bg-zinc-50 py-2 pl-10 pr-4 text-sm transition focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:bg-zinc-950">
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2 sm:gap-4">
                        <!-- Theme Toggle -->
                        <button @click="theme = (theme === 'dark' ? 'light' : 'dark')" class="rounded-full p-2 text-zinc-500 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800 transition">
                            <svg x-show="theme === 'dark'" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9h-1m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 100 14 7 7 0 000-14z"/></svg>
                            <svg x-show="theme === 'light'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        </button>

                        <!-- Profile Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 p-1 pr-3 transition hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:bg-zinc-800">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-600 font-bold text-white text-xs shadow-sm">AD</div>
                                <span class="hidden text-sm font-medium text-zinc-700 dark:text-zinc-300 md:block">{{ auth()->user()->name ?? 'Administrador' }}</span>
                                <svg class="hidden h-4 w-4 text-zinc-400 md:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div x-show="open" style="display: none;" x-transition class="absolute right-0 mt-2 w-56 origin-top-right rounded-xl border border-zinc-200 bg-white py-1 shadow-xl dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="px-4 py-3 border-b border-zinc-100 dark:border-zinc-800">
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Conectado como</p>
                                    <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ auth()->user()->email ?? 'admin@sistema.local' }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="#" class="block px-4 py-2 text-sm text-zinc-700 hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800/50">Ajustes de Perfil</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-zinc-700 hover:bg-zinc-50 dark:text-zinc-300 dark:hover:bg-zinc-800/50">Preferencias</a>
                                </div>
                                <div class="border-t border-zinc-100 dark:border-zinc-800 py-1">
                                    <a href="#" class="block px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30">Cerrar Sesión</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
                
                <main class="flex-1 bg-zinc-50/50 p-4 dark:bg-zinc-950 md:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </body>
</html>
