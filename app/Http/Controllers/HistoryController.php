<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $type = $request->input('type');
        $q = trim((string) $request->input('q', ''));

        $rows = collect();

        if ($type !== 'pembayaran') {
            $rows = $rows->concat(
                Debt::with('customer')
                    ->when($from, fn ($x) => $x->whereDate('debt_date', '>=', $from))
                    ->when($to, fn ($x) => $x->whereDate('debt_date', '<=', $to))
                    ->when($q, fn ($x) => $x->whereHas('customer', fn ($c) => $c->where('name', 'like', "%{$q}%")))
                    ->get()
                    ->map(fn ($d) => [
                        'type' => 'kasbon',
                        'date' => $d->debt_date,
                        'at' => $d->created_at,
                        'customer' => $d->customer?->name ?? '(dihapus)',
                        'amount' => $d->total_amount,
                        'note' => $d->note,
                        'status' => $d->status,
                        'debt_id' => $d->id,
                    ])
            );
        }

        if ($type !== 'kasbon') {
            $rows = $rows->concat(
                Payment::with('debt.customer')
                    ->when($from, fn ($x) => $x->whereDate('payment_date', '>=', $from))
                    ->when($to, fn ($x) => $x->whereDate('payment_date', '<=', $to))
                    ->when($q, fn ($x) => $x->whereHas('debt.customer', fn ($c) => $c->where('name', 'like', "%{$q}%")))
                    ->get()
                    ->map(fn ($p) => [
                        'type' => 'pembayaran',
                        'date' => $p->payment_date,
                        'at' => $p->created_at,
                        'customer' => $p->debt?->customer?->name ?? '(dihapus)',
                        'amount' => $p->amount,
                        'note' => $p->note,
                        'status' => null,
                        'debt_id' => $p->debt?->id,
                    ])
            );
        }

        $rows = $rows->sort(fn ($a, $b) =>
            [$b['date']->timestamp, $b['at']->timestamp] <=> [$a['date']->timestamp, $a['at']->timestamp]
        )->values();

        $totalKasbon = $rows->where('type', 'kasbon')->sum('amount');
        $totalBayar = $rows->where('type', 'pembayaran')->sum('amount');

        $perPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('history.index', compact('items', 'totalKasbon', 'totalBayar'));
    }
}