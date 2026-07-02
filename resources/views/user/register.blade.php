<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .user-links {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .user-links a,
        .user-links form button {
            text-decoration: none;
            color: #333;
            transition: 0.14s ease-in-out;
            font-weight: 600;
        }

        .user-links a:hover,
        .user-links form button:hover {
            text-decoration: none;
            color: #1D4ED8; /* Tailwind's blue-500 */
        }
    </style>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white shadow-lg rounded-xl p-6">

    @auth
        Hello {{ auth()->user()->name }}!
        <br>
        <div class="user-links">        
            <a href="/" class="text-blue-500">Home</a>
            <a href="{{ route('allproduct') }}" class="text-blue-500">Shop</a>
            
            @if(auth()->user()?->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="text-blue-500 hover:underline">Dashboard</a>
            @endif
            <div class="">
                <form action="/logout" method="POST">
                    @csrf
                    <button>Logout</button>
                </form>
            </div>
        </div>
    @else
        
        {{-- Tabs --}}
        <div class="flex mb-6 border-b">
            <button onclick="showTab('login')"
                class="w-1/2 py-2 text-center font-semibold border-b-2 border-blue-500"
                id="loginTabBtn">
                Login
            </button>

            <button onclick="showTab('register')"
                class="w-1/2 py-2 text-center font-semibold text-gray-500"
                id="registerTabBtn">
                Register
            </button>
        </div>

        {{-- Session Error --}}
        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- LOGIN FORM --}}
        <form method="POST" action="/login" id="loginForm">
            @csrf

            <h2 class="text-xl font-bold mb-4">Login</h2>

            {{-- Email --}}
            <input type="text" name="loginname"
                value="{{ old('name') }}"
                placeholder="Name"
                class="w-full p-2 border rounded mb-2 focus:ring-2 focus:ring-blue-400
                @error('name') border-red-500 @enderror">

            @error('email')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
            @enderror

            {{-- Password --}}
            <input type="password" name="loginpassword"
                placeholder="Password"
                class="w-full p-2 border rounded mb-2 focus:ring-2 focus:ring-blue-400
                @error('password') border-red-500 @enderror">

            @error('password')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
            @enderror

            <button class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">
                Login
            </button>
        </form>

        {{-- REGISTER FORM --}}
        <form method="POST" action="{{ route('register') }}" id="registerForm" class="hidden">
            @csrf

            <h2 class="text-xl font-bold mb-4">Register</h2>

            {{-- Name --}}
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="Name"
                class="w-full p-2 border rounded mb-2 focus:ring-2 focus:ring-blue-400
                @error('name') border-red-500 @enderror">

            @error('name')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
            @enderror

            {{-- Email --}}
            <input type="email" name="email"
                value="{{ old('email') }}"
                placeholder="Email"
                class="w-full p-2 border rounded mb-2 focus:ring-2 focus:ring-blue-400
                @error('email') border-red-500 @enderror">

            {{-- Password --}}
            <input type="password" name="password" id="password"
                placeholder="Password"
                oninput="checkStrength(this.value)"
                class="w-full p-2 border rounded mb-1 focus:ring-2 focus:ring-blue-400
                @error('password') border-red-500 @enderror">

            {{-- Strength meter --}}
            <div class="h-2 bg-gray-200 rounded mb-2">
                <div id="strengthBar" class="h-2 rounded w-0 transition-all"></div>
            </div>

            <p id="strengthText" class="text-xs mb-2 text-gray-500"></p>

            {{-- Confirm Password --}}
            <input type="password" name="password_confirmation"
                placeholder="Confirm Password"
                class="w-full p-2 border rounded mb-3 focus:ring-2 focus:ring-blue-400">

            <button class="w-full bg-green-500 text-white py-2 rounded hover:bg-green-600">
                Create Account
            </button>
        </form>

    @endauth

</div>

<script>
function showTab(tab) {
    const login = document.getElementById('loginForm');
    const register = document.getElementById('registerForm');

    const loginBtn = document.getElementById('loginTabBtn');
    const registerBtn = document.getElementById('registerTabBtn');

    if (tab === 'login') {
        login.classList.remove('hidden');
        register.classList.add('hidden');

        loginBtn.classList.add('border-blue-500', 'text-black');
        registerBtn.classList.remove('border-blue-500', 'text-black');
        registerBtn.classList.add('text-gray-500');

    } else {
        register.classList.remove('hidden');
        login.classList.add('hidden');

        registerBtn.classList.add('border-blue-500', 'text-black');
        loginBtn.classList.remove('border-blue-500', 'text-black');
        loginBtn.classList.add('text-gray-500');
    }
}

// Password strength checker
function checkStrength(password) {
    const bar = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');

    let strength = 0;

    if (password.length >= 6) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[@$!%*?&]/)) strength++;

    if (strength <= 1) {
        bar.style.width = "25%";
        bar.style.background = "red";
        text.innerText = "Weak password";
    } else if (strength === 2) {
        bar.style.width = "50%";
        bar.style.background = "orange";
        text.innerText = "Fair password";
    } else if (strength === 3) {
        bar.style.width = "75%";
        bar.style.background = "yellowgreen";
        text.innerText = "Good password";
    } else {
        bar.style.width = "100%";
        bar.style.background = "green";
        text.innerText = "Strong password";
    }
}
</script>

</body>
</html>