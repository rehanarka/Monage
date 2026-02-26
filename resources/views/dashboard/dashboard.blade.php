<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite('resources/css/app.css')
    <title>Monage Dashboard</title>
</head>
<body class="bg-slate-200 pt-18 lg:overflow-hidden">
    <header class="bg-linear-to-r from-blue-600 to-indigo-600 backdrop-blur-3xl fixed top-0 left-0 w-full h-18 flex items-center justify-between px-6 border-b-2 border-indigo-700 shadow-2xl">
    <div class="flex">    
        <img src="/image/logo.png" alt="" class="w-10 h-10"><span class="text-white ml-2 mt-1 font-bold underline italic text-xl">Monage</span>
    </div>
        <nav>
            <ul class="flex space-x-6 text-xl font-bold">
                <li><a href="/dashboard" class="hover:text-gray-300 transition-colors duration-200 border-b-4 border-white pb-[19.5px] text-blue-900">Dashboard</a></li>
                <li><a href="#" class="text-white hover:text-gray-300 transition-colors duration-200">Transaction</a></li>
                <li><a href="#" class="text-white hover:text-gray-300 transition-colors duration-200">Target</a></li>
                <li><a href="#" class="text-white hover:text-gray-300 transition-colors duration-200">Logout</a></li>
            </ul>
        </nav>
        <div class="text-white text-lg font-semibold">Hai, Rehan</div>
    </header>
    <div class="bg-linear-to-r from-blue-600 to-indigo-600">
        <div class="mx-auto pt-5 px-14 pb-24">
            <h1 class="text-3xl font-bold text-white">Ringkasan Bulan Ini</h1>
        </div>
    </div>
    <main class="-mt-9 mx-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-xm border border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Saldo Anda Saat Ini</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">12.450.000</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>

            <div class="bg-white rounded-2xl shadow-xm border border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Total Tabungan Anda</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">12.450.000</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>

            <div class="bg-white rounded-2xl shadow-xm border border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Total Pengeluaran Anda</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">12.450.000</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>

            <div class="bg-white rounded-2xl shadow-xm border border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <div class=" w-10 h-10 rounded-full bg-blue-500 m-2 flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-2xl pb-2">💳</span>
                    </div>
                    <p class="text-lg font-semibold italic">Belum Ngerti Mau Buat Apa</p>
                </div>
                <div class="flex ml-4">
                    <p class="text-2xl font-bold mr-2">Rp.</p><span class="text-2xl font-bold">12.450.000</span>
                </div>
                <div class="ml-4 pt-2 text-md">Lebih dari 10% dibanding bulan lalu</div>
            </div>
        </div>
    </main>
</body>
</html>