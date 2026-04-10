<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex">

        <!-- SIDEBAR -->
<aside class="w-64 bg-gray-900 text-gray-300 min-h-screen p-5 flex flex-col">
<div class="mt-6 bg-gray-800 p-3 rounded-lg">
    <p class="text-sm text-white">{{ auth()->user()->name ?? 'Guest' }}</p>
    <p class="text-xs text-gray-400">Active User</p>
</div>
    <!-- LOGO / TITLE -->
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-white margin-10 mt-4">Attendance</h2>
        <p class="text-sm text-gray-400">Management System</p>
    </div>

    <!-- MENU -->
    <nav class="space-y-2 flex-1">

        <a href="/dashboard"
            class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 hover:text-white transition
            {{ request()->is('dashboard') ? 'bg-gray-700 text-white' : '' }}">
            
            <!-- ICON -->
            <span>📊</span>
            Dashboard
        </a>

        <a href="/attendance"
            class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 hover:text-white transition
            {{ request()->is('attendance') ? 'bg-gray-700 text-white' : '' }}">
            
            <span>📋</span>
            Absensi
        </a>

        <a href="/face"
            class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-700 hover:text-white transition
            {{ request()->is('face') ? 'bg-gray-700 text-white' : '' }}">
            
            <span>👁️</span>
            Scan Wajah
        </a>

    </nav>

    <!-- FOOTER -->
    <div class="mt-10 border-t border-gray-700 pt-4">
        <p class="text-xs text-gray-500">© 2026 Attendance App</p>
    </div>

</aside>

        <!-- CONTENT -->
        <main class="flex-1 p-6">

            <!-- NAVBAR -->
             
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-bold">Dashboard</h1>

                <div>
                    <span class="mr-3">{{ auth()->user()->name ?? 'Guest' }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Logout
                    </button>
                </form>
                </div>
            </div>

            <!-- CONTENT SLOT -->
            @yield('content')

        </main>

    </div>

</body>
</html>