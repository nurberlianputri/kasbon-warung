<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @php
        $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="text-sm text-gray-500">Total utang beredar</div>
                    <div class="mt-1 text-2xl font-bold text-red-700">{{ $rp($outstanding) }}</div>
                    <div class="mt-1 text-xs text-gray-500">{{ $customersCount }} pelanggan berutang</div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="text-sm text-gray-500">Kasbon hari ini</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $rp($todayDebtSum) }}</div>
                    <div class="mt-1 text-xs text-gray-500">{{ $todayDebtCount }} transaksi</div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="text-sm text-gray-500">Pembayaran hari ini</div>
                    <div class="mt-1 text-2xl font-bold text-emerald-700">{{ $rp($todayPaymentSum) }}</div>
                    <div class="mt-1 text-xs text-gray-500">uang yang masuk</div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <div class="text-sm text-gray-500">Lewat jatuh tempo</div>
                    <div class="mt-1 text-2xl font-bold {{ $overdue->count() ? 'text-red-700' : 'text-gray-900' }}">
                        {{ $overdue->count() }} kasbon
                    </div>
                    <div class="mt-1 text-xs text-gray-500">belum lunas</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Utang terbesar</h3>
                    @forelse ($topDebtors as $row)
                        <div class="flex items-center justify-between border-t py-2 text-sm first:border-t-0">
                            <div>
                                <div class="font-medium text-gray-900">{{ $row['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $row['count'] }} kasbon belum lunas</div>
                            </div>
                            <div class="font-semibold text-red-700">{{ $rp($row['remaining']) }}</div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">Tidak ada utang yang belum lunas.</div>
                    @endforelse
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Kasbon lewat jatuh tempo</h3>
                    @forelse ($overdue->take(5) as $d)
                        <a href="{{ route('debts.show', $d) }}"
                           class="flex items-center justify-between border-t py-2 text-sm first:border-t-0 hover:bg-gray-50">
                            <div>
                                <div class="font-medium text-gray-900">{{ $d->customer?->name ?? '(dihapus)' }}</div>
                                <div class="text-xs text-red-600">Jatuh tempo {{ $d->due_date->format('d/m/Y') }}</div>
                            </div>
                            <div class="font-semibold text-red-700">
                                {{ $rp($d->total_amount - (int) $d->payments_sum_amount) }}
                            </div>
                        </a>
                    @empty
                        <div class="text-sm text-gray-500">Tidak ada kasbon yang lewat jatuh tempo.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-800">Transaksi terbaru</h3>
                    <a href="{{ route('history.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua</a>
                </div>

                @forelse ($recent as $r)
                    <div class="flex items-center justify-between border-t py-2 text-sm first:border-t-0">
                        <div class="flex items-center gap-3">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold
                                {{ $r['type'] === 'kasbon' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $r['type'] === 'kasbon' ? 'Kasbon' : 'Pembayaran' }}
                            </span>
                            <div>
                                <div class="font-medium text-gray-900">{{ $r['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $r['date']->format('d/m/Y') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-semibold {{ $r['type'] === 'kasbon' ? 'text-gray-900' : 'text-emerald-700' }}">
                                {{ $r['type'] === 'pembayaran' ? '+ ' : '' }}{{ $rp($r['amount']) }}
                            </span>
                            @if ($r['url'])
                                <a href="{{ $r['url'] }}" class="text-indigo-600 hover:underline">Detail</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-sm text-gray-500">Belum ada transaksi.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>