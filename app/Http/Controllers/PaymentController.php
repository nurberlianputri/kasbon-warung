<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function create(Request $request)
    {
        $debts = Debt::with('customer')
            ->withSum('payments', 'amount')
            ->where('status', '!=', 'lunas')
            ->orderBy('debt_date')
            ->orderBy('id')
            ->get()
            ->map(fn ($d) => [
                'id' => $d->id,
                'label' => ($d->customer?->name ?? '(dihapus)')
                    . ' | ' . $d->debt_date->format('d/m/Y')
                    . ' | Total Rp ' . number_format($d->total_amount, 0, ',', '.'),
                'remaining' => $d->total_amount - (int) $d->payments_sum_amount,
            ])
            ->values();

        $selected = $request->integer('debt');

        return view('payments.create', compact('debts', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'debt_id' => ['required', Rule::exists('debts', 'id')->whereNull('deleted_at')],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'debt_id.required' => 'Pilih kasbon yang dibayar.',
            'debt_id.exists' => 'Kasbon tidak ditemukan.',
            'payment_date.required' => 'Tanggal bayar wajib diisi.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.min' => 'Nominal pembayaran harus lebih dari 0.',
        ]);

        $debt = DB::transaction(function () use ($data) {
            $debt = Debt::lockForUpdate()->findOrFail($data['debt_id']);
            $remaining = $debt->remaining;

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'debt_id' => 'Kasbon ini sudah lunas.',
                ]);
            }

            if ($data['amount'] > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal melebihi sisa utang (Rp ' . number_format($remaining, 0, ',', '.') . ').',
                ]);
            }

            Payment::create([
                'debt_id' => $debt->id,
                'payment_date' => $data['payment_date'],
                'amount' => $data['amount'],
                'note' => $data['note'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $debt->refreshStatus();

            return $debt;
        });

        return redirect()->route('debts.show', $debt)
            ->with('status', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(Payment $payment)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        $debt = $payment->debt;

        DB::transaction(function () use ($payment, $debt) {
            $payment->delete();
            $debt->refreshStatus();
        });

        return redirect()->route('debts.show', $debt)
            ->with('status', 'Pembayaran dihapus dan status utang diperbarui.');
    }
}