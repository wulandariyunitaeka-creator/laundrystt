<?php
// app/Http/Controllers/ExpenseController.php
namespace App\Http\Controllers;

use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m']);
        $month = $request->query('month', now()->format('Y-m'));
        $start = Carbon::parse($month . '-01')->startOfMonth();

        $expenses = Expense::whereBetween('date', [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()])
            ->orderByDesc('date')->get();

        return view('owner.expenses', ['expenses' => $expenses, 'month' => $month, 'total' => $expenses->sum('amount')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => 'required|string|max:150',
            'amount' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        Expense::create($data + ['user_id' => $request->user()->id]);
        return back()->with('success', 'Pengeluaran dicatat.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Pengeluaran dihapus.');
    }
}