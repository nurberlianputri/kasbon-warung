<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Kasbon</h2>
    </x-slot>

    @php
        $rows = old('items', [['name' => '', 'quantity' => 1, 'price' => 0]]);
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 border border-red-300 p-3 text-sm text-red-800">
                    <ul class="list-disc ms-5">
                        @foreach (array_unique($errors->all()) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('debts.store') }}"
                  x-data="kasbonForm(@js($items), @js($rows))"
                  @keydown.enter="next($event)"
                  class="bg-white shadow-sm sm:rounded-lg p-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="customer_id" value="Pelanggan" />
                        <select id="customer_id" name="customer_id" data-nav autofocus required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">- Pilih pelanggan -</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="debt_date" value="Tanggal (otomatis hari ini)" />
                        <input id="debt_date" name="debt_date" type="date" data-nav required
                               value="{{ old('debt_date', now()->toDateString()) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                </div>

                <div class="mt-6">
                    <div class="grid grid-cols-12 gap-2 text-xs font-semibold text-gray-600 mb-1">
                        <div class="col-span-4">Nama Barang</div>
                        <div class="col-span-2">Jumlah</div>
                        <div class="col-span-3">Harga</div>
                        <div class="col-span-2 text-right">Subtotal</div>
                        <div class="col-span-1"></div>
                    </div>

                    <template x-for="(row, i) in rows" :key="i">
                        <div class="grid grid-cols-12 gap-2 mb-2 items-center">
                            <div class="col-span-4">
                                <input type="text" :name="`items[${i}][name]`" x-model="row.name"
                                       @change="fillPrice(row)" list="item-list" autocomplete="off"
                                       placeholder="Contoh: Beras 5 kg" data-nav data-name
                                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            </div>
                            <div class="col-span-2">
                                <input type="number" min="1" :name="`items[${i}][quantity]`"
                                       x-model.number="row.quantity" data-nav
                                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            </div>
                            <div class="col-span-3">
                                <input type="text" inputmode="numeric" placeholder="Rp 0"
                                       :value="fmt(row.price)"
                                       @input="row.price = digits($event.target.value); $event.target.value = fmt(row.price)"
                                       data-nav data-price
                                       class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                                <input type="hidden" :name="`items[${i}][price]`" :value="row.price">
                            </div>
                            <div class="col-span-2 text-right text-sm font-medium text-gray-800"
                                 x-text="fmt(sub(row)) || 'Rp 0'"></div>
                            <div class="col-span-1 text-right">
                                <button type="button" @click="removeRow(i)" tabindex="-1"
                                        class="text-red-500 hover:text-red-700 text-lg leading-none"
                                        title="Hapus baris">&times;</button>
                            </div>
                        </div>
                    </template>

                    <datalist id="item-list">
                        @foreach ($items as $it)
                            <option value="{{ $it->name }}"></option>
                        @endforeach
                    </datalist>

                    <div class="flex items-center justify-between mt-3">
                        <button type="button" @click="addRow()"
                                class="text-sm font-semibold text-emerald-700 hover:underline">
                            + Tambah barang lain
                        </button>
                        <div class="text-sm">
                            <span class="text-gray-600">Total Kasbon (otomatis):</span>
                            <span class="ms-2 inline-block rounded bg-emerald-50 px-3 py-1 font-bold text-emerald-800"
                                  x-text="fmt(total) || 'Rp 0'"></span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                    <div>
                        <x-input-label for="due_date" value="Jatuh tempo (opsional)" />
                        <input id="due_date" name="due_date" type="date" data-nav data-due
                               value="{{ old('due_date') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <x-input-label for="note" value="Keterangan (opsional)" />
                        <input id="note" name="note" type="text" data-nav maxlength="255"
                               value="{{ old('note') }}" placeholder="Contoh: dibayar akhir pekan"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-6">
                    <x-primary-button>Simpan Kasbon</x-primary-button>
                    <a href="{{ route('debts.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    <span class="ms-auto text-xs text-gray-500">
                        Enter = kolom berikutnya &middot; Ctrl + Enter = simpan
                    </span>
                </div>
            </form>
        </div>
    </div>

    <script>
        function kasbonForm(items, rows) {
            return {
                items,
                rows: rows.map(r => ({
                    name: r.name ?? '',
                    quantity: parseInt(r.quantity) || 1,
                    price: parseInt(r.price) || 0,
                })),
                fmt(n) { return n ? 'Rp ' + Number(n).toLocaleString('id-ID') : ''; },
                digits(s) { return parseInt(String(s).replace(/\D/g, '')) || 0; },
                sub(r) { return (r.quantity || 0) * (r.price || 0); },
                get total() { return this.rows.reduce((t, r) => t + this.sub(r), 0); },
                fillPrice(r) {
                    const f = this.items.find(i => i.name.toLowerCase() === r.name.trim().toLowerCase());
                    if (f && !r.price) r.price = f.price;
                },
                addRow() {
                    this.rows.push({ name: '', quantity: 1, price: 0 });
                    this.$nextTick(() => {
                        const els = this.$root.querySelectorAll('[data-name]');
                        els[els.length - 1].focus();
                    });
                },
                removeRow(i) { if (this.rows.length > 1) this.rows.splice(i, 1); },
                next(e) {
                    const el = e.target;
                    if (el.tagName === 'TEXTAREA' || el.tagName === 'BUTTON' || el.tagName === 'A') return;
                    e.preventDefault();

                    // Ctrl + Enter = simpan
                    if (e.ctrlKey) { this.$root.requestSubmit(); return; }

                    // Enter di nama barang yang kosong (baris tambahan) = selesai, lanjut ke jatuh tempo
                    if (el.hasAttribute('data-name') && !el.value.trim() && this.rows.length > 1) {
                        const idx = [...this.$root.querySelectorAll('[data-name]')].indexOf(el);
                        this.rows.splice(idx, 1);
                        this.$nextTick(() => this.$root.querySelector('[data-due]').focus());
                        return;
                    }

                    // Enter di harga baris terakhir = tambah baris baru
                    const prices = [...this.$root.querySelectorAll('[data-price]')];
                    if (el.hasAttribute('data-price') && el === prices[prices.length - 1]) {
                        this.addRow();
                        return;
                    }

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