@extends('layouts.app')

@section('title', 'Transaction - Monage')

@section('content')
@php
    $summaryCards = [
        ['label' => 'Total Income', 'value' => $monthlyIncome, 'tone' => 'text-emerald-700', 'icon' => 'I', 'iconClass' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100'],
        ['label' => 'Total Expense', 'value' => $monthlyExpense, 'tone' => 'text-rose-700', 'icon' => 'E', 'iconClass' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-100'],
        ['label' => 'Net Balance', 'value' => $netbalance, 'tone' => $netbalance >= 0 ? 'text-blue-700' : 'text-rose-700', 'icon' => 'N', 'iconClass' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-100'],
    ];
@endphp

<main class="page-shell">
    <div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="overlay" class="absolute inset-0 bg-slate-950/50 opacity-0 backdrop-blur-sm transition-opacity duration-300"></div>
        <div id="modalBox" class="panel relative w-full max-w-lg translate-y-6 scale-95 p-6 opacity-0 transition duration-300">
            <button id="closeBtn" type="button" class="absolute right-4 top-4 rounded-full p-1 text-2xl leading-none text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">&times;</button>
            <h2 class="text-xl font-bold text-slate-900">Tambah Transaksi</h2>
            <p class="mt-1 text-sm text-slate-500">Masukkan detail transaksi dengan lengkap.</p>

            <form method="post" action="{{ route('transactions.store') }}" class="mt-5 space-y-4">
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

    <section class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Transactions</p>
            <h1 class="mt-1 text-3xl font-bold tracking-normal text-slate-900">Kelola Transaksi</h1>
            <p class="mt-2 text-sm text-slate-500">Filter pemasukan dan pengeluaran sesuai periode yang kamu butuhkan.</p>
        </div>
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <button id="openBtn" name="openBtn" class="btn-primary w-full sm:w-auto">
                <span class="text-lg leading-none">+</span>
                Add Transaction
            </button>
            <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-[1fr_auto] gap-2">
                <input type="month" id="month" name="month" value="{{ old('month', request('month', now()->format('Y-m'))) }}" class="form-control min-w-0">
                <button type="submit" class="btn-secondary">Filter</button>
            </form>
        </div>
    </section>

    <section class="mt-6 grid gap-4 md:grid-cols-3">
        @foreach ($summaryCards as $card)
            <article class="stat-card">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-3 text-2xl font-bold tracking-normal {{ $card['tone'] }}">Rp {{ number_format($card['value'], 0, ',', '.') }}</p>
                    </div>
                    <div class="stat-icon {{ $card['iconClass'] }}">{{ $card['icon'] }}</div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="panel mt-6 p-5">
        <form action="{{ route('transactions.index') }}" method="get" class="grid gap-3 md:grid-cols-[1fr_1fr_160px_auto]">
            <input name="startDate" type="date" value="{{ request('startDate') }}" class="form-control">
            <input name="endDate" type="date" value="{{ request('endDate') }}" class="form-control">
            <select name="type" id="filter_type" class="form-control">
                <option value="all" {{ request('type') === 'all' ? 'selected' : '' }}>All</option>
                <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Income</option>
                <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Expense</option>
            </select>
            <button type="submit" class="btn-primary w-full md:w-auto">Apply Filter</button>
        </form>

        <div class="mt-5 overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 bg-white text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-700">{{ $transaction->transaction_date->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $transaction->description ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $transaction->category->name }}</td>
                            <td class="px-4 py-3">
                                <span class="{{ $transaction->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-bold {{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $transactions->links() }}</div>
    </section>
</main>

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
@endsection
