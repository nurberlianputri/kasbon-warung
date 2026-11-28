<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Pelanggan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if (session('duplicate'))
                    <div class="mb-4 rounded-md bg-yellow-50 border border-yellow-300 p-3 text-sm text-yellow-800">
                        {{ session('duplicate') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('customers.store') }}">
                    <input type="hidden" name="confirm_duplicate" value="{{ session('duplicate') ? 1 : 0 }}">
                    @include('customers._form')

                    <div class="flex items-center gap-3 mt-6">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('customers.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>