<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite('resources/css/app.css')
    <title>Monage Transaction</title>
</head>
<body class="bg-slate-100 md:overflow-hidden">
        <header class="font-poppins bg-linear-to-r from-blue-600 to-indigo-600 backdrop-blur-3xl fixed top-0 left-0 w-full h-18 flex items-center justify-between px-6 border-b-2 border-indigo-700 shadow-2xl">
    <div class="flex">    
        <img src="/image/logo.png" alt="" class="w-10 h-10"><span class="text-white ml-2 mt-1 underline text-xl font-dollar">Monage</span>
    </div>
        <nav>
            <ul class="flex space-x-6 text-xl font-bold">
                <li><a href="/dashboard" class="hover:text-gray-300 transition-colors duration-200 text-white">Dashboard</a></li>
                <li><a href="/transactions" class="text-blue-900 hover:text-gray-300 transition-colors border-b-4 border-white pb-[19.5px] duration-200">Transaction</a></li>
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
    <main class="mt-24 mx-4 ">
        <div id="modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div id="overlay"
            class="absolute inset-0 bg-black/50 backdrop-blur-sm opacity-0 transition-opacity duration-300">
        </div>
            <div id="modalBox" class="bg-white w-full max-w-lg rounded-2xl p-6 relative">
                <button id="closeBtn"class="absolute top-4 right-4 text-2xl hover:cursor-pointer">&times;</button>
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
                    <input type="number" name="amount" value="{{ old('amount') }}" id="amount" placeholder="Jumlah Transaksi" class="border-2 w-full pl-1 border-gray-100 bg-slate-50">
                    <h1 class="font-semibold text-md py-1">Description</h1>
                    <input type="text" name="description" autocomplete="off" autocapitalize="on" id="description" value="{{ old('description') }}" placeholder="Deskripsi (Opsional)" class="pl-1 border-2 w-full border-gray-100 bg-slate-50">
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

        <div class="flex justify-between mx-5 mb-8">
            <div class="flex flex-col">
                <h1 class="text-2xl font-semibold font-poppins ">Transaction</h1>
                <p class="text-md text-gray-600">Manage all your income and expense together</p>
            </div>
            <div class="flex gap-5">
                <button id="openBtn" name="openBtn" class="bg-blue-500 hover:bg-blue-700 hover:cursor-pointer w-fit h-10 px-3 rounded-md font-semibold font-poppins text-white shadow-lg border-white border">+ Add Transaction</button>
                <form method="GET" action="{{ route('transactions.index') }}" class="">
                    <input type="month" id="month" name="month" value="{{ old('month', request('month', now()->format('Y-m'))) }}" class="bg-white hover:cursor-pointer w-fit h-10 rounded-md px-2 font-semibold font-poppins shadow-lg border-blue-300 border">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 hover:cursor-pointer w-fit h-10 px-3 rounded-md font-semibold font-poppins text-white shadow-lg border-white border">Filter</button>
                </form>
            </div>
        </div>
        <div class="grid md:grid-cols-3 lg:grid-cols-3 gap-4 mx-auto px-4">
            <div class="flex flex-col  bg-white rounded-2xl border border-slate-100 pb-5 shadow-md mt-">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                        <p class="text-lg font-semibold italic">Total Income</p>
                </div>
                <div class="pl-3 text-green-600 font-bold text-2xl font-poppins">
                    <p class="">Rp.<span class="pl-4">{{ number_format($monthlyIncome, 0, ',', '.') }}</span></p>
                </div>
            </div>

            <div class="flex flex-col  bg-white rounded-2xl border border-slate-100 pb-5 shadow-md mt-">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                        <p class="text-lg font-semibold italic">Total Expense</p>
                </div>
                <div class="pl-3 text-red-600 font-bold text-2xl font-poppins">
                    <p class="">Rp.<span class="pl-4">{{ number_format($monthlyExpense, 0, ',', '.') }}</span></p>
                </div>
            </div>

            <div class="flex flex-col bg-white rounded-2xl border border-slate-100 pb-5 shadow-md mt-">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                        <p class="text-lg font-semibold italic">Net Balance</p>
                </div>
                <div class="pl-3 text-green-600 font-bold text-2xl font-poppins">
                    <p class="">Rp.<span class="pl-4">{{ number_format($netbalance, 0, ',', '.') }}</span></p>
                </div>
            </div>
        </div>

        <div class="w-full mx-5 h-full bg-white mt-4 rounded-2xl border border-slate-100 shadow-md p-5 ">
            <form action="{{ route('transactions.index') }}" method="get">
                <div class="flex gap-4 font-semibold  ">
                    <input name="startDate" type="date" class="bg-slate-100 hover:cursor-pointer rounded-sm border-slate-50 shadow-md px-4">
                    <p class="mt-2">-</p>
                    <input name="endDate" type="date" class="bg-slate-100 hover:cursor-pointer rounded-sm border-slate-50 shadow-md px-4">
                    <select name="type" id="type" class="bg-slate-100 hover:cursor-pointer rounded-sm border-slate-50 shadow-md px-4">
                        <option value="all">All</option>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                    <button type="submit" class="bg-blue-500 hover:scale-110 transition-transform transform duration-150 hover:bg-blue-600 hover:cursor-pointer text-white px-4 py-2 rounded-md shadow-md">Filter</button>
                </div>
            </form>
            <div class="overflow-y-auto">
                <table class="bg-white w-full rounded-lg border border-slate-100 shadow-md h-full mt-6">
                    <thead class="bg-slate-100 text-center rounded-lg">
                        <tr>
                            <th class="border border-slate-300 px-4 py-2">Date</th>
                            <th class="border border-slate-300 px-4 py-2">Description</th>
                            <th class="border border-slate-300 px-4 py-2">Category</th>
                            <th class="border border-slate-300 px-4 py-2">Type</th>
                            <th class="border border-slate-300 px-4 py-2">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction )
                            <tr class="text-center">
                                <td class="border border-slate-300 px-4 py-2">{{ $transaction->transaction_date->format('d M Y') }}</td>
                                <td class="border border-slate-300 px-4 py-2">{{ $transaction->description ?? '-' }}</td>
                                <td class="border border-slate-300 px-4 py-2">{{ $transaction->category->name }}</td>
                                <td class="border border-slate-300 px-4 py-2">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                        {{ $transaction->type === 'income' 
                                            ? 'bg-green-100 text-green-600' 
                                            : 'bg-red-100 text-red-600' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td class="border border-slate-300 px-4 py-2">Rp. {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500">No transactions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $transactions->links() }}</div>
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

            requestAnimationFrame(() => {
            overlay.classList.remove('opacity-0');
            overlay.classList.add('opacity-100');

            modalBox.classList.remove('opacity-0', 'translate-y-6', 'scale-95');
            modalBox.classList.add('opacity-100', 'translate-y-0', 'scale-100');
            });
        }

        function closeModal() {

            overlay.classList.remove('opacity-100');
            overlay.classList.add('opacity-0');

            modalBox.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
            modalBox.classList.add('opacity-0', 'translate-y-6', 'scale-95');

            setTimeout(() => {
            modal.classList.add('hidden');
            }, 300);
        }

        openBtn.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        overlay.addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
            }
        });
    </script>
</body>
</html>