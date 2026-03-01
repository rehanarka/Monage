<header class="font-poppins bg-linear-to-r from-blue-600 to-indigo-600 backdrop-blur-3xl fixed top-0 left-0 w-full h-18 flex items-center justify-between px-6 border-b-2 border-indigo-700 shadow-2xl">
    <div class="flex">    
        <img src="/image/logo.png" alt="" class="w-10 h-10"><span class="text-white ml-2 mt-1 underline text-xl font-popstar">Monage</span>
    </div>
        <nav>
            <ul class="flex space-x-6 text-xl font-bold">
                <li><a href="/dashboard" @if(request()->is('dashboard')) class="hover:text-gray-300 transition-colors duration-200 text-blue-900 border-b-4 pb-4.75 border-white" @else class="hover:text-gray-300 transition-colors duration-200 text-white" @endif>Dashboard</a></li>
                <li><a href="/transactions" @if(request()->is('transactions')) class="hover:text-gray-300 transition-colors duration-200 text-blue-900 border-b-4 pb-4.75 border-white" @else class="hover:text-gray-300 transition-colors duration-200 text-white" @endif>Transaction</a></li>
            </ul>
        </nav>
        <div class="flex gap-4">

    <div class="relative">
        <button type="button" class="flex items-center gap-3 text-white hover:text-gray-200 transition" onclick="toggleUserMenu()">
        <span class="text-lg font-semibold">Hai, {{ Auth::user()->name ?? 'Monager' }}</span>
        <img id="userDropdown" src="{{ Auth::user()->avatar ?? '/image/user.png' }}" alt="Profile" class="w-9 h-9 rounded-full ring-2 hover:cursor-pointer ring-white/60 object-cover"/>
        </button>
        <div id="userMenu" class="hidden absolute right-0 mt-3 w-48 rounded-xl bg-white shadow-xl border border-gray-200 overflow-hidden">
            <a href="/profile" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">Profile</a>
            <button type="button" class="w-full text-left px-4 py-3 hover:cursor-pointer text-red-600 hover:bg-red-50 transition" onclick="confirmLogout()">Logout</button>
        </div>

    <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
        @csrf
    </form>
    </div>

    <script>
    function toggleUserMenu() {
        const menu = document.getElementById('userMenu');
        menu.classList.toggle('hidden');
    }
    document.addEventListener('click', function (e) {
        const dropdown = document.getElementById('userDropdown');
        const menu = document.getElementById('userMenu');
        if (!dropdown.contains(e.target)) {
        menu.classList.add('hidden');
        }
    });

    function confirmLogout() {
        const ok = confirm("Apakah Anda yakin ingin logout?");
        if (ok) {
        document.getElementById('logoutForm').submit();
        }
    }
    </script>
    </div>
    </div>
</header>