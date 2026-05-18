<header class="fixed left-0 top-0 z-40 h-18 w-full border-b border-white/20 bg-blue-700/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex h-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3">
            <img src="/image/logo.png" alt="Monage" class="h-10 w-10 rounded-lg bg-white/10 object-contain p-1">
            <span class="text-xl font-bold tracking-normal text-white">Monage</span>
        </a>

        <nav class="hidden items-center gap-2 md:flex">
            <a href="/dashboard" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->is('dashboard') ? 'bg-white text-blue-700 shadow-sm' : 'text-blue-50 hover:bg-white/10 hover:text-white' }}">Dashboard</a>
            <a href="/transactions" class="rounded-lg px-4 py-2 text-sm font-semibold transition {{ request()->is('transactions') ? 'bg-white text-blue-700 shadow-sm' : 'text-blue-50 hover:bg-white/10 hover:text-white' }}">Transaction</a>
        </nav>

        <div class="relative">
            <button type="button" class="flex items-center gap-3 rounded-lg px-2 py-1.5 text-white transition hover:bg-white/10" onclick="toggleUserMenu()" aria-expanded="false" aria-controls="userMenu">
                <span class="hidden max-w-40 truncate text-sm font-semibold sm:block">Hai, {{ Auth::user()->name ?? 'Monager' }}</span>
                <img id="userDropdown" src="{{ Auth::user()->avatar ?? '/image/user.png' }}" alt="Profile" class="h-9 w-9 rounded-full object-cover ring-2 ring-white/60">
            </button>

            <div id="userMenu" class="hidden absolute right-0 mt-3 w-56 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl">
                <div class="border-b border-slate-100 px-4 py-3 md:hidden">
                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name ?? 'Monager' }}</p>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <a href="/dashboard" class="rounded-md px-3 py-2 text-center text-sm font-semibold {{ request()->is('dashboard') ? 'bg-blue-50 text-blue-700' : 'bg-slate-50 text-slate-700' }}">Dashboard</a>
                        <a href="/transactions" class="rounded-md px-3 py-2 text-center text-sm font-semibold {{ request()->is('transactions') ? 'bg-blue-50 text-blue-700' : 'bg-slate-50 text-slate-700' }}">Transaction</a>
                    </div>
                </div>
                <a href="/profile" class="block px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Profile</a>
                <button type="button" class="w-full px-4 py-3 text-left text-sm font-medium text-red-600 transition hover:bg-red-50" onclick="confirmLogout()">Logout</button>
            </div>

            <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
            </form>
        </div>
    </div>
</header>

<script>
function toggleUserMenu() {
    document.getElementById('userMenu').classList.toggle('hidden');
}

document.addEventListener('click', function (event) {
    const menu = document.getElementById('userMenu');
    const trigger = event.target.closest('[aria-controls="userMenu"]');

    if (!trigger && !menu.contains(event.target)) {
        menu.classList.add('hidden');
    }
});

function confirmLogout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        document.getElementById('logoutForm').submit();
    }
}
</script>
