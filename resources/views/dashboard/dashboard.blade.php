@extends('layouts.app')

@section('title', 'Dashboard - Monage')

@section('content')
@php
    $stats = [
        ['label' => 'Saldo Saat Ini', 'value' => $balance, 'tone' => 'text-blue-700', 'icon' => 'S', 'iconClass' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-100'],
        ['label' => 'Pemasukan Bulan Ini', 'value' => $monthlyIncome, 'tone' => 'text-emerald-700', 'icon' => 'I', 'iconClass' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100'],
        ['label' => 'Pengeluaran Bulan Ini', 'value' => $monthlyExpenses, 'tone' => 'text-rose-700', 'icon' => 'E', 'iconClass' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-100'],
        ['label' => 'Total Pernah Ditabung', 'value' => $income, 'tone' => 'text-slate-900', 'icon' => 'T', 'iconClass' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200'],
    ];
@endphp

<section class="bg-blue-700 text-white">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-100">{{ now()->format('F Y') }}</p>
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-normal">Ringkasan Bulan Ini</h1>
                <p class="mt-2 max-w-2xl text-sm text-blue-100">Pantau arus kas, saldo, dan kategori pengeluaran dalam satu layar.</p>
            </div>
            <button id="openBtn" class="btn-secondary w-full border-white/20 bg-white text-blue-700 hover:bg-blue-50 sm:w-auto">
                <span class="text-lg leading-none">+</span>
                Tambah Transaksi
            </button>
        </div>
    </div>
</section>

<main class="page-shell">
    <div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="overlay" class="absolute inset-0 bg-slate-950/50 opacity-0 backdrop-blur-sm transition-opacity duration-300"></div>
        <div id="modalBox" class="panel relative w-full max-w-lg translate-y-6 scale-95 p-6 opacity-0 transition duration-300">
            <button id="closeBtn" type="button" class="absolute right-4 top-4 rounded-full p-1 text-2xl leading-none text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">&times;</button>
            <h2 class="text-xl font-bold text-slate-900">Tambah Transaksi</h2>
            <p class="mt-1 text-sm text-slate-500">Catat pemasukan atau pengeluaran baru.</p>

            <form method="post" action="{{ route('dashboard.store') }}" class="mt-5 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="type" class="form-label">Tipe</label>
                        <select name="type" id="type" class="form-control">
                            <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                    </div>
                    <div>
                        <label for="transaction_date" class="form-label">Tanggal</label>
                        <input type="date" name="transaction_date" id="transaction_date" value="{{ old('transaction_date') }}" class="form-control">
                    </div>
                </div>

                <div>
                    <label for="category_id" class="form-label">Kategori</label>
                    <select id="category_id" name="category_id" class="form-control">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount" class="form-label">Nominal</label>
                    <input type="number" name="amount" value="{{ old('amount') }}" id="amount" placeholder="Contoh: 50000" class="form-control">
                </div>

                <div>
                    <label for="description" class="form-label">Deskripsi</label>
                    <input type="text" name="description" autocomplete="off" id="description" value="{{ old('description') }}" placeholder="Opsional" class="form-control">
                </div>

                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="btn-primary w-full">Simpan Transaksi</button>
            </form>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="stat-card">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-3 text-2xl font-bold tracking-normal {{ $stat['tone'] }}">Rp {{ number_format($stat['value'], 0, ',', '.') }}</p>
                    </div>
                    <div class="stat-icon {{ $stat['iconClass'] }}">{{ $stat['icon'] }}</div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.45fr)_minmax(320px,0.75fr)]">
        <section class="panel p-5">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-lg font-bold text-slate-900">Arus Kas Bulan Ini</h2>
                <span class="text-sm font-medium text-slate-500">{{ now()->format('F Y') }}</span>
            </div>
            <div class="mt-5 h-64 sm:h-80">
                <canvas id="cashflowChart"></canvas>
            </div>
        </section>

        <section class="panel p-5">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-lg font-bold text-slate-900">Kategori Pengeluaran</h2>
                <span class="text-sm font-medium text-slate-500">{{ now()->format('F Y') }}</span>
            </div>
            <div class="mt-5 h-64 sm:h-80">
                <canvas id="expenseDonut"></canvas>
            </div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const modal = document.getElementById('modal');
const overlay = document.getElementById('overlay');
const modalBox = document.getElementById('modalBox');
const openBtn = document.getElementById('openBtn');
const closeBtn = document.getElementById('closeBtn');

function openModal() {
    modal.classList.remove('hidden');
    modal.classList.add('flex');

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
        modal.classList.remove('flex');
    }, 300);
}

openBtn.addEventListener('click', openModal);
closeBtn.addEventListener('click', closeModal);
overlay.addEventListener('click', closeModal);
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
    }
});

@if ($errors->any())
    openModal();
@endif
</script>
<script>
const chartColors = {
    blue: '#2563eb',
    green: '#059669',
    red: '#e11d48',
    amber: '#d97706',
    violet: '#7c3aed',
    slate: '#475569'
};

const donutLabels = @json($donutLabels);
const donutValues = @json($donutValues);
const donutCtx = document.getElementById('expenseDonut');

new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: donutLabels,
        datasets: [{
            data: donutValues,
            backgroundColor: [chartColors.red, chartColors.amber, chartColors.blue, chartColors.violet, chartColors.slate],
            borderColor: '#ffffff',
            borderWidth: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        const value = ctx.raw ?? 0;
                        return `${ctx.label}: Rp ${Number(value).toLocaleString('id-ID')}`;
                    }
                }
            }
        },
        cutout: '64%',
    }
});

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
                tension: 0.35,
                borderColor: chartColors.green,
                backgroundColor: 'rgba(5, 150, 105, 0.1)',
                borderWidth: 3,
                pointRadius: 4
            },
            {
                label: 'Pengeluaran',
                data: expenseData,
                tension: 0.35,
                borderColor: chartColors.red,
                backgroundColor: 'rgba(225, 29, 72, 0.1)',
                borderWidth: 3,
                pointRadius: 4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } }
        },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { callback: value => `Rp ${Number(value).toLocaleString('id-ID')}` } }
        }
    }
});
</script>
@endsection
