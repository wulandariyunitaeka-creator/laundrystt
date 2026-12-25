<?php
// app/Http/Controllers/ReportController.php
namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m']);
        $month = $request->query('month', now()->format('Y-m'));

        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $paid = Order::whereBetween('paid_at', [$start, $end])->get();
        $expenses = Expense::whereBetween('date', [$start->toDateString(), $end->toDateString()])->get();

        $days = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $key = $d->toDateString();
            $in = $paid->filter(fn ($o) => $o->paid_at->toDateString() === $key);
            $out = $expenses->filter(fn ($e) => $e->date->toDateString() === $key);

            $days[] = [
                'date' => $d->copy(),
                'orders' => $in->count(),
                'income' => (int) $in->sum('total'),
                'expense' => (int) $out->sum('amount'),
            ];
        }

        $income = (int) $paid->sum('total');
        $expense = (int) $expenses->sum('amount');

        return view('owner.reports', [
            'month' => $month,
            'days' => $days,
            'income' => $income,
            'expense' => $expense,
            'profit' => $income - $expense,
            'byMethod' => $paid->groupBy('payment_method')->map->sum('total'),
            // cucian yang sudah selesai tetapi belum diambil
            'uncollected' => Order::with('customer')->where('status', 'Selesai')->orderBy('updated_at')->get(),
            // pesanan sudah diambil tetapi belum dibayar harus tetap terpantau
            'unpaid' => Order::with('customer')->whereNull('paid_at')->latest()->get(),
        ]);
    }
}