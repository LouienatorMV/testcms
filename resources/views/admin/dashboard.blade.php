<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CMS Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
.hero-bg{
    background: linear-gradient(
        rgba(4,29,58,.85),
        rgba(4,29,58,.85)
    ),
    url('https://images.unsplash.com/photo-1517649763962-0c623066013b');
    background-size: cover;
    background-position: center;
}
</style>

</head>
<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    @include('admin.adminSidebar')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- Mobile Header -->
        <header class="bg-white md:hidden p-4 shadow flex justify-between">
            <h2 class="font-bold text-xl">CMS Dashboard</h2>

            <button id="menuBtn">
                ☰
            </button>
        </header>

        <!-- Hero Section -->
        @include ('admin.contents.adminHero')

        <!-- Dashboard Content -->
        <div class="p-6 md:p-10">

            <div id="dashboard" class="tab-content">
                <h2 class="text-4xl font-black">Dashboard</h2>
                @include('admin.contents.mainDashboard')
            </div>

            <div id="products" class="tab-content hidden">
                {{-- <h2 class="text-4xl font-black">Products</h2> --}}
                @include('admin.contents.productList')
                <!-- Product Grid Here -->
            </div>

            {{-- <div id="categories" class="tab-content hidden">
                <h2 class="text-4xl font-black">Categories</h2>
            </div> --}}

            <div id="users" class="tab-content hidden">
                <h2 class="text-4xl font-black">Customers</h2>
                @include('admin.contents.customerList')
            </div>

            {{-- <div id="settings" class="tab-content hidden">
                <h2 class="text-4xl font-black">Settings</h2>
            </div> --}}


        </div>

    </main>

</div>

<script>


const sidebar = document.getElementById('sidebar');
const menuBtn = document.getElementById('menuBtn');

if(menuBtn){
    menuBtn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
}

const links = document.querySelectorAll('.nav-link');
const tabs = document.querySelectorAll('.tab-content');

function showTab(tabId) {

    tabs.forEach(tab => {
        tab.classList.add('hidden');
    });

    const activeTab = document.getElementById(tabId);

    if(activeTab){
        activeTab.classList.remove('hidden');
    }

    links.forEach(link => {
        link.classList.remove(
            'bg-[#D8FF00]',
            'text-black',
            'font-bold'
        );
    });

    const activeLink = document.querySelector(
        `[data-tab="${tabId}"]`
    );

    if(activeLink){
        activeLink.classList.add(
            'bg-[#D8FF00]',
            'text-black',
            'font-bold'
        );
    }

    localStorage.setItem('activeTab', tabId);
}

links.forEach(link => {

    link.addEventListener('click', () => {

        const tabId = link.dataset.tab;

        console.log('Clicked:', tabId);

        showTab(tabId);

    });

});

const savedTab =
    localStorage.getItem('activeTab') || 'dashboard';

showTab(savedTab);

</script>

</body>
</html>