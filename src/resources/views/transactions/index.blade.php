<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Riwayat Transaksi</h2></x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100"><tr>
                    <th class="p-3">Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jumlah</th><th></th>
                </tr></thead>
                <tbody>
                @foreach ($transactions as $t)
                    <tr class="border-t">
                        <td class="p-3">{{ $t->transaction_date->format('d/m/Y') }}</td>
                        <td>{{ $t->category->name }}</td>
                        <td>{{ $t->description }}</td>
                        <td class="{{ $t->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $t->type == 'income' ? '+' : '-' }} Rp {{ number_format($t->amount,0,',','.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('transactions.destroy', $t) }}"
                                onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $transactions->links() }}</div>
    </div>
</x-app-layout>
