<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Kasbon</h2>
            <a href="{{ route('debts.index') }}" class="text-sm text-gray-600 underline">Kembali ke daftar</a>
        </div>
    </x-slot>

    @php
        $paid = $debt->payments->sum('amount');
        $remaining = $debt->total_amount - $paid;
        $badge = [
            'belum_bayar' => 'bg-red-100 text-red-800',
            'sebagian' => 'bg-yellow-100 text-yellow-800',
            'lunas' => 'bg-green-100 text-green-800',
        ][$debt->status];
        $label = ['belum_bayar' => 'Belum Bayar', 'sebagian' => 'Sebagian', 'lunas' => 'Lunas'][$debt->status];
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $isOwner = auth()->user()->role === 'owner';
    @endphp

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 border border-green-300 p-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-50 border border-red-300 p-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="text-sm text-gray-500">Pelanggan</div>
                        <div class="text-lg font-semibold text-gray-900">
                            {{ $debt->customer?->name ?? '(pelanggan dihapus)' }}
                        </div>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                </div>

                <div class="grid grid-cols-3 gap-4 mt-4 text-sm">
                    <div>
                        <div class="text-gray-500">Tanggal</div>
                        <div class="font-medium">{{ $debt->debt_date->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Jatuh tempo</div>
                        <div class="font-medium">{{ $debt->due_date?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Dicatat oleh</div>
                        <div class="font-medium">{{ $debt->creator?->name ?? '-' }}</div>
                    </div>
                </div>

                <table class="min-w-full text-sm mt-6">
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

                <div class="mt-4 space-y-1 text-sm text-right">
                    <div>Total kasbon: <span class="font-semibold">{{ $rp($debt->total_amount) }}</span></div>
                    <div>Sudah dibayar: <span class="font-semibold">{{ $rp($paid) }}</span></div>
                    <div class="text-base">Sisa utang: <span class="font-bold text-red-700">{{ $rp($remaining) }}</span></div>
                </div>

                @if ($debt->note)
                    <div class="mt-4 text-sm text-gray-600">Keterangan: {{ $debt->note }}</div>
                @endif

                <div class="mt-5 flex items-center justify-end gap-4">
                    @if ($isOwner)
                        @if ($debt->payments->isEmpty())
                            <form method="POST" action="{{ route('debts.destroy', $debt) }}"
                                  onsubmit="return confirm('Yakin hapus kasbon ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-sm text-red-600 hover:underline">Hapus Kasbon</button>
                            </form>
                        @else
                            <span class="text-xs text-gray-500">
                                Hapus semua pembayaran dulu untuk menghapus kasbon ini.
                            </span>
                        @endif
                    @endif

                    @if ($debt->status !== 'lunas')
                        <a href="{{ route('payments.create', ['debt' => $debt->id]) }}"
                        class="inline-flex items-center px-4 py-2 bg-emerald-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700">
                            Catat Pembayaran
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-6">
                <h3 class="font-semibold text-gray-800 mb-3">Riwayat Pembayaran</h3>

                @if ($debt->payments->isEmpty())
                    <div class="text-sm text-gray-500">Belum ada pembayaran.</div>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="px-3 py-2">Tanggal</th>
                                <th class="px-3 py-2 text-right">Nominal</th>
                                <th class="px-3 py-2">Keterangan</th>
                                <th class="px-3 py-2">Dicatat oleh</th>
                                <th class="px-3 py-2 text-right"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($debt->payments->sortBy('payment_date') as $payment)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2 text-right font-medium">{{ $rp($payment->amount) }}</td>
                                    <td class="px-3 py-2">{{ $payment->note ?? '-' }}</td>
                                    <td class="px-3 py-2">{{ $payment->creator?->name ?? '-' }}</td>
                                    <td class="px-3 py-2 text-right whitespace-nowrap">
                                        @if ($isOwner)
                                            <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                                  class="inline" onsubmit="return confirm('Yakin hapus pembayaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>