<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FinanceController extends Controller
{
    private const BASE_INCOME = 2845000;
    private const BASE_EXPENSE = 1620000;

    public function index()
    {
        $expenses = Expense::latest()->get();
        $baseRows = [
            ['24 Des, 12.30', 'ORD-7KQ2MX', 'Penjualan', 'COD', 'in', 48000],
            ['24 Des, 12.18', 'ORD-5HN8PA', 'Penjualan', 'QRIS', 'in', 24000],
            ['24 Des, 12.05', 'ORD-3DT4LC', 'Penjualan', 'Transfer', 'in', 15000],
            ['24 Des, 11.40', 'ORD-2BW9RF', 'Penjualan', 'COD', 'in', 18000],
            ['24 Des, 08.10', 'Ayam, mayo, tepung roti', 'Bahan baku', 'Tunai', 'out', 185000],
            ['23 Des, 16.45', 'Box dan stiker', 'Kemasan', 'Transfer', 'out', 60000],
            ['23 Des, 09.20', 'Isi ulang gas', 'Gas & listrik', 'Tunai', 'out', 44000],
        ];
        $rows = $expenses->map(fn($e) => [
            $e->created_at->translatedFormat('d M, H.i'),
            $e->description,
            $e->category,
            'Tunai',
            'out',
            (int) $e->amount,
        ])->toArray();
        $transactions = array_merge($rows, $baseRows);

        $income = self::BASE_INCOME;
        $expense = self::BASE_EXPENSE + (int) $expenses->sum('amount');
        $net = $income - $expense;
        $margin = $income > 0 ? (int) round($net / $income * 100) : 0;

        $pendingCount = \App\Models\Order::where('status', 'pending')->count();
        return Inertia::render('Admin/Finance/Index', compact(
            'transactions', 'income', 'expense', 'net', 'margin', 'pendingCount'
        ));
    }

    public function storeExpense(Request $request)
    {
        $data = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        Expense::create($data);

        return redirect()->route('admin.finance.index')->with('success', 'Pengeluaran berhasil dicatat.');
    }
}
