<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kasbon</h2>
            <a href="{{ route('debts.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Catat Kasbon
            </a>
        </div>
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
            <form method="GET" class="mb-4 flex gap-2">
                <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">Semua status</option>
                    @foreach ($badges as $key => [$text])
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $text }}</option>
                    @endforeach
                </select>
                <x-primary-button>Filter</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3 text-right">Sisa</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($debts as $debt)
                            @php
                                $sisa = $debt->total_amount - ($debt->payments_sum_amount ?? 0);
                                [$text, $cls] = $badges[$debt->status];
                            @endphp
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $debt->debt_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $debt->customer?->name ?? '(dihapus)' }}</td>
                                <td class="px-4 py-3 text-right">{{ $rp($debt->total_amount) }}</td>
                                <td class="px-4 py-3 text-right">{{ $rp($sisa) }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $cls }}">{{ $text }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('debts.show', $debt) }}" class="text-indigo-600 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada kasbon.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $debts->links() }}</div>
        </div>
    </div>
</x-app-layout>