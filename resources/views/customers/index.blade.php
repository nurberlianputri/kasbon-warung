<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pelanggan</h2>
            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Tambah Pelanggan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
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

            <form method="GET" class="mb-4 flex gap-2">
                <x-text-input name="q" type="text" class="block w-full"
                    placeholder="Cari nama atau nomor telepon..." :value="request('q')" />
                <x-primary-button>Cari</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Telepon</th>
                            <th class="px-4 py-3">Alamat</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $customer->name }}</td>
                                <td class="px-4 py-3">{{ $customer->phone ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $customer->address ?? '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('customers.recap', $customer) }}"
                                       class="text-emerald-700 hover:underline">Rekap</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="ml-3 text-indigo-600 hover:underline">Edit</a>
                                    @if (auth()->user()->role === 'owner')
                                        <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                              class="inline" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ml-3 text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>