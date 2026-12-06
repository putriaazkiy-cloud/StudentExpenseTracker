<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Ringkasan Keuangan</h2></x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4 space-y-6">
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Uang Masuk</p>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($income,0,',','.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Uang Digunakan</p>
                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($expense,0,',','.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow">
                <p class="text-gray-500">Sisa Saldo</p>
                <p class="text-2xl font-bold">Rp {{ number_format($balance,0,',','.') }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <h3 class="font-semibold mb-3">Transaksi Terbaru</h3>
            @forelse ($recent as $t)
                <div class="flex justify-between py-2 border-b">
                    <div>{{ $t->category->name }}
                        <span class="text-xs text-gray-400">{{ $t->transaction_date->format('d M') }}</span></div>
                    <div class="{{ $t->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $t->type == 'income' ? '+' : '-' }} Rp {{ number_format($t->amount,0,',','.') }}</div>
                </div>
            @empty
                <p class="text-gray-400">Belum ada transaksi.</p>
            @endforelse
        </div>

        
        {{-- Grafik Keuangan --}}
        <div class="grid lg:grid-cols-2 gap-6">

            {{-- Grafik Batang --}}
            <div class="bg-white p-5 rounded-xl shadow lg:col-span-2">
                <h3 class="font-semibold text-gray-800 mb-1">
                    Grafik Pemasukan dan Pengeluaran
                </h3>
                <p class="text-sm text-gray-500 mb-4">
                    Perbandingan transaksi bulanan tahun {{ now()->year }}
                </p>
                <div class="relative h-80">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            {{-- Diagram Lingkaran --}}
            <div class="bg-white p-5 rounded-xl shadow">
                <h3 class="font-semibold text-gray-800 mb-1">
                    Pengeluaran Berdasarkan Kategori
                </h3>
                <p class="text-sm text-gray-500 mb-4">
                    Distribusi pengeluaran tahun {{ now()->year }}
                </p>
                <div class="relative h-72">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            {{-- Grafik Garis --}}
            <div class="bg-white p-5 rounded-xl shadow">
                <h3 class="font-semibold text-gray-800 mb-1">
                    Perkembangan Saldo
                </h3>
                <p class="text-sm text-gray-500 mb-4">
                    Perubahan saldo kumulatif setiap bulan
                </p>
                <div class="relative h-72">
                    <canvas id="balanceChart"></canvas>
                </div>
            </div>

        </div>

        {{-- Data dari Laravel untuk Chart.js --}}
        <script type="application/json" id="chart-data">
            @php
    $chartData = [
        'income' => $monthlyIncome,
        'expense' => $monthlyExpense,
        'balance' => $monthlyBalance,
        'categoryLabels' => $categoryLabels,
        'categoryTotals' => $categoryTotals,
    ];
@endphp</script>

<script type="application/json" id="chart-data">{!! json_encode(
    $chartData,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) !!}</script>

        <div class="flex gap-3">
            <a href="{{ route('transactions.create', ['type'=>'income']) }}" class="px-4 py-2 bg-green-600 text-white rounded">+ Pemasukan</a>
            <a href="{{ route('transactions.create', ['type'=>'expense']) }}" class="px-4 py-2 bg-red-600 text-white rounded">+ Pengeluaran</a>
        </div>
    </div>
</x-app-layout>
