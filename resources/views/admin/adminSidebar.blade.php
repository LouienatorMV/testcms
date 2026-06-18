<aside id="sidebar"
    class="fixed md:relative z-50 -translate-x-full md:translate-x-0 transition-transform duration-300 w-72 bg-[#041D3A] text-white">

    <div class="p-8 border-b border-slate-700">
        <h1 class="text-3xl font-black">
            PRO<span class="text-[#D8FF00]">SPIN</span>
        </h1>
    </div>

    <nav class="p-6 space-y-3">

        <button data-tab="dashboard"
            class="nav-link block w-full text-left px-4 py-3 rounded-xl">
            Dashboard
        </button>

        <button data-tab="products"
            class="nav-link block w-full text-left px-4 py-3 rounded-xl">
            Products
        </button>

        <!-- Pages Dropdown -->
        <div>
            <button id="pagesToggle"
                class="nav-link flex items-center justify-between w-full text-left px-4 py-3 rounded-xl">
                <span>Pages</span>

                <svg id="pagesArrow"
                    class="w-4 h-4 transition-transform duration-300"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="pagesMenu"
                class="overflow-hidden max-h-0 opacity-0 -translate-y-2 transition-all duration-300 ease-in-out ml-4">

                <div class="py-2 space-y-2">
                    <button data-tab="home" style="width: 100%; text-align: left;"
                        class="block px-4 py-2 rounded-lg hover:bg-slate-700">
                        Home Page
                    </button>

                    <button data-tab="about" style="width: 100%; text-align: left;"
                        class="block px-4 py-2 rounded-lg hover:bg-slate-700">
                        About Page
                    </button>
                </div>

            </div>
        </div>

        <button data-tab="users"
            class="nav-link block w-full text-left px-4 py-3 rounded-xl">
            Users
        </button>

        {{-- <button data-tab="settings"
            class="nav-link block w-full text-left px-4 py-3 rounded-xl">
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

<script>
document.addEventListener('DOMContentLoaded', () => {

    const toggle = document.getElementById('pagesToggle');
    const menu = document.getElementById('pagesMenu');
    const arrow = document.getElementById('pagesArrow');

    toggle.addEventListener('click', () => {

        if (menu.style.maxHeight) {
            menu.style.maxHeight = null;
            menu.classList.add('opacity-0', '-translate-y-2');
            menu.classList.remove('opacity-100', 'translate-y-0');
            arrow.classList.remove('rotate-180');
        } else {
            menu.style.maxHeight = menu.scrollHeight + 'px';
            menu.classList.remove('opacity-0', '-translate-y-2');
            menu.classList.add('opacity-100', 'translate-y-0');
            arrow.classList.add('rotate-180');
        }

    });

});
</script>