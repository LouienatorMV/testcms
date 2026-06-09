<aside id="sidebar"
        class="fixed md:relative z-50 -translate-x-full md:translate-x-0 transition-transform duration-300 w-72 bg-[#041D3A] text-white">

        <div class="p-8 border-b border-slate-700">
            <h1 class="text-3xl font-black">
                PRO<span class="text-[#D8FF00]">SPIN</span>
            </h1>
        </div>

        <nav class="p-6 space-y-3">

             <button data-tab="dashboard" class="nav-link block w-full text-left px-4 py-3 rounded-xl">
                Dashboard
            </button>

            <button data-tab="products" class="nav-link block w-full text-left px-4 py-3 rounded-xl">
                Products
            </button>

            {{-- <button data-tab="categories" class="nav-link block w-full text-left px-4 py-3 rounded-xl">
                Categories
            </button> --}}

            <button data-tab="users" class="nav-link block w-full text-left px-4 py-3 rounded-xl">
                Users
            </button>

            {{-- <button data-tab="settings" class="nav-link block w-full text-left px-4 py-3 rounded-xl">
                Settings
            </button> --}}

        </nav>

        <div class="absolute bottom-0 w-full p-6">
            <form action="/logout" method="POST">
                @csrf
                <button
                class="w-full bg-red-500 hover:bg-red-600 py-3 rounded-xl">
                    Logout
                </button>
            </form>
        </div>

    </aside>