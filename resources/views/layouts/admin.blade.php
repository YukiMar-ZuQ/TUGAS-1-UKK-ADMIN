<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | MyLi Tech Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class'
            , theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                        , mono: ['JetBrains Mono', 'monospace']
                    , }
                    , colors: {
                        myli: {
                            black: '#050505', // Latar paling belakang
                            card: '#0F0F0F', // Warna kartu/sidebar
                            border: '#27272a', // Warna garis tepi
                            hover: '#18181b', // Warna hover
                            accent: '#ffffff', // Warna aksen (putih ROG)
                        }
                    }
                }
            }
        }

    </script>
    <style>
        /* Grid Background Halus */
        .bg-grid-tech {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Scrollbar Tipis ala Tech */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #050505;
        }

        ::-webkit-scrollbar-thumb {
            background: #333;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

    </style>
</head>
<body class="bg-myli-black text-gray-300 font-sans antialiased bg-grid-tech">

    <div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden">

        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="flex flex-col border-r border-myli-border bg-myli-black/95 backdrop-blur-sm transition-all duration-300 ease-in-out z-30 fixed lg:relative h-full">

            <div class="h-16 flex items-center justify-center border-b border-myli-border">
                <h1 x-show="sidebarOpen" class="font-mono text-xl font-bold tracking-tighter text-white uppercase transition-opacity duration-300">
                    MyLi<span class="text-zinc-500">.ID</span>
                </h1>
                <h1 x-show="!sidebarOpen" class="font-mono text-xl font-bold text-white">M</h1>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 space-y-3 px-3">

                <p x-show="sidebarOpen" class="px-3 text-xs font-mono text-zinc-500 uppercase tracking-wider mb-2 mt-2">Core</p>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 group
       {{ request()->routeIs('admin.dashboard')
          ? 'bg-myli-hover text-white border border-myli-border shadow-[0_0_10px_rgba(255,255,255,0.05)]'
          : 'text-zinc-400 hover:text-white hover:bg-myli-hover border border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Dashboard</span>
                </a>

                <p x-show="sidebarOpen" class="px-3 text-xs font-mono text-zinc-500 uppercase tracking-wider mb-2 mt-6">Management</p>

                <a href="{{ route('admin.products.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 group
       {{ request()->routeIs('admin.products.*')
          ? 'bg-myli-hover text-white border border-myli-border shadow-[0_0_10px_rgba(255,255,255,0.05)]'
          : 'text-zinc-400 hover:text-white hover:bg-myli-hover border border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.products.*') ? 'text-white' : 'group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Products Catalog</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 group
       {{ request()->routeIs('admin.categories.*')
          ? 'bg-myli-hover text-white border border-myli-border shadow-[0_0_10px_rgba(255,255,255,0.05)]'
          : 'text-zinc-400 hover:text-white hover:bg-myli-hover border border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Categories</span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 group
       {{ request()->routeIs('admin.orders.*')
          ? 'bg-myli-hover text-white border border-myli-border shadow-[0_0_10px_rgba(255,255,255,0.05)]'
          : 'text-zinc-400 hover:text-white hover:bg-myli-hover border border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Orders & Payments</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-all duration-200 group
   {{ request()->routeIs('admin.users.*')
      ? 'bg-myli-hover text-white border border-myli-border shadow-[0_0_10px_rgba(255,255,255,0.05)]'
      : 'text-zinc-400 hover:text-white hover:bg-myli-hover border border-transparent' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'group-hover:text-white' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3 text-sm font-medium">Users & Roles</span>
                </a>

            </nav>

            <div class="border-t border-myli-border p-4">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-xs font-mono text-white">
                        AD
                    </div>
                    <div x-show="sidebarOpen" class="ml-3">
                        <p class="text-sm font-medium text-white">Admin</p>
                        <p class="text-xs text-zinc-500 hover:text-white cursor-pointer transition-colors" onclick="document.getElementById('logout-form').submit()">Log Out_</p>
                    </div>
                </div>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col h-screen overflow-hidden relative">

            <header class="h-16 bg-myli-black/50 backdrop-blur-md border-b border-myli-border flex items-center justify-between px-6 z-20">
                <button @click="sidebarOpen = !sidebarOpen" class="text-zinc-400 hover:text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <div class="flex items-center space-x-4">
                    <div class="relative hidden md:block">
                        <input type="text" placeholder="Search data..." class="bg-myli-card border border-myli-border text-sm rounded-lg pl-10 pr-4 py-1.5 focus:outline-none focus:border-white focus:ring-0 w-64 text-zinc-300 placeholder-zinc-600 transition-colors">
                        <svg class="w-4 h-4 absolute left-3 top-2 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    <button class="relative text-zinc-400 hover:text-white transition-colors">
                        <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full animate-pulse"></span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </button>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-transparent p-6">
                @yield('content')

                <div class="mt-10 border-t border-myli-border pt-4 text-center">
                    <p class="text-xs font-mono text-zinc-600">MYLI TECH SYSTEM v1.0 // LARAVEL BACKEND</p>
                </div>
            </main>

        </div>
    </div>

</body>
</html>
