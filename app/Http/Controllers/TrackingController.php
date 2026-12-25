<?php
// app/Http/Controllers/TrackingController.php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function home()
    {
        return view('home', $this->data(false, collect()));
    }

    public function check(Request $request)
    {
        $request->validate([
            'nota' => 'nullable|string|max:30',
            'phone' => 'nullable|string|max:20',
        ]);

        $orders = collect();

        if ($request->filled('nota')) {
            $orders = Order::with(['customer', 'logs'])
                ->where('invoice_no', strtoupper(trim($request->nota)))
                ->get();
        } elseif ($request->filled('phone')) {
            $phone = Customer::normalizePhone($request->phone);
            $orders = Order::with(['customer', 'logs'])
                ->whereHas('customer', fn ($q) => $q->where('phone', $phone))
                ->latest()->limit(5)->get();
        }

        return view('home', $this->data(true, $orders));
    }

    // Data untuk halaman beranda (layanan, hasil cek, stamp pelanggan yang login)
    private function data(bool $searched, $orders): array
    {
        $stamps = null;
        $user = auth()->user();

        if ($user && $user->isPelanggan()) {
            $need = (int) config('laundry.reward.stamps_needed');
            $taken = Order::where('status', 'Diambil')
                ->whereHas('customer', fn ($q) => $q->where('user_id', $user->id))
                ->count();

            $stamps = ['done' => $taken % $need, 'vouchers' => intdiv($taken, $need)];
        }

        return [
            'searched' => $searched,
            'orders' => $orders,
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
            'stamps' => $stamps,
        ];
    }
}