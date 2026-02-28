<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        @vite('resources/css/app.css')
    <title>Monage Dashboard</title>
</head>
<body class="bg-slate-200 pt-18 lg:overflow-hidden">
    
    <header class="font-poppins bg-linear-to-r from-blue-600 to-indigo-600 backdrop-blur-3xl fixed top-0 left-0 w-full h-18 flex items-center justify-between px-6 border-b-2 border-indigo-700 shadow-2xl">
    <div class="flex">    
        <img src="/image/logo.png" alt="" class="w-10 h-10"><span class="text-white ml-2 mt-1 underline text-xl font-dollar">Monage</span>
    </div>
        <nav>
            <ul class="flex space-x-6 text-xl font-bold">
                <li><a href="/dashboard" class="hover:text-gray-300 transition-colors duration-200 border-b-4 border-white pb-[19.5px] text-blue-900">Dashboard</a></li>
                <li><a href="#" class="text-white hover:text-gray-300 transition-colors duration-200">Transaction</a></li>
            </ul>
        </nav>
        <div class="flex gap-4">

<div class="relative" id="userDropdown">
    <button type="button" class="flex items-center gap-3 text-white hover:text-gray-200 transition" onclick="toggleUserMenu()">
    <span class="text-lg font-semibold">Hai, {{ Auth::user()->name ?? 'Monager' }}</span>
    <img src="{{ Auth::user()->avatar ?? '/image/user.png' }}" alt="Profile" class="w-9 h-9 rounded-full ring-2 ring-white/60 object-cover"/>
    </button>
    <div id="userMenu" class="hidden absolute right-0 mt-3 w-48 rounded-xl bg-white shadow-xl border border-gray-200 overflow-hidden">
        <a href="{{ route('dashboard.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 transition">Profile</a>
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
        <script>
        function confirmLogout() {
            const confirmAction = confirm("Apakah Anda yakin ingin logout?");
            
            if (confirmAction) {
                localStorage.removeItem("token");
                localStorage.removeItem("user");

                sessionStorage.clear();

                window.location.href = "/login";
            }
        }
        </script>
        </div>
    </div>
    </header>
    <div class="bg-linear-to-r from-blue-600 to-indigo-600 shadow-blue-500 shadow-md ">
        <div class="mx-auto pt-5 px-14 pb-24">
            <h1 class="text-3xl font-bold text-white">Ringkasan Bulan Ini</h1>
        </div>
    </div>
    <main class="-mt-18 mx-8">
        <div id="modal"
        class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div id="overlay"
            class="absolute inset-0 bg-black/50 backdrop-blur-sm opacity-0 transition-opacity duration-300">
        </div>
            <div id="modalBox" class="bg-white w-full max-w-lg rounded-2xl p-6 relative">
                <button id="closeBtn"
                    class="absolute top-4 right-4 text-2xl hover:cursor-pointer">&times;
                </button>
                <h2 class="text-xl font-bold mb-4">Tambah Transaksi</h2>
                <form method="post" action="{{ route('transactions.store') }}">
                    @csrf
                    <h1 class="font-semibold text-md pb-1">Type</h1>
                    <div class="flex gap-4">
                        <select name="type" id="type" class="border-2 w-1/2 border-gray-100 bg-slate-50">
                            <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                        <input type="date" name="transaction_date" id="transaction_date" value="{{ old('transaction_date') }}" class="border-2 w-1/2 border-gray-100 bg-slate-50">
                    </div>
                    <h1 class="font-semibold text-md py-1">Kategori</h1>
                    <select name="category_id" class="border-2 w-full border-gray-100 bg-slate-50">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <h1 class="font-semibold text-md py-1">Total Transaction</h1>
                    <input type="number" name="amount" id="amount" placeholder="Jumlah Transaksi" class="border-2 w-full pl-1 border-gray-100 bg-slate-50">
                    <h1 class="font-semibold text-md py-1">Description</h1>
                    <input type="text" name="description" id="description" placeholder="Deskripsi (Opsional)" class="pl-1 border-2 w-full border-gray-100 bg-slate-50">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white w-full mt-4 p-2 rounded-md hover:cursor-pointer hover:scale-105 transition-transform duration-150 active:scale-90 active:bg-blue-500 ">Tambah Transaksi</button>
                    @if ($errors->any())
                    <script>
                        openModal();
                    </script>
                    <p class="text-red-500 text-sm text-center">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </p>
                    @endif
                </form>
            </div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mx-auto px-4">
            <div class="bg-white rounded-2xl border shadow-md border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Saldo Anda Saat Ini</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">{{ number_format($balance, 0, ',', '.') }}</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 pb-5 shadow-md">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Total Tabungan Anda</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">{{ number_format($monthlyIncome, 0, ',', '.') }}</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 pb-5 shadow-md">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Total Pengeluaran Anda</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">{{ number_format($monthlyExpenses, 0, ',', '.') }}</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 pb-5 shadow-md">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Total Uang Yang Anda Pernah Tabung</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">{{ number_format($income, 0, ',', '.') }}</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>
        </div>
        <button id="openBtn" class="hover:scale-110 transform border-white border-2 transition-transform duration-500 absolute right-10 bottom-2  bg-blue-700 w-20 h-20 rounded-full ">
            <svg class="flex mx-auto justify-center items-center" fill="#ffffff" width="50px" height="64px" viewBox="0 0 22 22" xmlns="http://www.w3.org/2000/svg" id="memory-plus-circle"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M21 7V15H20V17H19V18H18V19H17V20H15V21H7V20H5V19H4V18H3V17H2V15H1V7H2V5H3V4H4V3H5V2H7V1H15V2H17V3H18V4H19V5H20V7H21M17 6V5H16V4H14V3H8V4H6V5H5V6H4V8H3V14H4V16H5V17H6V18H8V19H14V18H16V17H17V16H18V14H19V8H18V6H17M10 6H12V10H16V12H12V16H10V12H6V10H10V6Z"></path></g></svg>
        </button>
        <div class="flex justify-center mt-10 gap-8">
            <div class="bg-white w-full max-w-5xl rounded-2xl border border-slate-100 shadow-md p-6">
                <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-800">Arus Kas Bulan Ini</h2>
                <span class="text-sm text-slate-500">{{ now()->format('F Y') }}</span>
                </div>

            <div class="mt-5">
                <canvas id="cashflowChart" height="100"></canvas>
            </div>
        </div>
        <div class="bg-white w-full max-w-4xl rounded-2xl border border-slate-100 shadow-md p-4">
            <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-bold text-slate-800">Kategori Pengeluaran (Bulan Ini)</h2>
            <span class="text-sm text-slate-500">{{ now()->format('F Y') }}</span>
            </div>

            <div class="h-64 flex items-center justify-center">
            <canvas id="expenseDonut"></canvas>
            </div>
        </div>
        </div>
    </main>
    <script>
    const modal = document.getElementById('modal');
    const overlay = document.getElementById('overlay');
    const modalBox = document.getElementById('modalBox');

    const openBtn = document.getElementById('openBtn');
    const closeBtn = document.getElementById('closeBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    function openModal() {
        modal.classList.remove('hidden');

        // biar transition kebaca (nunggu 1 frame)
        requestAnimationFrame(() => {
        overlay.classList.remove('opacity-0');
        overlay.classList.add('opacity-100');

        modalBox.classList.remove('opacity-0', 'translate-y-6', 'scale-95');
        modalBox.classList.add('opacity-100', 'translate-y-0', 'scale-100');
        });
    }

    function closeModal() {
        // animasi keluar dulu
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');

        modalBox.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
        modalBox.classList.add('opacity-0', 'translate-y-6', 'scale-95');

        // setelah animasi selesai, baru hidden
        setTimeout(() => {
        modal.classList.add('hidden');
        }, 300);
    }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // klik area gelap untuk close
    overlay.addEventListener('click', closeModal);

    // ESC untuk close
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
        }
    });
    </script>
    <script>
        const donutLabels = @json($donutLabels);
        const donutValues = @json($donutValues);
        const donutCtx = document.getElementById('expenseDonut');

        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
            labels: donutLabels,
            datasets: [{
                data: donutValues,
                borderWidth: 2,
            }]
            },
            options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                callbacks: {
                    label: function(ctx) {
                    const v = ctx.raw ?? 0;
                    return `${ctx.label}: Rp ${Number(v).toLocaleString('id-ID')}`;
                    }
                }
                }
            },
            cutout: '60%',
            }
        });
        </script>

    <script>
    const incomeData = @json($incomeWeeks);
    const expenseData = @json($expenseWeeks);
    const ctx = document.getElementById('cashflowChart');

    new Chart(ctx, {
        type: 'line',
        data: {
        labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
        datasets: [
            {
            label: 'Pemasukan',
            data: incomeData,
            tension: 0.4,
            borderWidth: 3
            },
            {
            label: 'Pengeluaran',
            data: expenseData,
            tension: 0.4,
            borderWidth: 3
            }
        ]
        },
        options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' }
        },
        scales: {
            y: { beginAtZero: true }
            }
        }
    });
</script>
</body>
</html>