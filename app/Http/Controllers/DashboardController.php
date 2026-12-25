<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isPelanggan()) {
            return redirect()->route('portal.orders');
        }

        $open = ['Selesai', 'Diambil']; // status yang dianggap tidak lagi dikerjakan

        $stats = [
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'pending' => Order::whereNotIn('status', $open)->count(),
            'late' => Order::whereNotIn('status', $open)->whereDate('due_date', '<', today())->count(),
            'uncollected' => Order::where('status', 'Selesai')->count(),
        ];

        $chart = null;
        if ($user->isOwner()) {
            $stats['income_today'] = (int) Order::whereDate('paid_at', today())->sum('total');

            $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));
            $income = Order::whereNotNull('paid_at')
                ->whereDate('paid_at', '>=', today()->subDays(6))
                ->get()
                ->groupBy(fn ($o) => $o->paid_at->toDateString())
                ->map->sum('total');

            $chart = [
                'labels' => $days->map->format('d/m')->values(),
                'data' => $days->map(fn ($d) => (int) ($income[$d->toDateString()] ?? 0))->values(),
            ];
        }

        $recent = Order::with('customer')->latest()->limit(8)->get();

        return view('dashboard', compact('stats', 'chart', 'recent'));
    }
}