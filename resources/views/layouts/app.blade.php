<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STIKOM Bali - DSS Supplier Selection</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for fallback icons if needed -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F8F9FA;
        }
        .sidebar-active {
            background-color: #E2E8F0;
            color: #0F172A;
            font-weight: 500;
            border-radius: 0.375rem;
        }
    </style>
</head>
<body class="text-slate-800 antialiased flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0">
        <div>
            <!-- Header Brand -->
            <div class="p-6 border-b border-slate-100 flex items-center space-x-3">
                <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center text-white text-lg font-bold shadow-md shadow-blue-200">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900 leading-tight">STIKOM Bali</h2>
                    <span class="text-xs text-slate-400 font-medium tracking-wide uppercase">Decision Support System</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1.5">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('dashboard') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-slate-400"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('suppliers.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('suppliers.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-truck-field w-5 text-slate-400"></i>
                    <span>Supplier</span>
                </a>
                <a href="{{ route('criteria.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('criteria.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-list-check w-5 text-slate-400"></i>
                    <span>Kriteria</span>
                </a>
                <a href="{{ route('ahp.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('ahp.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-scale-balanced w-5 text-slate-400"></i>
                    <span>Bobot AHP</span>
                </a>
                <a href="{{ route('evaluations.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('evaluations.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-square-poll-horizontal w-5 text-slate-400"></i>
                    <span>Penilaian</span>
                </a>
                <a href="{{ route('topsis.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('topsis.index') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-calculator w-5 text-slate-400"></i>
                    <span>TOPSIS Matrix</span>
                </a>
                <a href="{{ route('topsis.index') }}#ranking" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                    <i class="fa-solid fa-trophy w-5 text-slate-400"></i>
                    <span>Ranking</span>
                </a>
                <a href="{{ route('reports.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition {{ Route::is('reports.index') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-file-invoice w-5 text-slate-400"></i>
                    <span>Laporan</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Options -->
        <div class="p-4 border-t border-slate-100 space-y-1">
            <a href="#" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-500 hover:text-slate-900 transition">
                <i class="fa-solid fa-gear w-5 text-slate-400"></i>
                <span>Settings</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 rounded-lg transition text-left">
                    <i class="fa-solid fa-right-from-bracket w-5 text-red-400"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Header -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 shrink-0">
            <div class="flex items-center space-x-4 flex-1">
                <span class="text-sm font-semibold text-blue-600 tracking-wide uppercase">DSS Supplier Selection</span>
                <!-- Search bar -->
                <div class="relative w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-sm"></i>
                    <input type="text" placeholder="Quick search..." class="w-full bg-slate-50 border border-slate-200 rounded-lg pl-9 pr-4 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                </div>
            </div>

            <!-- Profile and Notifications -->
            <div class="flex items-center space-x-6">
                <!-- Notifications -->
                <button class="relative text-slate-400 hover:text-slate-600 transition">
                    <i class="fa-regular fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 border border-white rounded-full"></span>
                </button>
                
                <!-- Profile details -->
                <div class="flex items-center space-x-3">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-900 leading-tight">{{ Auth::user()->name }}</p>
                        <span class="text-xs text-slate-400 font-medium">Main Office</span>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold border border-blue-200">
                        A
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body Panel -->
        <main class="flex-1 p-8 overflow-y-auto">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800 text-sm flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check mr-2 text-emerald-500 text-base"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm flex items-center shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation mr-2 text-amber-500 text-base"></i>
                    {{ session('warning') }}
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="h-14 bg-white border-t border-slate-200 flex items-center justify-between px-8 text-xs text-slate-400 shrink-0">
            <div>
                &copy; {{ date('Y') }} STIKOM Bali Decision Support System. All rights reserved.
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:text-slate-600">Terms of Service</a>
                <span>|</span>
                <a href="#" class="hover:text-slate-600">Privacy Policy</a>
                <span>|</span>
                <a href="#" class="hover:text-slate-600">Documentation</a>
            </div>
        </footer>
    </div>

</body>
</html>
