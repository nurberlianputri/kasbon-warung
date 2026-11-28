<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pembayaran Utang</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-300 p-3 text-sm text-red-800">
                    <ul class="list-disc ms-5">
                        @foreach (array_unique($errors->all()) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($debts->isEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-center text-gray-600">
                    Tidak ada kasbon yang belum lunas.
                    <div class="mt-3">
                        <a href="{{ route('debts.index') }}" class="text-indigo-600 underline text-sm">Lihat daftar kasbon</a>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ route('payments.store') }}"
                      x-data="paymentForm(@js($debts), @js(old('debt_id', $selected ?: '')), @js((int) old('amount', 0)))"
                      @keydown.enter="next($event)"
                      class="bg-white shadow-sm sm:rounded-lg p-6">
                    @csrf

                    <div>
                        <x-input-label for="debt_id" value="Pilih kasbon" />
                        <select id="debt_id" name="debt_id" x-model="debtId" data-nav autofocus required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">- Pilih kasbon -</option>
                            @foreach ($debts as $d)
                                <option value="{{ $d['id'] }}">{{ $d['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-3 rounded-md bg-gray-50 px-3 py-2 text-sm" x-show="debt" x-cloak>
                        Sisa utang saat ini:
                        <span class="font-bold text-red-700" x-text="fmt(remaining) || 'Rp 0'"></span>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="payment_date" value="Tanggal bayar (otomatis hari ini)" />
                        <input id="payment_date" name="payment_date" type="date" data-nav required
                               value="{{ old('payment_date', now()->toDateString()) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>

                    <div class="mt-4">
                        <x-input-label for="amount_view" value="Nominal pembayaran" />
                        <div class="flex gap-2 mt-1">
                            <input id="amount_view" type="text" inputmode="numeric" placeholder="Rp 0" data-nav
                                   :value="fmt(amount)"
                                   @input="amount = digits($event.target.value); $event.target.value = fmt(amount)"
                                   class="block w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <button type="button" @click="payFull()" :disabled="!debt"
                                    class="whitespace-nowrap rounded-md bg-emerald-600 px-3 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-emerald-700 disabled:opacity-40">
                                Bayar Lunas
                            </button>
                        </div>
                        <input type="hidden" name="amount" :value="amount">

                        <div class="mt-2 text-sm" x-show="debt" x-cloak>
                            <template x-if="after >= 0">
                                <span class="text-gray-600">
                                    Sisa setelah dibayar:
                                    <span class="font-semibold" x-text="fmt(after) || 'Rp 0 (lunas)'"></span>
                                </span>
                            </template>
                            <template x-if="after < 0">
                                <span class="font-semibold text-red-600">Nominal melebihi sisa utang.</span>
                            </template>
                        </div>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="note" value="Keterangan (opsional)" />
                        <input id="note" name="note" type="text" maxlength="255" data-nav
                               value="{{ old('note') }}" placeholder="Contoh: cicilan pertama"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>

                    <div class="flex items-center gap-3 mt-6">
                        <x-primary-button>Simpan Pembayaran</x-primary-button>
                        <a href="{{ route('debts.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                        <span class="ms-auto text-xs text-gray-500">
                            Enter = kolom berikutnya &middot; Ctrl + Enter = simpan
                        </span>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        function paymentForm(debts, debtId, amount) {
            return {
                debts,
                debtId: debtId ? String(debtId) : '',
                amount: parseInt(amount) || 0,
                fmt(n) { return n ? 'Rp ' + Number(n).toLocaleString('id-ID') : ''; },
                digits(s) { return parseInt(String(s).replace(/\D/g, '')) || 0; },
                get debt() { return this.debts.find(d => String(d.id) === this.debtId); },
                get remaining() { return this.debt ? this.debt.remaining : 0; },
                get after() { return this.remaining - this.amount; },
                payFull() { this.amount = this.remaining; },
                next(e) {
                    const el = e.target;
                    if (el.tagName === 'BUTTON' || el.tagName === 'A') return;
                    e.preventDefault();

                    if (e.ctrlKey) { this.$root.requestSubmit(); return; }

                    const nav = [...this.$root.querySelectorAll('[data-nav]')];
                    const i = nav.indexOf(el);
                    if (i === nav.length - 1) { this.$root.requestSubmit(); return; }
                    nav[i + 1].focus();
                    if (nav[i + 1].select) nav[i + 1].select();
                },
            };
        }
    </script>
</x-app-layout>