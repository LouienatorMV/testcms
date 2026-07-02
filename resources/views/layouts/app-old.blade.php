<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TestCMS')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-blue-600">
                    <a href="/">TestCMS</a>
                </h1>
                <div class="flex gap-4">
                    @auth
                        <span class="text-gray-700">{{ auth()->user()->name }}</span>
                        @if(auth()->user()?->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-blue-500 hover:underline">Dashboard</a>
                        @endif
                        <form action="/logout" method="POST" style="display:inline;">
                            @csrf
                            <button class="text-red-500 hover:text-red-700">Logout</button>
                        </form>
                    @else
                        <a href="/login" class="text-blue-500 hover:underline">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-300 mt-8 py-6">
        <div class="container mx-auto text-center">
            <p>&copy; 2026 TestCMS. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
