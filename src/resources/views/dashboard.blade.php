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

        {{-- TODO (teman): tambahkan kartu Grafik Pengeluaran (Chart.js) di sini --}}

        <div class="flex gap-3">
            <a href="{{ route('transactions.create', ['type'=>'income']) }}" class="px-4 py-2 bg-green-600 text-white rounded">+ Pemasukan</a>
            <a href="{{ route('transactions.create', ['type'=>'expense']) }}" class="px-4 py-2 bg-red-600 text-white rounded">+ Pengeluaran</a>
        </div>
    </div>
</x-app-layout>
