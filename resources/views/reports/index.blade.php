<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="page-title">Laporan Keuangan</h2>
            <p class="text-gray-500 text-sm mt-1">Analisis finansial berdasarkan periode</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Date Filter -->
            <div class="card-modern p-6 mb-6">
                <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="input-modern">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="input-modern">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                            class="btn-success">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Export CSV
                        </a>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="card-modern overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Pendapatan</p>
                                <p class="text-3xl font-bold text-green-600 mt-1">Rp
                                    {{ number_format($totalIncome, 0, ',', '.') }}</p>
                            </div>
                            <div class="icon-container icon-gradient-green">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="h-1 bg-gradient-to-r from-green-400 to-emerald-500"></div>
                </div>
                <div class="card-modern overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Pengeluaran</p>
                                <p class="text-3xl font-bold text-red-600 mt-1">Rp
                                    {{ number_format($totalExpense, 0, ',', '.') }}</p>
                            </div>
                            <div class="icon-container icon-gradient-red">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="h-1 bg-gradient-to-r from-red-400 to-rose-500"></div>
                </div>
                <div class="card-modern overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Laba/Rugi Bersih</p>
                                <p
                                    class="text-3xl font-bold {{ $netProfit >= 0 ? 'text-indigo-600' : 'text-red-600' }} mt-1">
                                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="icon-container icon-gradient-blue">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="h-1 bg-gradient-to-r from-indigo-400 to-purple-500"></div>
                </div>
            </div>

            <!-- Category Breakdown -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Income by Category -->
                <div class="card-modern p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-500"></div>
                        Pendapatan per Kategori
                    </h3>
                    @if($incomeByCategory->count() > 0)
                        <div class="space-y-4">
                            @foreach($incomeByCategory as $item)
                                @php
                                    $percentage = $totalIncome > 0 ? ($item->total / $totalIncome) * 100 : 0;
                                @endphp
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $item->name }}</span>
                                        <span class="text-sm font-semibold text-green-600">Rp
                                            {{ number_format($item->total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-green-400 to-emerald-500 h-2 rounded-full transition-all duration-500"
                                            style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                            <p class="text-gray-500 text-sm">Tidak ada pendapatan dalam periode ini</p>
                        </div>
                    @endif
                </div>

                <!-- Expense by Category -->
                <div class="card-modern p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-red-500"></div>
                        Pengeluaran per Kategori
                    </h3>
                    @if($expenseByCategory->count() > 0)
                        <div class="space-y-4">
                            @foreach($expenseByCategory as $item)
                                @php
                                    $percentage = $totalExpense > 0 ? ($item->total / $totalExpense) * 100 : 0;
                                @endphp
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $item->name }}</span>
                                        <span class="text-sm font-semibold text-red-600">Rp
                                            {{ number_format($item->total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-red-400 to-rose-500 h-2 rounded-full transition-all duration-500"
                                            style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <p class="text-gray-500 text-sm">Tidak ada pengeluaran dalam periode ini</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Daily Summary -->
            <div class="card-modern overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Ringkasan Harian</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-right">Pendapatan</th>
                                <th class="text-right">Pengeluaran</th>
                                <th class="text-right">Laba/Rugi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailySummary as $day)
                                <tr>
                                    <td class="whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($day->transaction_date)->format('d M Y') }}
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-right text-green-600 font-medium">
                                        Rp {{ number_format($day->income, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-right text-red-600 font-medium">
                                        Rp {{ number_format($day->expense, 0, ',', '.') }}
                                    </td>
                                    <td
                                        class="whitespace-nowrap text-sm text-right font-semibold {{ $day->profit >= 0 ? 'text-indigo-600' : 'text-red-600' }}">
                                        Rp {{ number_format($day->profit, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-12">
                                        <p class="text-gray-500">Tidak ada transaksi dalam periode ini</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Transaction Details -->
            <div class="card-modern overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Detail Transaksi</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Deskripsi</th>
                                <th class="text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td class="whitespace-nowrap text-sm text-gray-600">
                                        {{ $transaction->transaction_date->format('d M Y') }}
                                    </td>
                                    <td class="whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $transaction->category->name }}
                                    </td>
                                    <td class="whitespace-nowrap">
                                        <span
                                            class="badge {{ $transaction->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                                            {{ $transaction->type === 'income' ? 'Pendapatan' : 'Pengeluaran' }}
                                        </span>
                                    </td>
                                    <td class="text-sm text-gray-500 max-w-xs truncate">
                                        {{ $transaction->description ?? '-' }}
                                    </td>
                                    <td
                                        class="whitespace-nowrap text-sm text-right font-semibold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }}
                                        {{ $transaction->formatted_amount }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-12">
                                        <p class="text-gray-500">Tidak ada transaksi dalam periode ini</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>