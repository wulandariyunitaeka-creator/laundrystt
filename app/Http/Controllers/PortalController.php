<?php
// app/Http/Controllers/PortalController.php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::whereHas('customer', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()->paginate(10);

        return view('portal.orders', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        $order->load(['customer', 'items.service', 'logs']);
        abort_unless($order->customer->user_id === $request->user()->id, 404);

        return view('portal.show', compact('order'));
    }
}