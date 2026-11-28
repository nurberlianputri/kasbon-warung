<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Karyawan</h2>
            <a href="{{ route('employees.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                + Tambah Karyawan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 border border-green-300 p-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $employee->name }}</td>
                                <td class="px-4 py-3">{{ $employee->email }}</td>
                                <td class="px-4 py-3">
                                    @if ($employee->is_active)
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold bg-green-100 text-green-800">Aktif</span>
                                    @else
                                        <span class="rounded-full px-2 py-1 text-xs font-semibold bg-gray-200 text-gray-700">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('employees.edit', $employee) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('employees.toggle', $employee) }}" class="inline"
                                          onsubmit="return confirm('{{ $employee->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="ml-3 hover:underline {{ $employee->is_active ? 'text-red-600' : 'text-emerald-700' }}">
                                            {{ $employee->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>