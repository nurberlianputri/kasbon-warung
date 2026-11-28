<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::query()
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('name', 'like', "%{$s}%")
                      ->orWhere('phone', 'like', "%{$s}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        if (! $request->boolean('confirm_duplicate')) {
            $duplicate = Customer::where('name', $data['name'])
                ->when($data['phone'] ?? null, fn ($q, $p) => $q->orWhere('phone', $p))
                ->first();

            if ($duplicate) {
                return back()->withInput()->with(
                    'duplicate',
                    "Pelanggan \"{$duplicate->name}\" sudah ada. Klik Simpan lagi jika memang orang yang berbeda."
                );
            }
        }

        Customer::create($data);

        return redirect()->route('customers.index')
            ->with('status', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $customer->update($data);

        return redirect()->route('customers.index')
            ->with('status', 'Data pelanggan diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        abort_unless(auth()->user()->role === 'owner', 403);

        if ($customer->debts()->where('status', '!=', 'lunas')->exists()) {
            return back()->with('error', 'Pelanggan masih memiliki utang yang belum lunas.');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('status', 'Pelanggan dihapus.');
    }

    public function recap(Customer $customer)
    {
        $debts = $customer->debts()
            ->with(['items', 'payments'])
            ->orderBy('debt_date')
            ->orderBy('id')
            ->get();

        $totalDebt = $debts->sum('total_amount');
        $totalPaid = $debts->sum(fn ($d) => $d->payments->sum('amount'));
        $totalRemaining = $totalDebt - $totalPaid;

        return view('customers.recap', compact(
            'customer', 'debts', 'totalDebt', 'totalPaid', 'totalRemaining'
        ));
    }
}