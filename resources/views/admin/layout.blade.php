<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-dash.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100 flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow h-screen fixed">
        <div class="p-6 text-center border-b">
            <h2 class="text-xl font-bold">MediSync Admin</h2>
        </div>
        <nav class="mt-6">
            <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 hover:bg-gray-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 font-semibold' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.medications.index') }}" class="block px-6 py-3 hover:bg-gray-200 {{ request()->routeIs('admin.medications.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Medications
            </a>
            <a href="{{ route('admin.users.index') }}" class="block px-6 py-3 hover:bg-gray-200 {{ request()->routeIs('admin.users.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Users
            </a>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="block px-6 py-3 hover:bg-gray-200">
                Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 ml-64 p-6">
        @yield('content')
    </div>

</body>
</html>
