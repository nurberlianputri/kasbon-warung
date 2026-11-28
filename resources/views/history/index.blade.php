<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Transaksi</h2>
    </x-slot>

    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $badges = [
            'belum_bayar' => ['Belum Bayar', 'bg-red-100 text-red-800'],
            'sebagian' => ['Sebagian', 'bg-yellow-100 text-yellow-800'],
            'lunas' => ['Lunas', 'bg-green-100 text-green-800'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <form method="GET" class="mb-4 grid grid-cols-1 sm:grid-cols-5 gap-2 items-end">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Dari tanggal</label>
                    <input type="date" name="from" value="{{ request('from') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Sampai tanggal</label>
                    <input type="date" name="to" value="{{ request('to') }}"
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Jenis</label>
                    <select name="type" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Semua</option>
                        <option value="kasbon" @selected(request('type') === 'kasbon')>Kasbon</option>
                        <option value="pembayaran" @selected(request('type') === 'pembayaran')>Pembayaran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Nama pelanggan</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari..."
                           class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                </div>
                <div class="flex gap-2">
                    <x-primary-button>Filter</x-primary-button>
                    <a href="{{ route('history.index') }}" class="self-center text-sm text-gray-600 underline">Reset</a>
                </div>
            </form>

            <div class="mb-4 grid grid-cols-2 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500">Total kasbon (sesuai filter)</div>
                    <div class="text-lg font-bold text-gray-900">{{ $rp($totalKasbon) }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500">Total pembayaran (sesuai filter)</div>
                    <div class="text-lg font-bold text-emerald-700">{{ $rp($totalBayar) }}</div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3">Keterangan / Status</th>
                            <th class="px-4 py-3 text-right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $r)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $r['date']->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold
                                        {{ $r['type'] === 'kasbon' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $r['type'] === 'kasbon' ? 'Kasbon' : 'Pembayaran' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $r['customer'] }}</td>
                                <td class="px-4 py-3 text-right font-medium
                                    {{ $r['type'] === 'pembayaran' ? 'text-emerald-700' : 'text-gray-900' }}">
                                    {{ $r['type'] === 'pembayaran' ? '+ ' : '' }}{{ $rp($r['amount']) }}
                                </td>
                                <td class="px-4 py-3">
                                    @if ($r['status'])
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $badges[$r['status']][1] }}">
                                            {{ $badges[$r['status']][0] }}
                                        </span>
                                    @endif
                                    @if ($r['note'])
                                        <span class="text-gray-600">{{ $r['note'] }}</span>
                                    @endif
                                    @if (! $r['status'] && ! $r['note'])
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($r['debt_id'])
                                        <a href="{{ route('debts.show', $r['debt_id']) }}" class="text-indigo-600 hover:underline">Detail</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Tidak ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>