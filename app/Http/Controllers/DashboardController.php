<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        // Semua kasbon yang belum lunas, beserta jumlah yang sudah dibayar
        $openDebts = Debt::with('customer')
            ->withSum('payments', 'amount')
            ->where('status', '!=', 'lunas')
            ->get();

        $remainingOf = fn ($d) => $d->total_amount - (int) $d->payments_sum_amount;

        $outstanding = $openDebts->sum($remainingOf);
        $customersCount = $openDebts->pluck('customer_id')->unique()->count();

        $todayDebts = Debt::whereDate('debt_date', $today);
        $todayDebtCount = (clone $todayDebts)->count();
        $todayDebtSum = (clone $todayDebts)->sum('total_amount');
        $todayPaymentSum = Payment::whereDate('payment_date', $today)->sum('amount');

        $overdue = $openDebts
            ->filter(fn ($d) => $d->due_date && $d->due_date->lt($today))
            ->sortBy('due_date')
            ->values();

        $topDebtors = $openDebts
            ->groupBy('customer_id')
            ->map(fn ($g) => [
                'name' => $g->first()->customer?->name ?? '(dihapus)',
                'count' => $g->count(),
                'remaining' => $g->sum($remainingOf),
            ])
            ->sortByDesc('remaining')
            ->take(5)
            ->values();

        $recentDebts = Debt::with('customer')->latest()->take(6)->get()->map(fn ($d) => [
            'type' => 'kasbon',
            'date' => $d->debt_date,
            'at' => $d->created_at,
            'name' => $d->customer?->name ?? '(dihapus)',
            'amount' => $d->total_amount,
            'url' => route('debts.show', $d),
        ]);

        $recentPayments = Payment::with('debt.customer')->latest()->take(6)->get()->map(fn ($p) => [
            'type' => 'pembayaran',
            'date' => $p->payment_date,
            'at' => $p->created_at,
            'name' => $p->debt?->customer?->name ?? '(dihapus)',
            'amount' => $p->amount,
            'url' => $p->debt ? route('debts.show', $p->debt) : null,
        ]);

        $recent = $recentDebts->concat($recentPayments)->sortByDesc('at')->take(8)->values();

        return view('dashboard', compact(
            'outstanding', 'customersCount', 'todayDebtCount', 'todayDebtSum',
            'todayPaymentSum', 'overdue', 'topDebtors', 'recent'
        ));
    }
}