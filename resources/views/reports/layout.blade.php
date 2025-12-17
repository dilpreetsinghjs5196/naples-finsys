<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSC Naples - Financial System</title>
    <!-- @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        @endif -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: { 900: '#0f172a' }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col shrink-0">
            <div class="p-6 text-xl font-bold tracking-wider flex items-center">
                <span class="text-emerald-400 mr-2">$</span> CSC Naples
            </div>
            <nav class="flex-1 px-4 space-y-2 text-sm font-medium">
                <a href="{{ route('dashboard') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-indigo-600' : '' }}">Dashboard</a>
                <a href="{{ route('reports.pl') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('reports.pl*') ? 'bg-indigo-600' : '' }}">Profit
                    & Loss</a>
                <a href="{{ route('reports.cash') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('reports.cash') ? 'bg-indigo-600' : '' }}">Cash
                    Report</a>
                <a href="{{ route('reports.ap-aging') }}"
                    class="block px-4 py-2 rounded-lg hover:bg-slate-800 {{ request()->routeIs('reports.ap-aging') ? 'bg-indigo-600' : '' }}">AP
                    Aging</a>
            </nav>
            <div class="p-4 border-t border-slate-700">
                <a href="{{ route('import.form') }}"
                    class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded text-sm text-white font-semibold transition">
                    Import Data
                </a>
                <p class="text-[10px] text-gray-400 mt-2 text-center uppercase tracking-wide">Upload PDF Files</p>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center z-10">
                <h1 class="text-xl font-bold text-gray-800">@yield('title')</h1>
                <div class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full border">
                    As of {{ date('M d, Y') }}
                </div>
            </header>
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 border border-red-200">{{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>