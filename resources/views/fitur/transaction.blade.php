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
    <main class="mt-24 mx-4 ">
        <div class="flex justify-between mx-5 mb-8">
            <div class="flex flex-col">
                <h1 class="text-2xl font-semibold font-poppins ">Transaction</h1>
                <p class="text-md text-gray-600">Manage all your income and expense together</p>
            </div>
            <div class="flex gap-5">
                <button class="bg-blue-500 hover:bg-blue-700 hover:cursor-pointer w-fit h-10 px-3 rounded-md font-semibold font-poppins text-white shadow-lg border-white border">+ Add Transaction</button>
                <input type="month" id="monthPicker"  class="bg-white hover:cursor-pointer w-fit h-10 rounded-md px-2 font-semibold font-poppins shadow-lg border-blue-300 border">
                <script>
                    const monthInput = document.getElementById("monthPicker");

                    const now = new Date();
                    const year = now.getFullYear();
                    const month = String(now.getMonth() + 1).padStart(2, "0");

                    monthInput.value = `${year}-${month}`;
                </script>
                <select name="type" id="type" class="bg-white h-10 hover:cursor-pointer rounded-md font-semibold font-poppins px-3 shadow-lg border-blue-300 border">
                    <option value="all">All</option>
                    <option value="income">Income</option>
                    <option value="expense">Expense</option>
                </select>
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
                        <p class="text-lg font-semibold italic">Total Income</p>
                </div>
                <div class="pl-3 text-green-600 font-bold text-2xl font-poppins">
                    <p class="">Rp.<span class="pl-4">1.000.000.000</span></p>
                </div>
            </div>

            <div class="flex flex-col bg-white rounded-2xl border border-slate-100 pb-5 shadow-md mt-">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                        <p class="text-lg font-semibold italic">Total Income</p>
                </div>
                <div class="pl-3 text-green-600 font-bold text-2xl font-poppins">
                    <p class="">Rp.<span class="pl-4">1.000.000.000</span></p>
                </div>
            </div>
        </div>

        <div class="w-full mx-5 h-full bg-white mt-10 rounded-2xl border border-slate-100 shadow-md p-5">
            <div class="flex gap-4 font-semibold  ">
                <input id="datePicker" type="date" class="bg-slate-100 hover:cursor-pointer rounded-sm border-slate-50 shadow-md px-4">
                <select name="category" id="categorySelect" class="bg-slate-100 hover:cursor-pointer rounded-sm border-slate-50 shadow-md px-4">
                    @foreach ( $categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="type" id="type" class="bg-slate-100 hover:cursor-pointer rounded-sm border-slate-50 shadow-md px-4">
                    <option value="all">All</option>
                    <option value="income">Income</option>
                    <option value="expense">Expense</option>
                </select>
                <button class="bg-blue-500 hover:scale-110 transition-transform transform duration-150 hover:bg-blue-600 hover:cursor-pointer text-white px-4 py-2 rounded-md shadow-md">Filter</button>
            </div>
        </div>
        <table >

        </table>
    </main>
</body>
</html>