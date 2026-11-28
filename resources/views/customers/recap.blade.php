<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rekap Utang: {{ $customer->name }}</h2>
            <a href="{{ route('customers.index') }}" class="text-sm text-gray-600 underline">Kembali ke daftar</a>
        </div>
    </x-slot>

    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $labels = ['belum_bayar' => 'Belum Bayar', 'sebagian' => 'Sebagian', 'lunas' => 'Lunas'];
        $badges = [
            'belum_bayar' => 'bg-red-100 text-red-800',
            'sebagian' => 'bg-yellow-100 text-yellow-800',
            'lunas' => 'bg-green-100 text-green-800',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <div class="bg-white shadow-sm sm:rounded-lg p-5 text-sm">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <div class="text-gray-500">Nama</div>
                        <div class="font-semibold text-gray-900">{{ $customer->name }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Telepon</div>
                        <div class="font-medium">{{ $customer->phone ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Alamat</div>
                        <div class="font-medium">{{ $customer->address ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500">Total kasbon</div>
                    <div class="text-lg font-bold text-gray-900">{{ $rp($totalDebt) }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500">Total dibayar</div>
                    <div class="text-lg font-bold text-emerald-700">{{ $rp($totalPaid) }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500">Sisa utang</div>
                    <div class="text-lg font-bold text-red-700">{{ $rp($totalRemaining) }}</div>
                </div>
            </div>

            @forelse ($debts as $debt)
                @php
                    $paid = $debt->payments->sum('amount');
                    $remaining = $debt->total_amount - $paid;
                @endphp

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="flex items-center justify-between">
                        <div class="font-semibold text-gray-900">
                            Kasbon {{ $debt->debt_date->format('d/m/Y') }}
                            @if ($debt->due_date)
                                <span class="font-normal text-sm text-gray-500">
                                    &middot; jatuh tempo {{ $debt->due_date->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badges[$debt->status] }}">
                            {{ $labels[$debt->status] }}
                        </span>
                    </div>

                    <table class="min-w-full text-sm mt-3">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-3 py-2">Barang</th>
                                <th class="px-3 py-2 text-right">Jumlah</th>
                                <th class="px-3 py-2 text-right">Harga</th>
                                <th class="px-3 py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($debt->items as $item)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $item->item_name }}</td>
                                    <td class="px-3 py-2 text-right">{{ $item->quantity }}</td>
                                    <td class="px-3 py-2 text-right">{{ $rp($item->price) }}</td>
                                    <td class="px-3 py-2 text-right">{{ $rp($item->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if ($debt->payments->isNotEmpty())
                        <div class="mt-4 text-xs font-semibold uppercase tracking-wide text-gray-500">Pembayaran</div>
                        <table class="min-w-full text-sm mt-1">
                            <thead class="bg-gray-50 text-left text-gray-600">
                                <tr>
                                    <th class="px-3 py-2">Tanggal</th>
                                    <th class="px-3 py-2">Keterangan</th>
                                    <th class="px-3 py-2 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($debt->payments->sortBy('payment_date') as $p)
                                    <tr class="border-t">
                                        <td class="px-3 py-2">{{ $p->payment_date->format('d/m/Y') }}</td>
                                        <td class="px-3 py-2">{{ $p->note ?? '-' }}</td>
                                        <td class="px-3 py-2 text-right">{{ $rp($p->amount) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <div class="mt-3 text-sm text-right text-gray-700">
                        Total {{ $rp($debt->total_amount) }} &middot; Dibayar {{ $rp($paid) }} &middot;
                        <span class="font-bold text-red-700">Sisa {{ $rp($remaining) }}</span>
                    </div>

                    @if ($debt->note)
                        <div class="mt-2 text-sm text-gray-600">Keterangan: {{ $debt->note }}</div>
                    @endif

                    <div class="mt-2 text-right">
                        <a href="{{ route('debts.show', $debt) }}" class="text-sm text-indigo-600 hover:underline">Lihat detail</a>
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center text-gray-500">
                    Pelanggan ini belum memiliki kasbon.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>