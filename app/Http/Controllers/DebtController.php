<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Debt;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $debts = Debt::with('customer')
            ->withSum('payments', 'amount')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('debt_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('debts.index', compact('debts'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $items = Item::orderBy('name')->get(['name', 'price']);

        return view('debts.create', compact('customers', 'items'));
    }

    public function store(Request $request)
    {
        // Baris barang yang namanya kosong diabaikan
        $request->merge([
            'items' => collect($request->input('items', []))
                ->filter(fn ($i) => filled($i['name'] ?? null))
                ->values()
                ->all(),
        ]);

        $data = $request->validate([
            'customer_id' => ['required', Rule::exists('customers', 'id')->whereNull('deleted_at')],
            'debt_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:debt_date'],
            'note' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'integer', 'min:1'],
        ], [
            'customer_id.required' => 'Pilih pelanggan terlebih dahulu.',
            'customer_id.exists' => 'Pelanggan tidak ditemukan.',
            'debt_date.required' => 'Tanggal wajib diisi.',
            'due_date.after_or_equal' => 'Jatuh tempo tidak boleh sebelum tanggal kasbon.',
            'items.required' => 'Tambahkan minimal satu barang.',
            'items.min' => 'Tambahkan minimal satu barang.',
            'items.*.quantity.min' => 'Jumlah barang minimal 1.',
            'items.*.price.min' => 'Harga barang harus lebih dari 0.',
        ]);

        $debt = DB::transaction(function () use ($data) {
            $lines = collect($data['items'])->map(fn ($i) => [
                'item_name' => trim($i['name']),
                'quantity' => (int) $i['quantity'],
                'price' => (int) $i['price'],
                'subtotal' => (int) $i['quantity'] * (int) $i['price'],
            ]);

            $debt = Debt::create([
                'customer_id' => $data['customer_id'],
                'debt_date' => $data['debt_date'],
                'due_date' => $data['due_date'] ?? null,
                'total_amount' => $lines->sum('subtotal'),
                'status' => 'belum_bayar',
                'note' => $data['note'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($lines as $line) {
                $item = Item::updateOrCreate(
                    ['name' => $line['item_name']],
                    ['price' => $line['price']]
                );

                $debt->items()->create($line + ['item_id' => $item->id]);
            }

            return $debt;
        });

        return redirect()->route('debts.show', $debt)
            ->with('status', 'Kasbon berhasil dicatat.');
    }

    public function show(Debt $debt)
    {
        $debt->load(['customer', 'items', 'payments', 'creator']);

        return view('debts.show', compact('debt'));
    }

    public function destroy(Debt $debt)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        if ($debt->payments()->exists()) {
            return back()->with('error', 'Kasbon ini sudah memiliki pembayaran. Hapus semua pembayarannya terlebih dahulu.');
        }

        $debt->delete();

        return redirect()->route('debts.index')
            ->with('status', 'Kasbon dihapus.');
    }
}