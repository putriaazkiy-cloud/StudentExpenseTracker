<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">{{ $type == 'income' ? 'Catat Pemasukan' : 'Catat Pengeluaran' }}</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('transactions.store') }}" class="bg-white p-6 rounded-xl shadow space-y-4">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">

            <div>
                <label class="block text-sm">Kategori</label>
                <select name="category_id" class="w-full border border-gray-300 rounded p-2">
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm">Jumlah (Rp)</label>
                <input type="number" name="amount" class="w-full border border-gray-300 rounded p-2" required>
            </div>
            <div>
                <label class="block text-sm">Keterangan</label>
                <input type="text" name="description" class="w-full border border-gray-300 rounded p-2">
            </div>
            <div>
                <label class="block text-sm">Tanggal</label>
                <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" class="w-full border border-gray-300 rounded p-2" required>
            </div>
            @if ($errors->any())
                <p class="text-red-600 text-sm">{{ $errors->first() }}</p>
            @endif
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
